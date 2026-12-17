<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'inventaris');
        $periode = $request->get('periode', 'bulan_ini');

        [$start, $end] = $this->resolveDateRange(
            $periode,
            $request->start_date,
            $request->end_date
        );

        $items = Item::with(['category', 'location'])
            ->when($request->category_id, function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })
            ->when($request->location_id, function ($query) use ($request) {
                $query->where('location_id', $request->location_id);
            })
            ->get();

        $borrowings = Borrowing::with(['user', 'details.item'])
            ->whereBetween('tanggal_pinjam', [
                $start->toDateString(),
                $end->toDateString()
            ])
            ->latest()
            ->get();

        $categories = Category::all();
        $locations = Location::all();

        return view('reports.index', compact(
            'jenis',
            'periode',
            'start',
            'end',
            'items',
            'borrowings',
            'categories',
            'locations'
        ));
    }

    public function exportPdf(Request $request)
    {
        $jenis = $request->get('jenis', 'inventaris');
        $periode = $request->get('periode', 'bulan_ini');

        [$start, $end] = $this->resolveDateRange(
            $periode,
            $request->start_date,
            $request->end_date
        );

        $items = Item::with(['category', 'location'])->get();

        $borrowings = Borrowing::with(['user', 'details.item'])
            ->whereBetween('tanggal_pinjam', [
                $start->toDateString(),
                $end->toDateString()
            ])
            ->get();

        $pdf = Pdf::loadView(
            'reports.pdf',
            compact('jenis', 'start', 'end', 'items', 'borrowings')
        )->setPaper('a4', 'landscape');

        $filename = 'Laporan-' . $jenis . '-' . now()->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $jenis = $request->get('jenis', 'inventaris');

        $filename = 'Laporan-' . $jenis . '-' . now()->format('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
            'Pragma' => 'no-cache',
        ];

        $callback = function () use ($jenis) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter Bahasa Indonesia terbaca dengan baik di Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            if ($jenis === 'peminjaman') {
                fputcsv($file, [
                    'Kode Peminjaman',
                    'Peminjam',
                    'Role',
                    'Tanggal Pinjam',
                    'Estimasi Kembali',
                    'Status',
                    'Tujuan'
                ]);

                $borrowings = Borrowing::with('user')->get();

                foreach ($borrowings as $borrowing) {
                    fputcsv($file, [
                        $borrowing->kode_peminjaman,
                        $borrowing->user?->name ?? '-',
                        $borrowing->user?->roleLabel() ?? '-',
                        $borrowing->tanggal_pinjam?->format('Y-m-d') ?? '-',
                        $borrowing->estimasi_kembali?->format('Y-m-d') ?? '-',
                        $borrowing->status?->label() ?? '-',
                        $borrowing->tujuan_peminjaman ?? '-',
                    ]);
                }
            } else {
                fputcsv($file, [
                    'Kode Inventaris',
                    'Nama Barang',
                    'Kategori',
                    'Lokasi',
                    'Total',
                    'Tersedia',
                    'Dipinjam',
                    'Rusak',
                    'Hilang'
                ]);

                $items = Item::with(['category', 'location'])->get();

                foreach ($items as $item) {
                    fputcsv($file, [
                        $item->kode_inventaris,
                        $item->nama_barang,
                        $item->category?->nama_kategori ?? '-',
                        $item->location?->nama_lokasi ?? '-',
                        $item->jumlah_total,
                        $item->jumlah_tersedia,
                        $item->jumlah_dipinjam,
                        $item->jumlah_rusak,
                        $item->jumlah_hilang,
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function resolveDateRange(
        string $periode,
        ?string $customStart,
        ?string $customEnd
    ): array {
        return match ($periode) {
            'hari_ini' => [
                now()->startOfDay(),
                now()->endOfDay()
            ],

            'minggu_ini' => [
                now()->startOfWeek(),
                now()->endOfWeek()
            ],

            'tahun_ini' => [
                now()->startOfYear(),
                now()->endOfYear()
            ],

            'custom' => [
                $customStart
                    ? \Carbon\Carbon::parse($customStart)->startOfDay()
                    : now()->startOfMonth(),

                $customEnd
                    ? \Carbon\Carbon::parse($customEnd)->endOfDay()
                    : now()->endOfMonth(),
            ],

            default => [
                now()->startOfMonth(),
                now()->endOfMonth()
            ],
        };
    }
}
