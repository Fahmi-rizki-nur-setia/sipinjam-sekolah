@extends('layouts.app')
@section('title', 'Edit Barang')
@section('page-title', 'Edit Barang Inventaris')
@section('content')
<div class="max-w-3xl mx-auto card-playful p-6 lg:p-8">
    <form method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1">Nama Barang</label>
                <input type="text" name="nama_barang" value="{{ $item->nama_barang }}" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Merek</label>
                <input type="text" name="merek" value="{{ $item->merek }}" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Kategori</label>
                <select name="category_id" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
                    @foreach($categories as $c) <option value="{{ $c->id }}" @selected($item->category_id == $c->id)>{{ $c->nama_kategori }}</option> @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Lokasi</label>
                <select name="location_id" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
                    @foreach($locations as $l) <option value="{{ $l->id }}" @selected($item->location_id == $l->id)>{{ $l->nama_lokasi }}</option> @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Tambah Unit Stok Baru (Saat ini: {{ $item->jumlah_total }})</label>
                <input type="number" name="tambah_stok" value="0" min="0" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Kondisi Umum</label>
                <select name="kondisi_umum" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
                    <option value="baik" @selected($item->kondisi_umum === 'baik')>Baik</option>
                    <option value="rusak_ringan" @selected($item->kondisi_umum === 'rusak_ringan')>Rusak Ringan</option>
                    <option value="rusak_berat" @selected($item->kondisi_umum === 'rusak_berat')>Rusak Berat</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Spesifikasi</label>
            <textarea name="spesifikasi" rows="2" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">{{ $item->spesifikasi }}</textarea>
        </div>
        <label class="inline-flex items-center gap-2 text-sm font-bold">
            <input type="checkbox" name="boleh_dipinjam_siswa" value="1" @checked($item->boleh_dipinjam_siswa)> Boleh dipinjam oleh Siswa
        </label>
        <button type="submit" class="btn-playful bg-ocean-sea text-white w-full py-3">Perbarui Barang</button>
    </form>
</div>
@endsection
