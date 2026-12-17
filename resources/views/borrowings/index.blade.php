@extends('layouts.app')
@section('title', 'Daftar Peminjaman')
@section('page-title', 'Daftar Pengajuan & Transaksi Peminjaman')
@section('content')
<div class="space-y-5">
    <form method="GET" class="card-playful p-4 flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama peminjam..." class="flex-1 min-w-[200px] px-4 py-2 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
        <select name="status" class="px-4 py-2 rounded-2xl bg-bone-base border-2 border-ocean-sky text-sm">
            <option value="">Semua Status</option>
            @foreach(\App\Enums\BorrowingStatus::cases() as $st)
                <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-playful bg-ocean-sea text-white text-sm">Filter</button>
    </form>

    <div class="card-playful overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-ocean-pale text-xs uppercase">
                    <tr>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Peminjam</th>
                        <th class="p-4">Jadwal Pinjam</th>
                        <th class="p-4">Barang</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($borrowings as $b)
                    <tr class="hover:bg-bone-base/50">
                        <td class="p-4 font-bold">{{ $b->kode_peminjaman }}</td>
                        <td class="p-4"><p class="font-bold">{{ $b->user->name }}</p><p class="text-xs text-ocean-sea">{{ $b->user->roleLabel() }}</p></td>
                        <td class="p-4 text-xs">{{ $b->tanggal_pinjam->format('d/m/Y') }} s/d {{ $b->estimasi_kembali->format('d/m/Y') }}</td>
                        <td class="p-4 text-xs">{{ $b->details->count() }} jenis barang</td>
                        <td class="p-4"><span class="px-2.5 py-1 rounded-xl text-xs font-bold border {{ $b->status->badgeColor() }}">{{ $b->status->label() }}</span></td>
                        <td class="p-4 text-right"><a href="{{ route('borrowings.show', $b) }}" class="btn-playful bg-ocean-pale text-ocean-deep text-xs py-1.5 px-3">Detail & Proses</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-8 text-center text-sm text-ocean-sea">Belum ada data peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{ $borrowings->links() }}
</div>
@endsection
