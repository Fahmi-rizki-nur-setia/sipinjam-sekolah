@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')
@section('page-title', 'Formulir Pengajuan Peminjaman Barang')
@section('content')
<div class="max-w-3xl mx-auto card-playful p-6 lg:p-8">
    <form method="POST" action="{{ route('borrowings.store') }}" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-extrabold uppercase mb-1.5">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', now()->toDateString()) }}" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
            <div>
                <label class="block text-xs font-extrabold uppercase mb-1.5">Estimasi Tanggal Pengembalian</label>
                <input type="date" name="estimasi_kembali" value="{{ old('estimasi_kembali', now()->addDay()->toDateString()) }}" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-extrabold uppercase mb-1.5">Tujuan / Keperluan Peminjaman</label>
            <textarea name="tujuan_peminjaman" rows="3" required placeholder="Contoh: Praktikum Fisika kelas XI IPA 2 di Lab IPA" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">{{ old('tujuan_peminjaman') }}</textarea>
        </div>

        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <label class="text-xs font-extrabold uppercase">Daftar Barang yang Dipinjam</label>
                <button type="button" onclick="addItemRow()" class="text-xs font-extrabold px-3 py-1.5 rounded-xl bg-ocean-pale hover:bg-ocean-sky">+ Tambah Baris Barang</button>
            </div>
            <div id="items-container" class="space-y-2.5">
                <div class="grid grid-cols-12 gap-2 item-row">
                    <div class="col-span-8">
                        <select name="items[0][item_id]" required class="w-full px-3 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
                            <option value="">-- Pilih Barang --</option>
                            @foreach($items as $it)
                                <option value="{{ $it->id }}" @selected($selectedItemId == $it->id)>{{ $it->nama_barang }} (Tersedia: {{ $it->jumlah_tersedia }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-3">
                        <input type="number" name="items[0][jumlah]" value="1" min="1" required class="w-full px-3 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm" placeholder="Jml">
                    </div>
                    <div class="col-span-1 flex items-center justify-center">
                        <button type="button" onclick="this.closest('.item-row').remove()" class="text-red-600 font-bold">X</button>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-extrabold uppercase mb-1.5">Catatan Tambahan (Opsional)</label>
            <input type="text" name="catatan_peminjam" value="{{ old('catatan_peminjam') }}" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
        </div>

        <button type="submit" class="btn-playful bg-ocean-sea text-white w-full py-3">Kirim Pengajuan Peminjaman</button>
    </form>
</div>
@endsection
@push('scripts')
<script>
let idx = 1;
function addItemRow() {
    const container = document.getElementById('items-container');
    const first = container.querySelector('.item-row').cloneNode(true);
    first.querySelector('select').name = `items[${idx}][item_id]`;
    first.querySelector('select').value = '';
    first.querySelector('input').name = `items[${idx}][jumlah]`;
    first.querySelector('input').value = 1;
    container.appendChild(first);
    idx++;
}
</script>
@endpush
