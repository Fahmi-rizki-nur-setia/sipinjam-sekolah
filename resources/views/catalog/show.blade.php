@extends('layouts.app')
@section('title', $item->nama_barang)
@section('page-title', 'Detail Barang Inventaris')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 card-playful p-6 space-y-4">
        <div class="h-64 rounded-2xl bg-ocean-pale flex items-center justify-center overflow-hidden">
            @if($item->foto)
                <img src="{{ asset('storage/' . $item->foto) }}" class="w-full h-full object-cover">
            @else
                <i data-lucide="package" class="w-20 h-20 text-ocean-sea/40"></i>
            @endif
        </div>
        <div class="p-4 rounded-2xl bg-bone-base border-2 border-ocean-sky/50 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-ocean-sea">Kode Inventaris</p>
                <p class="font-display font-black text-lg">{{ $item->kode_inventaris }}</p>
            </div>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ urlencode($item->kode_inventaris) }}" alt="QR" class="w-16 h-16 rounded-xl border bg-white p-1">
        </div>
    </div>
    <div class="lg:col-span-7 card-playful p-6 space-y-5">
        <div>
            <span class="px-3 py-1 rounded-xl bg-ocean-pale text-xs font-extrabold">{{ $item->category->nama_kategori }}</span>
            <h2 class="font-display font-black text-2xl mt-2">{{ $item->nama_barang }}</h2>
            <p class="text-sm text-ocean-sea">Merek: {{ $item->merek ?? '-' }} • Lokasi: {{ $item->location->nama_lokasi }}</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
            <div class="p-3 rounded-2xl bg-bone-base"><p class="text-xs">Total</p><p class="font-black text-xl">{{ $item->jumlah_total }}</p></div>
            <div class="p-3 rounded-2xl bg-accent-green/30"><p class="text-xs">Tersedia</p><p class="font-black text-xl">{{ $item->jumlah_tersedia }}</p></div>
            <div class="p-3 rounded-2xl bg-ocean-sky/40"><p class="text-xs">Dipinjam</p><p class="font-black text-xl">{{ $item->jumlah_dipinjam }}</p></div>
            <div class="p-3 rounded-2xl bg-accent-coral/30"><p class="text-xs">Rusak/Hilang</p><p class="font-black text-xl">{{ $item->jumlah_rusak + $item->jumlah_hilang }}</p></div>
        </div>
        <div>
            <h4 class="font-bold text-sm mb-1">Spesifikasi & Keterangan</h4>
            <p class="text-sm text-ocean-sea">{{ $item->spesifikasi ?? '-' }}</p>
        </div>
        @if(auth()->user()->hasRole(['guru', 'siswa']) && $item->jumlah_tersedia > 0)
            <a href="{{ route('borrowings.create', ['item_id' => $item->id]) }}" class="btn-playful bg-accent-yellow text-ocean-deep">Ajukan Peminjaman Barang Ini</a>
        @endif
    </div>
</div>
@endsection
