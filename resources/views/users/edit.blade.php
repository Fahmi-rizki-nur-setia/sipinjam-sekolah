
@extends('layouts.app')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Data Pengguna')

@section('content')
<div class="max-w-xl mx-auto card-playful p-6">
    <form method="POST"
          action="{{ route('users.update', ['user' => $user->id]) }}"
          class="space-y-4">

        @csrf
        @method('PUT')

        <input
            type="text"
            name="name"
            value="{{ old('name', $user->name) }}"
            required
            class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"
        >

        <input
            type="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            required
            class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"
        >

        <select
            name="role"
            class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"
        >
            @foreach(['admin', 'petugas', 'guru', 'siswa', 'kepala_sekolah'] as $r)
                <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>
                    {{ ucfirst(str_replace('_', ' ', $r)) }}
                </option>
            @endforeach
        </select>

        <input
            type="text"
            name="kelas_jabatan"
            value="{{ old('kelas_jabatan', $user->kelas_jabatan) }}"
            class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"
        >

        <input
            type="password"
            name="password"
            placeholder="Password baru (kosongkan jika tidak diubah)"
            class="w-full px-4 py-2.5 rounded-2xl bg-bone-base border text-sm"
        >

        <label class="inline-flex items-center gap-2 text-sm font-bold">
            <input
                type="checkbox"
                name="is_active"
                value="1"
                @checked(old('is_active', $user->is_active))
            >
            Akun Aktif
        </label>

        <button type="submit" class="btn-playful bg-ocean-sea text-white w-full py-3">
            Update Pengguna
        </button>
    </form>
</div>
@endsection
