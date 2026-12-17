@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang Inventaris Baru')
@section('content')
<div class="max-w-3xl mx-auto card-playful p-6 lg:p-8">
    <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold mb-1">Nama Barang *</label>
                <input type="text" name="nama_barang" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Merek</label>
                <input type="text" name="merek" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Kategori *</label>
                <select name="category_id" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
                    @foreach($categories as $c) <option value="{{ $c->id }}">{{ $c->nama_kategori }}</option> @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Lokasi Penyimpanan *</label>
                <select name="location_id" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
                    @foreach($locations as $l) <option value="{{ $l->id }}">{{ $l->nama_lokasi }}</option> @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Jumlah Unit Awal *</label>
                <input type="number" name="jumlah_total" value="1" min="1" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Kondisi Umum *</label>
                <select name="kondisi_umum" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Tanggal Pengadaan</label>
                <input type="date" name="tanggal_pengadaan" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold mb-1">Sumber Pengadaan</label>
                <input type="text" name="sumber_pengadaan" placeholder="Dana BOS / Hibah" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Spesifikasi</label>
            <textarea name="spesifikasi" rows="2" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm"></textarea>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Foto Barang (Opsional)</label>
            <input type="file" name="foto" accept="image/*" class="w-full px-4 py-2 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
        </div>
        <label class="inline-flex items-center gap-2 text-sm font-bold">
            <input type="checkbox" name="boleh_dipinjam_siswa" value="1" checked> Boleh dipinjam oleh Siswa
        </label>
        <button type="submit" class="btn-playful bg-ocean-sea text-white w-full py-3">Simpan Barang Inventaris</button>
    </form>
</div>
@endsection
