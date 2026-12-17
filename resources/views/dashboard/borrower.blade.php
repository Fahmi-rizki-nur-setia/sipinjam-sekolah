@extends('layouts.app')
@section('title', 'Dashboard Peminjam')
@section('page-title', 'Dashboard Peminjaman Saya')
@section('content')
<div class="space-y-6">
    <div class="bg-ocean-pale rounded-3xl border-2 border-ocean-sky p-6 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2">
            <h2 class="font-display font-black text-2xl text-ocean-deep">Halo, {{ auth()->user()->name }}!</h2>
            <p class="text-sm text-ocean-sea">Butuh proyektor, alat olahraga, atau alat praktikum? Ajukan peminjaman dengan mudah di sini.</p>
            <div class="pt-2 flex gap-3">
                <a href="{{ route('borrowings.create') }}" class="btn-playful bg-accent-yellow text-ocean-deep text-sm">+ Ajukan Peminjaman</a>
                <a href="{{ route('catalog.index') }}" class="btn-playful bg-ocean-sea text-white text-sm">Lihat Katalog</a>
            </div>
        </div>
        <x-cartoon-illustration type="mascot-box" class="w-32 h-32" />
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="card-playful p-4"><p class="text-xs font-bold text-ocean-sea">Menunggu Persetujuan</p><p class="font-display font-black text-2xl mt-1">{{ $myStats['menunggu'] }}</p></div>
        <div class="card-playful p-4"><p class="text-xs font-bold text-ocean-sea">Sedang Dipinjam / Siap Diambil</p><p class="font-display font-black text-2xl mt-1">{{ $myStats['aktif'] }}</p></div>
        <div class="card-playful p-4"><p class="text-xs font-bold text-ocean-sea">Selesai Dikembalikan</p><p class="font-display font-black text-2xl mt-1">{{ $myStats['selesai'] }}</p></div>
        <div class="card-playful p-4"><p class="text-xs font-bold text-red-700">Terlambat</p><p class="font-display font-black text-2xl mt-1">{{ $myStats['terlambat'] }}</p></div>
    </div>

    <div class="card-playful p-6">
        <h3 class="font-display font-extrabold text-lg mb-4">Status Pengajuan & Peminjaman Terbaru</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead><tr class="border-b text-xs text-ocean-sea"><th class="pb-2">Kode</th><th class="pb-2">Tgl Pinjam</th><th class="pb-2">Estimasi Kembali</th><th class="pb-2">Status</th><th class="pb-2 text-right">Aksi</th></tr></thead>
                <tbody class="divide-y">
                    @forelse($myBorrowings as $b)
                    <tr>
                        <td class="py-3 font-bold">{{ $b->kode_peminjaman }}</td>
                        <td class="py-3">{{ $b->tanggal_pinjam->format('d/m/Y') }}</td>
                        <td class="py-3">{{ $b->estimasi_kembali->format('d/m/Y') }}</td>
                        <td class="py-3"><span class="px-2.5 py-1 rounded-xl text-xs font-bold border {{ $b->status->badgeColor() }}">{{ $b->status->label() }}</span></td>
                        <td class="py-3 text-right"><a href="{{ route('borrowings.show', $b) }}" class="px-3 py-1 rounded-xl bg-ocean-pale text-xs font-bold">Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-6 text-center text-xs text-ocean-sea">Belum ada riwayat peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
