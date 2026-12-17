@extends('layouts.app')
@section('title', 'Riwayat Pengembalian')
@section('page-title', 'Riwayat Pengembalian Barang')
@section('content')
<div class="card-playful overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-ocean-pale text-xs uppercase"><tr><th class="p-4">Kode Kembali</th><th class="p-4">Kode Pinjam</th><th class="p-4">Peminjam</th><th class="p-4">Tgl Kembali</th><th class="p-4">Ketepatan</th></tr></thead>
        <tbody class="divide-y">
            @forelse($returns as $r)
            <tr>
                <td class="p-4 font-bold">{{ $r->kode_pengembalian }}</td>
                <td class="p-4">{{ $r->borrowing->kode_peminjaman }}</td>
                <td class="p-4">{{ $r->borrowing->user->name }}</td>
                <td class="p-4">{{ $r->tanggal_kembali_aktual->format('d/m/Y') }}</td>
                <td class="p-4">{!! $r->is_terlambat ? '<span class="px-2 py-1 rounded-lg bg-accent-coral/40 text-xs font-bold">Terlambat '.$r->hari_terlambat.' hr</span>' : '<span class="px-2 py-1 rounded-lg bg-accent-green/40 text-xs font-bold">Tepat Waktu</span>' !!}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="p-8 text-center text-sm text-ocean-sea">Belum ada riwayat pengembalian.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
