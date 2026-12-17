<?php

namespace App\Http\Controllers;

use App\Enums\BorrowingStatus;
use App\Models\ActivityLog;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole(['admin', 'petugas', 'kepala_sekolah'])) {
            $stats = [
                'total_barang' => (int) Item::sum('jumlah_total'),
                'tersedia' => (int) Item::sum('jumlah_tersedia'),
                'dipinjam' => (int) Item::sum('jumlah_dipinjam'),
                'rusak' => (int) Item::sum('jumlah_rusak'),
                'hilang' => (int) Item::sum('jumlah_hilang'),
                'menunggu_persetujuan' => Borrowing::where('status', BorrowingStatus::MENUNGGU_PERSETUJUAN)->count(),
                'terlambat' => Borrowing::where('status', BorrowingStatus::SEDANG_DIPINJAM)
                    ->whereDate('estimasi_kembali', '<', now()->toDateString())
                    ->count(),
            ];

            $months = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i));
            $chartLabels = $months->map(fn ($d) => $d->translatedFormat('M Y'))->toArray();
            $chartBorrowings = $months->map(fn ($d) => Borrowing::whereYear('tanggal_pinjam', $d->year)
                ->whereMonth('tanggal_pinjam', $d->month)->count())->toArray();
            $chartReturns = $months->map(fn ($d) => Borrowing::where('status', BorrowingStatus::SELESAI)
                ->whereYear('tanggal_selesai', $d->year)
                ->whereMonth('tanggal_selesai', $d->month)->count())->toArray();

            $topItems = BorrowingDetail::select('item_id', DB::raw('SUM(jumlah_diserahkan) as total_dipinjam'))
                ->with('item')
                ->groupBy('item_id')
                ->orderByDesc('total_dipinjam')
                ->take(5)
                ->get();

            $recentTransactions = Borrowing::with(['user', 'details.item'])->latest()->take(6)->get();
            $recentLogs = ActivityLog::with('user')->latest()->take(6)->get();

            return view('dashboard.staff', compact(
                'stats', 'chartLabels', 'chartBorrowings', 'chartReturns',
                'topItems', 'recentTransactions', 'recentLogs'
            ));
        }

        $myStats = [
            'menunggu' => Borrowing::where('user_id', $user->id)->where('status', BorrowingStatus::MENUNGGU_PERSETUJUAN)->count(),
            'aktif' => Borrowing::where('user_id', $user->id)->whereIn('status', [BorrowingStatus::SIAP_DIAMBIL, BorrowingStatus::SEDANG_DIPINJAM])->count(),
            'selesai' => Borrowing::where('user_id', $user->id)->where('status', BorrowingStatus::SELESAI)->count(),
            'terlambat' => Borrowing::where('user_id', $user->id)
                ->where('status', BorrowingStatus::SEDANG_DIPINJAM)
                ->whereDate('estimasi_kembali', '<', now()->toDateString())
                ->count(),
        ];

        $myBorrowings = Borrowing::with('details.item')->where('user_id', $user->id)->latest()->take(8)->get();
        $featuredItems = Item::with(['category', 'location'])
            ->where('jumlah_tersedia', '>', 0)
            ->when($user->role === 'siswa', fn ($q) => $q->where('boleh_dipinjam_siswa', true))
            ->latest()
            ->take(4)
            ->get();

        return view('dashboard.borrower', compact('myStats', 'myBorrowings', 'featuredItems'));
    }
}
