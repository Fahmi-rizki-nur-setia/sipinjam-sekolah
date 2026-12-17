@extends('layouts.app')
@section('title', 'Form Pengembalian')
@section('page-title', 'Proses Pengembalian Barang')
@section('content')
<div class="max-w-4xl mx-auto card-playful p-6 lg:p-8">
    <form method="POST" action="{{ route('returns.store', $borrowing) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-ocean-pale/50 p-4 rounded-2xl">
            <div><p class="text-xs">Kode Peminjaman</p><p class="font-black">{{ $borrowing->kode_peminjaman }}</p></div>
            <div><p class="text-xs">Peminjam</p><p class="font-black">{{ $borrowing->user->name }}</p></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-extrabold uppercase mb-1">Tanggal Pengembalian Aktual</label>
                <input type="date" name="tanggal_kembali_aktual" value="{{ now()->toDateString() }}" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
            <div>
                <label class="block text-xs font-extrabold uppercase mb-1">Foto Bukti Pengembalian (Opsional)</label>
                <input type="file" name="foto_bukti" accept="image/*" class="w-full px-3 py-2 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="font-display font-extrabold text-base">Pemeriksaan Kondisi per Item (Mendukung Pengembalian Bertahap)</h3>
            @foreach($borrowing->details as $d)
                @php $sisa = $d->jumlah_diserahkan - $d->jumlah_dikembalikan; @endphp
                @if($sisa > 0)
                <div class="p-4 rounded-2xl border-2 border-ocean-sky/60 space-y-3">
                    <div class="flex justify-between font-bold text-sm">
                        <span>{{ $d->item->nama_barang }}</span>
                        <span class="text-ocean-sea">Belum Kembali: {{ $sisa }} unit</span>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div><label class="font-bold block mb-1">Baik</label><input type="number" name="returns[{{ $d->id }}][jumlah_baik]" value="{{ $sisa }}" min="0" max="{{ $sisa }}" class="w-full px-3 py-2 rounded-xl border"></div>
                        <div><label class="font-bold block mb-1">Rusak Ringan</label><input type="number" name="returns[{{ $d->id }}][jumlah_rusak_ringan]" value="0" min="0" max="{{ $sisa }}" class="w-full px-3 py-2 rounded-xl border"></div>
                        <div><label class="font-bold block mb-1">Rusak Berat</label><input type="number" name="returns[{{ $d->id }}][jumlah_rusak_berat]" value="0" min="0" max="{{ $sisa }}" class="w-full px-3 py-2 rounded-xl border"></div>
                        <div><label class="font-bold block mb-1">Hilang</label><input type="number" name="returns[{{ $d->id }}][jumlah_hilang]" value="0" min="0" max="{{ $sisa }}" class="w-full px-3 py-2 rounded-xl border"></div>
                    </div>
                    <input type="text" name="returns[{{ $d->id }}][keterangan_kondisi]" placeholder="Keterangan kerusakan/kehilangan jika ada..." class="w-full px-3 py-2 rounded-xl bg-bone-base border text-xs">
                </div>
                @endif
            @endforeach
        </div>

        <div>
            <label class="block text-xs font-extrabold uppercase mb-1">Catatan Petugas</label>
            <textarea name="catatan_petugas" rows="2" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm"></textarea>
        </div>

        <button type="submit" class="btn-playful bg-ocean-sea text-white w-full py-3">Simpan Pengembalian & Update Stok</button>
    </form>
</div>
@endsection
