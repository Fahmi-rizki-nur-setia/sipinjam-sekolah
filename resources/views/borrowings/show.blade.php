@extends('layouts.app')
@section('title', $borrowing->kode_peminjaman)
@section('page-title', 'Detail Transaksi Peminjaman')
@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 space-y-6">
        <div class="card-playful p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b pb-4">
                <div>
                    <p class="text-xs font-bold text-ocean-sea">Kode Transaksi</p>
                    <h2 class="font-display font-black text-2xl">{{ $borrowing->kode_peminjaman }}</h2>
                </div>
                <span class="px-3.5 py-1.5 rounded-2xl text-xs font-extrabold border {{ $borrowing->status->badgeColor() }}">{{ $borrowing->status->label() }}</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div><p class="text-xs text-ocean-sea">Peminjam</p><p class="font-bold">{{ $borrowing->user->name }} ({{ $borrowing->user->roleLabel() }})</p></div>
                <div><p class="text-xs text-ocean-sea">Periode Pinjam</p><p class="font-bold">{{ $borrowing->tanggal_pinjam->format('d M Y') }} — {{ $borrowing->estimasi_kembali->format('d M Y') }}</p></div>
                <div class="sm:col-span-2"><p class="text-xs text-ocean-sea">Tujuan Peminjaman</p><p class="font-semibold">{{ $borrowing->tujuan_peminjaman }}</p></div>
            </div>

            <div class="pt-3">
                <h3 class="font-display font-extrabold text-base mb-2">Rincian Barang</h3>
                <table class="w-full text-left text-sm border rounded-2xl overflow-hidden">
                    <thead class="bg-ocean-pale text-xs">
                        <tr><th class="p-3">Nama Barang</th><th class="p-3">Diminta</th><th class="p-3">Disetujui</th><th class="p-3">Diserahkan</th><th class="p-3">Dikembalikan</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($borrowing->details as $d)
                        <tr>
                            <td class="p-3 font-bold">{{ $d->item->nama_barang }}</td>
                            <td class="p-3">{{ $d->jumlah_diminta }}</td>
                            <td class="p-3">{{ $d->jumlah_disetujui }}</td>
                            <td class="p-3">{{ $d->jumlah_diserahkan }}</td>
                            <td class="p-3">{{ $d->jumlah_dikembalikan }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if(auth()->user()->hasRole(['admin', 'petugas']) && $borrowing->status === \App\Enums\BorrowingStatus::MENUNGGU_PERSETUJUAN)
        <div class="card-playful p-6 bg-accent-yellow/15 border-accent-yellow space-y-4">
            <h3 class="font-display font-extrabold text-lg">Pemeriksaan & Persetujuan Petugas</h3>
            <form method="POST" action="{{ route('borrowings.approval', $borrowing) }}" class="space-y-4">
                @csrf
                @foreach($borrowing->details as $d)
                <div class="flex items-center justify-between bg-white p-3 rounded-2xl border">
                    <span class="text-sm font-bold">{{ $d->item->nama_barang }} (Stok Tersedia: {{ $d->item->jumlah_tersedia }})</span>
                    <input type="number" name="approved_qty[{{ $d->id }}]" value="{{ min($d->jumlah_diminta, $d->item->jumlah_tersedia) }}" min="1" max="{{ $d->item->jumlah_tersedia }}" class="w-24 px-3 py-1.5 rounded-xl border text-sm font-bold">
                </div>
                @endforeach
                <div>
                    <label class="block text-xs font-bold mb-1">Catatan / Alasan (Wajib diisi jika menolak)</label>
                    <textarea name="alasan_catatan" rows="2" class="w-full px-3 py-2 rounded-2xl bg-white border text-sm"></textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit" name="keputusan" value="disetujui" class="btn-playful bg-accent-green text-ocean-deep text-sm">Setujui Peminjaman</button>
                    <button type="submit" name="keputusan" value="ditolak" class="btn-playful bg-accent-coral text-ocean-deep text-sm">Tolak Pengajuan</button>
                </div>
            </form>
        </div>
        @endif

        @if(auth()->user()->hasRole(['admin', 'petugas']) && in_array($borrowing->status, [\App\Enums\BorrowingStatus::DISETUJUI, \App\Enums\BorrowingStatus::SIAP_DIAMBIL]))
        <div class="card-playful p-6 bg-ocean-pale/60 space-y-4">
            <h3 class="font-display font-extrabold text-lg">Form Serah Terima Barang</h3>
            <form method="POST" action="{{ route('borrowings.handover', $borrowing) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold mb-1">Nama Penerima Aktual</label>
                    <input type="text" name="penerima_aktual" value="{{ $borrowing->user->name }}" required class="w-full px-3 py-2 rounded-2xl bg-white border text-sm">
                </div>
                @foreach($borrowing->details as $d)
                <div class="flex items-center justify-between bg-white p-3 rounded-2xl border">
                    <span class="text-sm font-bold">{{ $d->item->nama_barang }}</span>
                    <input type="number" name="jumlah_aktual[{{ $d->id }}]" value="{{ $d->jumlah_disetujui }}" min="1" max="{{ $d->item->jumlah_tersedia }}" class="w-24 px-3 py-1.5 rounded-xl border text-sm font-bold">
                </div>
                @endforeach
                <input type="text" name="catatan_kondisi_awal" placeholder="Catatan kondisi barang saat diserahkan" class="w-full px-3 py-2 rounded-2xl bg-white border text-sm">
                <button type="submit" class="btn-playful bg-ocean-sea text-white text-sm">Konfirmasi Penyerahan Barang</button>
            </form>
        </div>
        @endif

        @if(auth()->user()->hasRole(['admin', 'petugas']) && $borrowing->status === \App\Enums\BorrowingStatus::SEDANG_DIPINJAM)
            <a href="{{ route('returns.create', $borrowing) }}" class="btn-playful bg-accent-yellow text-ocean-deep">Proses Pengembalian Barang</a>
        @endif
    </div>

    <div class="lg:col-span-4 card-playful p-6 space-y-4">
        <h3 class="font-display font-extrabold text-lg">Timeline Proses</h3>
        <div class="space-y-4 border-l-2 border-ocean-sky pl-4 text-sm">
            <div>
                <p class="font-bold">1. Pengajuan Dibuat</p>
                <p class="text-xs text-ocean-sea">{{ $borrowing->created_at->format('d M Y H:i') }}</p>
            </div>
            @if($borrowing->approval)
            <div>
                <p class="font-bold">2. {{ ucfirst($borrowing->approval->keputusan) }}</p>
                <p class="text-xs text-ocean-sea">Oleh {{ $borrowing->approval->petugas->name }} • {{ $borrowing->approval->waktu_keputusan->format('d M Y H:i') }}</p>
                @if($borrowing->approval->alasan_catatan)<p class="text-xs italic mt-1">"{{ $borrowing->approval->alasan_catatan }}"</p>@endif
            </div>
            @endif
            @if($borrowing->handover)
            <div>
                <p class="font-bold">3. Barang Diserahkan</p>
                <p class="text-xs text-ocean-sea">Diterima oleh {{ $borrowing->handover->penerima_aktual }} • {{ $borrowing->handover->waktu_penyerahan->format('d M Y H:i') }}</p>
            </div>
            @endif
            @foreach($borrowing->returns as $ret)
            <div>
                <p class="font-bold">4. Pengembalian ({{ $ret->kode_pengembalian }})</p>
                <p class="text-xs text-ocean-sea">Tgl: {{ $ret->tanggal_kembali_aktual->format('d M Y') }} {{ $ret->is_terlambat ? "(Terlambat {$ret->hari_terlambat} hari)" : '(Tepat waktu)' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
