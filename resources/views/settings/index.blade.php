@extends('layouts.app')
@section('title', 'Pengaturan Sistem')
@section('page-title', 'Pengaturan Sistem Sekolah')
@section('content')
<div class="max-w-xl mx-auto card-playful p-6">
    <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
        @csrf
        <div><label class="block text-xs font-bold mb-1">Nama Sekolah</label><input type="text" name="nama_sekolah" value="{{ $settings['nama_sekolah'] ?? 'SMA Negeri 1 Nusantara' }}" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Maksimal Hari Peminjaman Siswa</label><input type="number" name="maksimal_hari_pinjam_siswa" value="{{ $settings['maksimal_hari_pinjam_siswa'] ?? 3 }}" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"></div>
        <button type="submit" class="btn-playful bg-ocean-sea text-white w-full py-3">Simpan Pengaturan</button>
    </form>
</div>
@endsection
