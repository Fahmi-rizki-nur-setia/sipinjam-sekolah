@extends('layouts.app')
@section('title', 'Katalog Inventaris')
@section('page-title', 'Katalog Barang Inventaris Sekolah')
@section('content')
<div class="space-y-6">
    <form method="GET" class="card-playful p-4 grid grid-cols-1 md:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang / kode..." class="px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
        <select name="category_id" class="px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->nama_kategori }}</option>
            @endforeach
        </select>
        <select name="location_id" class="px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            <option value="">Semua Lokasi</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->nama_lokasi }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-playful bg-ocean-sea text-white text-sm">Filter Barang</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @forelse($items as $item)
        <div class="card-playful overflow-hidden flex flex-col">
            <div class="h-44 bg-ocean-pale flex items-center justify-center relative">
                @if($item->foto)
                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_barang }}" class="w-full h-full object-cover">
                @else
                    <i data-lucide="package" class="w-14 h-14 text-ocean-sea/50"></i>
                @endif
                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-xl bg-white/90 text-[11px] font-extrabold text-ocean-deep">{{ $item->category->nama_kategori }}</span>
            </div>
            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                <div>
                    <p class="text-[11px] font-bold text-ocean-sea">{{ $item->kode_inventaris }} • {{ $item->location->nama_lokasi }}</p>
                    <h3 class="font-display font-extrabold text-lg text-ocean-deep mt-1">{{ $item->nama_barang }}</h3>
                    <p class="text-xs text-ocean-sea line-clamp-2 mt-1">{{ $item->spesifikasi ?? 'Tidak ada deskripsi tambahan.' }}</p>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span>Tersedia: <strong class="text-ocean-sea">{{ $item->jumlah_tersedia }}</strong> / {{ $item->jumlah_total }}</span>
                        @if(!$item->boleh_dipinjam_siswa)
                            <span class="px-2 py-0.5 rounded-lg bg-accent-yellow/50 text-[10px]">Khusus Guru</span>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('catalog.show', $item) }}" class="flex-1 text-center py-2 rounded-xl bg-ocean-pale hover:bg-ocean-sky text-xs font-extrabold">Detail</a>
                        @if(auth()->user()->hasRole(['guru', 'siswa']) && $item->jumlah_tersedia > 0 && ($item->boleh_dipinjam_siswa || auth()->user()->role === 'guru'))
                            <a href="{{ route('borrowings.create', ['item_id' => $item->id]) }}" class="flex-1 text-center py-2 rounded-xl bg-ocean-sea text-white text-xs font-extrabold">Pinjam</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full card-playful p-12 text-center">
            <x-cartoon-illustration type="empty-search" class="w-36 h-36 mx-auto mb-3" />
            <p class="font-display font-extrabold text-lg">Barang tidak ditemukan</p>
        </div>
        @endforelse
    </div>
    <div>{{ $items->links() }}</div>
</div>
@endsection
