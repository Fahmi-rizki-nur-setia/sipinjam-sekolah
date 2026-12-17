@extends('layouts.app')
@section('title', 'Audit Log')
@section('page-title', 'Audit Log Aktivitas Sistem')
@section('content')
<div class="card-playful overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-ocean-pale text-xs uppercase"><tr><th class="p-4">Waktu</th><th class="p-4">Pengguna</th><th class="p-4">Modul</th><th class="p-4">Aktivitas</th><th class="p-4">Deskripsi</th></tr></thead>
        <tbody class="divide-y">
            @foreach($logs as $l)
            <tr>
                <td class="p-4 text-xs">{{ $l->created_at->format('d/m/Y H:i:s') }}</td>
                <td class="p-4 font-bold">{{ $l->user->name ?? 'Sistem' }}</td>
                <td class="p-4 text-xs">{{ $l->modul }}</td>
                <td class="p-4 font-bold">{{ $l->aktivitas }}</td>
                <td class="p-4 text-xs">{{ $l->deskripsi }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
