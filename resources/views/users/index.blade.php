@extends('layouts.app')
@section('title', 'Data Pengguna')
@section('page-title', 'Manajemen Pengguna & Hak Akses')
@section('content')
<div class="space-y-5">
    <div class="flex justify-end"><a href="{{ route('users.create') }}" class="btn-playful bg-ocean-sea text-white text-sm">+ Tambah Pengguna</a></div>
    <div class="card-playful overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-ocean-pale text-xs uppercase"><tr><th class="p-4">Nama</th><th class="p-4">Email</th><th class="p-4">Role</th><th class="p-4">Kelas/Jabatan</th><th class="p-4 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y">
                @foreach($users as $u)
                <tr>
                    <td class="p-4 font-bold">{{ $u->name }}</td>
                    <td class="p-4">{{ $u->email }}</td>
                    <td class="p-4"><span class="px-2.5 py-1 rounded-xl bg-ocean-pale text-xs font-bold">{{ $u->roleLabel() }}</span></td>
                    <td class="p-4 text-xs">{{ $u->kelas_jabatan ?? '-' }}</td>
                    <td class="p-4 text-right"><a href="{{ route('users.edit', $u) }}" class="px-3 py-1 rounded-xl bg-accent-yellow/50 text-xs font-bold">Edit</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
