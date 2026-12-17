@extends('layouts.app')
@section('title', 'Data Inventaris')
@section('page-title', 'Manajemen Data Barang Inventaris')
@section('content')
<div class="space-y-5">
    <div class="flex flex-wrap justify-between gap-3">
        <form method="GET" class="flex flex-wrap gap-2 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode / nama barang..." class="px-4 py-2 rounded-2xl bg-white border-2 border-ocean-sky text-sm">
            <button type="submit" class="btn-playful bg-ocean-pale text-ocean-deep text-sm">Cari</button>
        </form>
        <a href="{{ route('items.create') }}" class="btn-playful bg-ocean-sea text-white text-sm">+ Tambah Barang Baru</a>
    </div>

    <div class="card-playful overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-ocean-pale text-xs uppercase">
                    <tr><th class="p-4">Kode</th><th class="p-4">Nama Barang</th><th class="p-4">Kategori & Lokasi</th><th class="p-4">Stok (Tersedia/Total)</th><th class="p-4 text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($items as $item)
                    <tr>
                        <td class="p-4 font-bold">{{ $item->kode_inventaris }}</td>
                        <td class="p-4 font-bold">{{ $item->nama_barang }}</td>
                        <td class="p-4 text-xs">{{ $item->category->nama_kategori }} • {{ $item->location->nama_lokasi }}</td>
                        <td class="p-4 font-bold">{{ $item->jumlah_tersedia }} / {{ $item->jumlah_total }}</td>
                        <td class="p-4 text-right space-x-2">
                            <a href="{{ route('items.edit', $item) }}" class="px-3 py-1.5 rounded-xl bg-accent-yellow/50 text-xs font-bold">Edit</a>
                            <form method="POST" action="{{ route('items.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus barang ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-accent-coral/40 text-xs font-bold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    {{ $items->links() }}
</div>
@endsection
