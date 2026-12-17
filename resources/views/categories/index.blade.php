@extends('layouts.app')
@section('title', 'Kategori & Lokasi')
@section('page-title', 'Manajemen Kategori & Lokasi Penyimpanan')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="card-playful p-6 space-y-4">
        <h3 class="font-display font-extrabold text-lg">Kategori Inventaris</h3>
        <form method="POST" action="{{ route('categories.store') }}" class="flex gap-2">
            @csrf
            <input type="text" name="kode_kategori" placeholder="Kode (ELK)" required class="w-24 px-3 py-2 rounded-xl bg-bone-base border text-sm">
            <input type="text" name="nama_kategori" placeholder="Nama Kategori" required class="flex-1 px-3 py-2 rounded-xl bg-bone-base border text-sm">
            <button type="submit" class="btn-playful bg-ocean-sea text-white text-xs">Tambah</button>
        </form>
        <div class="divide-y">
            @foreach($categories as $c)
            <div class="py-2.5 flex justify-between items-center text-sm">
                <span><strong>{{ $c->kode_kategori }}</strong> — {{ $c->nama_kategori }} ({{ $c->items_count }} item)</span>
                <form method="POST" action="{{ route('categories.destroy', $c) }}">@csrf @method('DELETE')<button class="text-xs text-red-600 font-bold">Hapus</button></form>
            </div>
            @endforeach
        </div>
    </div>

    <div class="card-playful p-6 space-y-4">
        <h3 class="font-display font-extrabold text-lg">Lokasi Penyimpanan</h3>
        <form method="POST" action="{{ route('locations.store') }}" class="flex gap-2">
            @csrf
            <input type="text" name="kode_lokasi" placeholder="Kode (L-01)" required class="w-24 px-3 py-2 rounded-xl bg-bone-base border text-sm">
            <input type="text" name="nama_lokasi" placeholder="Nama Lokasi / Ruang" required class="flex-1 px-3 py-2 rounded-xl bg-bone-base border text-sm">
            <button type="submit" class="btn-playful bg-ocean-sea text-white text-xs">Tambah</button>
        </form>
        <div class="divide-y">
            @foreach($locations as $l)
            <div class="py-2.5 flex justify-between items-center text-sm">
                <span><strong>{{ $l->kode_lokasi }}</strong> — {{ $l->nama_lokasi }} ({{ $l->items_count }} item)</span>
                <form method="POST" action="{{ route('locations.destroy', $l) }}">@csrf @method('DELETE')<button class="text-xs text-red-600 font-bold">Hapus</button></form>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
