<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditAndNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('role')
            ->orderBy('name')
            ->paginate(15);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request, AuditAndNotificationService $audit)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email'],
            'nomor_induk' => ['nullable', 'string', 'unique:users,nomor_induk'],
            'role' => ['required', 'in:admin,petugas,guru,siswa,kepala_sekolah'],
            'kelas_jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        $audit->log(
            'Pengguna',
            'Tambah Pengguna',
            "Menambahkan pengguna {$user->name} ({$user->roleLabel()})"
        );

        return redirect()->route('users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user, AuditAndNotificationService $audit)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
            'nomor_induk' => ['nullable', 'string', 'unique:users,nomor_induk,' . $user->id],
            'role' => ['required', 'in:admin,petugas,guru,siswa,kepala_sekolah'],
            'kelas_jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        $audit->log(
            'Pengguna',
            'Update Pengguna',
            "Memperbarui akun {$user->name}"
        );

        return redirect()->route('users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
