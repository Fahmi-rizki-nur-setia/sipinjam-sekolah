<?php

namespace App\Http\Controllers;

use App\Enums\BorrowingStatus;
use App\Models\Borrowing;
use App\Models\ItemReturn;
use App\Services\BorrowingTransactionService;
use Illuminate\Http\Request;
use Throwable;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $query = Borrowing::with(['user', 'details.item'])
            ->where('status', BorrowingStatus::SEDANG_DIPINJAM);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('kode_peminjaman', 'like', "%{$s}%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")));
        }

        $activeBorrowings = $query->orderBy('estimasi_kembali')->paginate(12)->withQueryString();
        return view('returns.index', compact('activeBorrowings'));
    }

    public function history()
    {
        $returns = ItemReturn::with(['borrowing.user', 'petugas', 'details.item'])->latest()->paginate(15);
        return view('returns.history', compact('returns'));
    }

    public function create(Borrowing $borrowing)
    {
        if ($borrowing->status !== BorrowingStatus::SEDANG_DIPINJAM) {
            return redirect()->route('returns.index')->with('error', 'Transaksi ini sudah selesai atau belum diserahkan.');
        }
        $borrowing->load(['user', 'details.item']);
        return view('returns.create', compact('borrowing'));
    }

    public function store(Request $request, Borrowing $borrowing, BorrowingTransactionService $service)
    {
        $validated = $request->validate([
            'tanggal_kembali_aktual' => ['required', 'date'],
            'catatan_petugas' => ['nullable', 'string'],
            'foto_bukti' => ['nullable', 'image', 'max:2048'],
            'returns' => ['required', 'array'],
        ]);

        $fotoPath = $request->hasFile('foto_bukti')
            ? $request->file('foto_bukti')->store('returns', 'public')
            : null;

        try {
            $service->processReturn($borrowing, auth()->user(), $validated, $fotoPath);
            return redirect()->route('borrowings.show', $borrowing)
                ->with('success', 'Pengembalian barang berhasil dicatat dan stok diperbarui.');
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
