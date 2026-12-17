@extends('layouts.app')
@section('title', 'Laporan & Export')
@section('page-title', 'Laporan Inventaris & Transaksi Peminjaman')
@section('content')
<div class="space-y-6">
    <form method="GET" class="card-playful p-5 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-bold mb-1">Jenis Laporan</label>
            <select name="jenis" class="px-4 py-2 rounded-2xl bg-bone-base border text-sm">
                <option value="inventaris" @selected($jenis === 'inventaris')>Laporan Seluruh Inventaris</option>
                <option value="peminjaman" @selected($jenis === 'peminjaman')>Laporan Peminjaman & Pengembalian</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Periode</label>
            <select name="periode" class="px-4 py-2 rounded-2xl bg-bone-base border text-sm">
                <option value="hari_ini" @selected($periode === 'hari_ini')>Hari Ini</option>
                <option value="minggu_ini" @selected($periode === 'minggu_ini')>Minggu Ini</option>
                <option value="bulan_ini" @selected($periode === 'bulan_ini')>Bulan Ini</option>
                <option value="tahun_ini" @selected($periode === 'tahun_ini')>Tahun Ini</option>
            </select>
        </div>
        <button type="submit" class="btn-playful bg-ocean-sea text-white text-sm">Tampilkan</button>
        <a href="{{ route('reports.pdf', request()->query()) }}" class="btn-playful bg-accent-coral text-ocean-deep text-sm">Export PDF</a>
        <a href="{{ route('reports.excel', request()->query()) }}" class="btn-playful bg-accent-green text-ocean-deep text-sm">Export Excel</a>
        <button type="button" onclick="window.print()" class="btn-playful bg-ocean-pale text-ocean-deep text-sm">Print</button>
    </form>

    <div class="card-playful overflow-hidden">
        @if($jenis === 'peminjaman')
        <table class="w-full text-left text-sm">
            <thead class="bg-ocean-pale text-xs uppercase"><tr><th class="p-4">Kode</th><th class="p-4">Peminjam</th><th class="p-4">Tanggal</th><th class="p-4">Status</th></tr></thead>
            <tbody class="divide-y">
                @foreach($borrowings as $b)
                <tr><td class="p-4 font-bold">{{ $b->kode_peminjaman }}</td><td class="p-4">{{ $b->user->name }}</td><td class="p-4">{{ $b->tanggal_pinjam->format('d/m/Y') }}</td><td class="p-4">{{ $b->status->label() }}</td></tr>
                @endforeach
            </tbody>
        </table>
        @else
        <table class="w-full text-left text-sm">
            <thead class="bg-ocean-pale text-xs uppercase"><tr><th class="p-4">Kode</th><th class="p-4">Barang</th><th class="p-4">Kategori</th><th class="p-4">Lokasi</th><th class="p-4">Tersedia</th><th class="p-4">Dipinjam</th><th class="p-4">Rusak</th></tr></thead>
            <tbody class="divide-y">
                @foreach($items as $i)
                <tr><td class="p-4 font-bold">{{ $i->kode_inventaris }}</td><td class="p-4">{{ $i->nama_barang }}</td><td class="p-4">{{ $i->category->nama_kategori }}</td><td class="p-4">{{ $i->location->nama_lokasi }}</td><td class="p-4">{{ $i->jumlah_tersedia }}</td><td class="p-4">{{ $i->jumlah_dipinjam }}</td><td class="p-4">{{ $i->jumlah_rusak }}</td></tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>
@endsection
