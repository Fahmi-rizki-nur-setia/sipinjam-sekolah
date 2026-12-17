<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockMovement;
use App\Services\AuditAndNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['category', 'location']);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('nama_barang', 'like', "%{$s}%")
                ->orWhere('kode_inventaris', 'like', "%{$s}%"));
        }
        if ($request->filled('category_id')) $query->where('category_id', $request->category_id);
        if ($request->filled('location_id')) $query->where('location_id', $request->location_id);

        $items = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::all();
        $locations = Location::all();

        return view('items.index', compact('items', 'categories', 'locations'));
    }

    public function create()
    {
        $categories = Category::all();
        $locations = Location::all();
        return view('items.create', compact('categories', 'locations'));
    }

    public function store(Request $request, AuditAndNotificationService $audit)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'nama_barang' => ['required', 'string', 'max:200'],
            'merek' => ['nullable', 'string', 'max:100'],
            'spesifikasi' => ['nullable', 'string'],
            'jumlah_total' => ['required', 'integer', 'min:1'],
            'kondisi_umum' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'boleh_dipinjam_siswa' => ['nullable', 'boolean'],
            'tanggal_pengadaan' => ['nullable', 'date'],
            'harga_pengadaan' => ['nullable', 'numeric', 'min:0'],
            'sumber_pengadaan' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $cat = Category::findOrFail($validated['category_id']);
        $nextNum = Item::count() + 1;
        $validated['kode_inventaris'] = sprintf('INV-%s-%03d-%s', $cat->kode_kategori, $nextNum, strtoupper(substr(uniqid(), -2)));
        $validated['jumlah_tersedia'] = $validated['jumlah_total'];
        $validated['boleh_dipinjam_siswa'] = $request->boolean('boleh_dipinjam_siswa');

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('items', 'public');
        }

        $item = Item::create($validated);

        StockMovement::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'tipe_mutasi' => 'stok_awal',
            'jumlah_perubahan' => $item->jumlah_total,
            'stok_tersedia_sebelum' => 0,
            'stok_tersedia_sesudah' => $item->jumlah_tersedia,
            'keterangan' => 'Penambahan barang inventaris baru',
        ]);

        $audit->log('Inventaris', 'Tambah Barang', "Menambahkan barang {$item->nama_barang} ({$item->kode_inventaris})");

        return redirect()->route('items.index')->with('success', 'Barang inventaris berhasil ditambahkan.');
    }

    public function show(Item $item)
    {
        return redirect()->route('catalog.show', $item);
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        $locations = Location::all();
        return view('items.edit', compact('item', 'categories', 'locations'));
    }

    public function update(Request $request, Item $item, AuditAndNotificationService $audit)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'nama_barang' => ['required', 'string', 'max:200'],
            'merek' => ['nullable', 'string', 'max:100'],
            'spesifikasi' => ['nullable', 'string'],
            'tambah_stok' => ['nullable', 'integer', 'min:0'],
            'kondisi_umum' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'tanggal_pengadaan' => ['nullable', 'date'],
            'harga_pengadaan' => ['nullable', 'numeric', 'min:0'],
            'sumber_pengadaan' => ['nullable', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
        ]);

        $validated['boleh_dipinjam_siswa'] = $request->boolean('boleh_dipinjam_siswa');

        if ($request->hasFile('foto')) {
            if ($item->foto) Storage::disk('public')->delete($item->foto);
            $validated['foto'] = $request->file('foto')->store('items', 'public');
        }

        $tambahStok = (int) ($validated['tambah_stok'] ?? 0);
        unset($validated['tambah_stok']);

        $item->update($validated);

        if ($tambahStok > 0) {
            $sebelum = $item->jumlah_tersedia;
            $item->increment('jumlah_total', $tambahStok);
            $item->increment('jumlah_tersedia', $tambahStok);
            StockMovement::create([
                'item_id' => $item->id,
                'user_id' => auth()->id(),
                'tipe_mutasi' => 'penambahan_stok',
                'jumlah_perubahan' => $tambahStok,
                'stok_tersedia_sebelum' => $sebelum,
                'stok_tersedia_sesudah' => $item->fresh()->jumlah_tersedia,
                'keterangan' => 'Penambahan unit stok melalui edit inventaris',
            ]);
        }

        $audit->log('Inventaris', 'Edit Barang', "Memperbarui data {$item->nama_barang} ({$item->kode_inventaris})");

        return redirect()->route('items.index')->with('success', 'Data barang inventaris berhasil diperbarui.');
    }

    public function destroy(Item $item, AuditAndNotificationService $audit)
    {
        if ($item->jumlah_dipinjam > 0 || $item->borrowingDetails()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sedang dipinjam atau memiliki riwayat transaksi.');
        }

        if ($item->foto) Storage::disk('public')->delete($item->foto);
        $nama = $item->nama_barang;
        $item->delete();

        $audit->log('Inventaris', 'Hapus Barang', "Menghapus barang {$nama}");
        return redirect()->route('items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
