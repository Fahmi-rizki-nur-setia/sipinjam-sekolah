@extends('layouts.app')
@section('title', 'Pengembalian Barang')
@section('page-title', 'Daftar Barang Sedang Dipinjam')
@section('content')
<div class="space-y-5">
    <form method="GET" class="card-playful p-4 flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode peminjaman atau nama peminjam..." class="flex-1 px-4 py-2 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
        <button type="submit" class="btn-playful bg-ocean-sea text-white text-sm">Cari Transaksi</button>
    </form>
    <div class="card-playful overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-ocean-pale text-xs uppercase"><tr><th class="p-4">Kode</th><th class="p-4">Peminjam</th><th class="p-4">Batas Kembali</th><th class="p-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y">
                @forelse($activeBorrowings as $b)
                <tr>
                    <td class="p-4 font-bold">{{ $b->kode_peminjaman }}</td>
                    <td class="p-4">{{ $b->user->name }}</td>
                    <td class="p-4">
                        {{ $b->estimasi_kembali->format('d/m/Y') }}
                        @if($b->isOverdue()) <span class="ml-2 px-2 py-0.5 rounded-lg bg-accent-coral/40 text-xs font-bold">Terlambat</span> @endif
                    </td>
                    <td class="p-4 text-right"><a href="{{ route('returns.create', $b) }}" class="btn-playful bg-accent-yellow text-ocean-deep text-xs py-1.5 px-3">Proses Pengembalian</a></td>
                </tr>
                @empty
                <tr><td colspan="4" class="p-8 text-center text-sm text-ocean-sea">Tidak ada transaksi aktif yang menunggu pengembalian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
