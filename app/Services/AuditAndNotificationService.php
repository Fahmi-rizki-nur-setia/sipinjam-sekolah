<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\User;

class AuditAndNotificationService
{
    public function log(string $modul, string $aktivitas, string $deskripsi, ?array $perubahan = null): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'modul' => $modul,
            'aktivitas' => $aktivitas,
            'deskripsi' => $deskripsi,
            'ip_address' => request()->ip(),
            'data_perubahan' => $perubahan,
        ]);
    }

    public function notifyUser(int $userId, string $judul, string $pesan, string $tipe = 'info', ?string $url = null): void
    {
        AppNotification::create([
            'user_id' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'tipe' => $tipe,
            'url' => $url,
        ]);
    }

    public function notifyStaff(string $judul, string $pesan, string $tipe = 'info', ?string $url = null): void
    {
        $staffIds = User::whereIn('role', ['admin', 'petugas'])
            ->where('is_active', true)
            ->pluck('id');

        foreach ($staffIds as $id) {
            $this->notifyUser($id, $judul, $pesan, $tipe, $url);
        }
    }
}
