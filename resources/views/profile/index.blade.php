@extends('layouts.app')
@section('title', 'Profil Saya')
@section('page-title', 'Pengaturan Profil Akun')
@section('content')
<div class="max-w-xl mx-auto card-playful p-6">
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf @method('PUT')
        <div><label class="block text-xs font-bold mb-1">Nama Lengkap</label><input type="text" name="name" value="{{ $user->name }}" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Email (Tidak dapat diubah)</label><input type="text" value="{{ $user->email }}" disabled class="w-full px-4 py-2.5 rounded-2xl bg-gray-100 border text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">No. HP</label><input type="text" name="no_hp" value="{{ $user->no_hp }}" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Password Baru (Opsional)</label><input type="password" name="password" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"></div>
        <div><label class="block text-xs font-bold mb-1">Konfirmasi Password Baru</label><input type="password" name="password_confirmation" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"></div>
        <button type="submit" class="btn-playful bg-ocean-sea text-white w-full py-3">Simpan Profil</button>
    </form>
</div>
@endsection
