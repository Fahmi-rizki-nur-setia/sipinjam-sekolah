@extends('layouts.app')
@section('title', 'Notifikasi')
@section('page-title', 'Semua Notifikasi')
@section('content')
<div class="max-w-3xl mx-auto space-y-4">
    <form method="POST" action="{{ route('notifications.readAll') }}" class="flex justify-end">
        @csrf
        <button type="submit" class="btn-playful bg-ocean-pale text-ocean-deep text-xs">Tandai Semua Dibaca</button>
    </form>
    <div class="card-playful divide-y">
        @forelse($notifications as $n)
        <div class="p-4 {{ is_null($n->read_at) ? 'bg-ocean-pale/40' : '' }}">
            <p class="font-bold text-sm">{{ $n->judul }}</p>
            <p class="text-xs text-ocean-sea mt-1">{{ $n->pesan }}</p>
            <span class="text-[10px] text-gray-400">{{ $n->created_at->diffForHumans() }}</span>
        </div>
        @empty
        <div class="p-8 text-center text-sm text-ocean-sea">Belum ada notifikasi.</div>
        @endforelse
    </div>
</div>
@endsection
