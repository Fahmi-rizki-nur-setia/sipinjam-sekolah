<?php

namespace App\Http\Controllers;

use App\Enums\BorrowingStatus;
use App\Models\Borrowing;
use App\Models\Item;
use App\Services\BorrowingTransactionService;
use Illuminate\Http\Request;
use Throwable;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Borrowing::with(['user', 'details.item']);

        if ($user->hasRole(['guru', 'siswa'])) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('kode_peminjaman', 'like', "%{$s}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")));
        }

        $borrowings = $query->latest()->paginate(15)->withQueryString();
        return view('borrowings.index', compact('borrowings'));
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $items = Item::with(['category', 'location'])
            ->where('jumlah_tersedia', '>', 0)
            ->when($user->role === 'siswa', fn ($q) => $q->where('boleh_dipinjam_siswa', true))
            ->orderBy('nama_barang')
            ->get();

        $selectedItemId = $request->query('item_id');
        return view('borrowings.create', compact('items', 'selectedItemId'));
    }

    public function store(Request $request, BorrowingTransactionService $service)
    {
        $validated = $request->validate([
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'estimasi_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'tujuan_peminjaman' => ['required', 'string', 'min:5'],
            'catatan_peminjam' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        try {
            $borrowing = $service->submitBorrowing(auth()->user(), $validated);
            return redirect()->route('borrowings.show', $borrowing)
                ->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan petugas.');
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Borrowing $borrowing)
    {
        $user = auth()->user();
        if ($user->hasRole(['guru', 'siswa']) && $borrowing->user_id !== $user->id) {
            abort(403);
        }

        $borrowing->load(['user', 'details.item', 'approval.petugas', 'handover.petugas', 'returns.details.item', 'returns.petugas']);
        return view('borrowings.show', compact('borrowing'));
    }

    public function cancel(Borrowing $borrowing)
    {
        if ($borrowing->user_id !== auth()->id() || $borrowing->status !== BorrowingStatus::MENUNGGU_PERSETUJUAN) {
            return back()->with('error', 'Pengajuan tidak dapat dibatalkan.');
        }
        $borrowing->update(['status' => BorrowingStatus::DIBATALKAN]);
        return back()->with('success', 'Pengajuan peminjaman dibatalkan.');
    }

    public function approval(Request $request, Borrowing $borrowing, BorrowingTransactionService $service)
    {
        return $this->approveOrReject($request, $borrowing, $service);
    }

    public function approveOrReject(Request $request, Borrowing $borrowing, BorrowingTransactionService $service)
    {
        $request->validate([
            'keputusan' => ['required', 'in:disetujui,ditolak'],
            'alasan_catatan' => ['required_if:keputusan,ditolak', 'nullable', 'string'],
            'approved_qty' => ['nullable', 'array'],
        ], [
            'alasan_catatan.required_if' => 'Alasan penolakan wajib diisi jika menolak pengajuan.',
        ]);

        try {
            $service->processApproval(
                $borrowing,
                auth()->user(),
                $request->keputusan,
                $request->alasan_catatan,
                $request->input('approved_qty', [])
            );
            return back()->with('success', 'Keputusan persetujuan peminjaman berhasil disimpan.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function handover(Request $request, Borrowing $borrowing, BorrowingTransactionService $service)
    {
        $validated = $request->validate([
            'penerima_aktual' => ['required', 'string', 'max:150'],
            'catatan_kondisi_awal' => ['nullable', 'string'],
            'jumlah_aktual' => ['required', 'array'],
        ]);

        try {
            $service->processHandover($borrowing, auth()->user(), $validated);
            return back()->with('success', 'Serah terima barang berhasil dicatat. Status berubah menjadi SEDANG DIPINJAM.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}