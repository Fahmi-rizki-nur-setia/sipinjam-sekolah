@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Pengguna Baru')
@section('content')
<div class="max-w-xl mx-auto card-playful p-6">
    <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
        @csrf
        <input type="text" name="name" placeholder="Nama Lengkap" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm">
        <input type="email" name="email" placeholder="Email" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm">
        <input type="text" name="nomor_induk" placeholder="NIP / NISN" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm">
        <select name="role" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm">
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
            <option value="petugas">Petugas Inventaris</option>
            <option value="kepala_sekolah">Kepala Sekolah</option>
            <option value="admin">Administrator</option>
        </select>
        <input type="text" name="kelas_jabatan" placeholder="Kelas / Jabatan" class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm">
        <input type="password" name="password" placeholder="Password (min 6 karakter)" required class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm">
        <button type="submit" class="btn-playful bg-ocean-sea text-white w-full py-3">Simpan Pengguna</button>
    </form>
</div>
@endsection
