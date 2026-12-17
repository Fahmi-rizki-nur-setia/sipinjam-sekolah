<?php

namespace App\Http\Controllers;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->appNotifications()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markAllRead()
    {
        auth()->user()->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);
        return back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }
}
