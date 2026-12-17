@extends('layouts.app')
@section('title', 'Dashboard Sarpras')
@section('page-title', 'Ringkasan Inventaris & Peminjaman')
@section('content')
<div class="space-y-6">
    <div class="bg-ocean-pale rounded-3xl border-2 border-ocean-sky p-6 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2">
            <h2 class="font-display font-black text-2xl text-ocean-deep">Halo, {{ auth()->user()->name }}!</h2>
            <p class="text-sm text-ocean-sea">Ada <strong>{{ $stats['menunggu_persetujuan'] }} pengajuan menunggu persetujuan</strong> dan <strong>{{ $stats['terlambat'] }} peminjaman terlambat</strong>.</p>
            <div class="pt-2 flex flex-wrap gap-3">
                <a href="{{ route('borrowings.index', ['status' => 'menunggu_persetujuan']) }}" class="btn-playful bg-accent-yellow text-ocean-deep text-sm">Periksa Pengajuan ({{ $stats['menunggu_persetujuan'] }})</a>
                @if(auth()->user()->hasRole(['admin', 'petugas']))
                <a href="{{ route('items.create') }}" class="btn-playful bg-ocean-sea text-white text-sm">+ Tambah Barang</a>
                @endif
            </div>
        </div>
        <x-cartoon-illustration type="mascot-box" class="w-32 h-32 shrink-0" />
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-7 gap-4">
        @foreach([
            ['label' => 'Total Unit', 'val' => $stats['total_barang'], 'bg' => 'bg-ocean-pale'],
            ['label' => 'Tersedia', 'val' => $stats['tersedia'], 'bg' => 'bg-accent-green/35'],
            ['label' => 'Dipinjam', 'val' => $stats['dipinjam'], 'bg' => 'bg-ocean-sky/50'],
            ['label' => 'Menunggu Acc', 'val' => $stats['menunggu_persetujuan'], 'bg' => 'bg-accent-yellow/40'],
            ['label' => 'Terlambat', 'val' => $stats['terlambat'], 'bg' => 'bg-accent-coral/35'],
            ['label' => 'Rusak', 'val' => $stats['rusak'], 'bg' => 'bg-bone-ivory'],
            ['label' => 'Hilang', 'val' => $stats['hilang'], 'bg' => 'bg-bone-ivory'],
        ] as $c)
        <div class="card-playful p-4">
            <span class="inline-block px-2.5 py-1 rounded-xl text-xs font-extrabold {{ $c['bg'] }} mb-2">{{ $c['label'] }}</span>
            <p class="font-display font-black text-2xl">{{ $c['val'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 card-playful p-6">
            <h3 class="font-display font-extrabold text-lg mb-4">Grafik Peminjaman & Pengembalian (6 Bulan)</h3>
            <div class="h-64"><canvas id="transactionChart"></canvas></div>
        </div>
        <div class="lg:col-span-4 card-playful p-6">
            <h3 class="font-display font-extrabold text-lg mb-4">Barang Sering Dipinjam</h3>
            <div class="space-y-3">
                @forelse($topItems as $row)
                <div class="p-3 rounded-2xl bg-bone-base flex justify-between items-center">
                    <span class="text-sm font-bold truncate">{{ $row->item->nama_barang ?? '-' }}</span>
                    <span class="px-2.5 py-1 rounded-xl bg-ocean-sea text-white text-xs font-bold">{{ $row->total_dipinjam }}x</span>
                </div>
                @empty
                <p class="text-xs text-ocean-sea">Belum ada data peminjaman.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 card-playful p-6">
            <h3 class="font-display font-extrabold text-lg mb-4">Transaksi Terbaru</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead><tr class="border-b text-xs text-ocean-sea"><th class="pb-2">Kode & Peminjam</th><th class="pb-2">Status</th><th class="pb-2 text-right">Aksi</th></tr></thead>
                    <tbody class="divide-y">
                        @forelse($recentTransactions as $trx)
                        <tr>
                            <td class="py-3"><p class="font-bold">{{ $trx->kode_peminjaman }}</p><p class="text-xs text-ocean-sea">{{ $trx->user->name }}</p></td>
                            <td class="py-3"><span class="px-2.5 py-1 rounded-xl text-xs font-bold border {{ $trx->status->badgeColor() }}">{{ $trx->status->label() }}</span></td>
                            <td class="py-3 text-right"><a href="{{ route('borrowings.show', $trx) }}" class="px-3 py-1 rounded-xl bg-ocean-pale text-xs font-bold">Detail</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="py-6 text-center text-xs text-ocean-sea">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="lg:col-span-5 card-playful p-6">
            <h3 class="font-display font-extrabold text-lg mb-4">Aktivitas Terbaru</h3>
            <div class="space-y-3">
                @forelse($recentLogs as $log)
                <div class="p-3 rounded-2xl bg-bone-base">
                    <p class="text-xs font-bold">{{ $log->aktivitas }}</p>
                    <p class="text-xs text-ocean-sea">{{ $log->deskripsi }}</p>
                </div>
                @empty
                <p class="text-xs text-ocean-sea">Belum ada aktivitas.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
new Chart(document.getElementById('transactionChart'), {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [
            { label: 'Peminjaman', data: @json($chartBorrowings), backgroundColor: '#237C9B', borderRadius: 8 },
            { label: 'Selesai', data: @json($chartReturns), backgroundColor: '#A6C9AE', borderRadius: 8 }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false }
});
</script>
@endpush
