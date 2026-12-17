<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — InvenSekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ocean: { deep: '#164E63', sea: '#237C9B', light: '#65B8D0', sky: '#B9E4EF', pale: '#E7F4F5' },
                        bone: { base: '#F8F6EF', ivory: '#F1EEE5', white: '#FFFFFF' },
                        accent: { yellow: '#F4CD75', coral: '#EF927E', green: '#A6C9AE' }
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8F6EF; color: #164E63; }
        h1, h2, h3, .font-display { font-family: 'Nunito', sans-serif; }
        .shadow-tactile { box-shadow: 0 3px 0 0 #164E63; }
        .btn-playful { display:inline-flex; align-items:center; justify-content:center; gap:.5rem; font-family:'Nunito',sans-serif; font-weight:800; border-radius:1rem; padding:.6rem 1.25rem; box-shadow:0 3px 0 0 #164E63; transition:all .2s; }
        .btn-playful:hover { transform:translateY(-2px); box-shadow:0 5px 0 0 #164E63; }
        .btn-playful:active { transform:translateY(2px); box-shadow:0 1px 0 0 #164E63; }
        .card-playful { background:#fff; border-radius:1.5rem; border:2px solid rgba(185,228,239,.7); box-shadow:0 10px 25px -5px rgba(22,78,99,.07); transition:all .25s; }
        .card-playful:hover { border-color:#65B8D0; }
        @keyframes gentleFloat { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-6px)} }
        .cartoon-float { animation: gentleFloat 4s ease-in-out infinite; }
    </style>
</head>
<body class="bg-bone-base text-ocean-deep antialiased">
<div class="min-h-screen flex flex-col lg:flex-row">
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-ocean-deep/40 z-40 hidden lg:hidden"></div>

    <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-50 h-screen w-72 bg-white border-r-2 border-ocean-sky/70 flex flex-col transition-all duration-300 -translate-x-full lg:translate-x-0">
        <div class="p-5 flex items-center justify-between border-b-2 border-bone-ivory">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-ocean-sea text-white flex items-center justify-center shadow-tactile">
                    <i data-lucide="backpack" class="w-6 h-6"></i>
                </div>
                <div class="sidebar-label">
                    <span class="font-display font-black text-xl tracking-tight text-ocean-deep block leading-none">InvenSekolah</span>
                    <span class="text-xs font-semibold text-ocean-sea">Sarpras & Peminjaman</span>
                </div>
            </a>
            <button onclick="toggleSidebarCollapse()" class="hidden lg:flex w-8 h-8 rounded-xl bg-ocean-pale text-ocean-deep items-center justify-center hover:bg-ocean-sky">
                <i data-lucide="panel-left-close" class="w-4 h-4"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto p-4 space-y-1.5 text-sm">
            <p class="px-3 text-[11px] font-extrabold uppercase tracking-wider text-ocean-sea/70 mb-2 sidebar-label">Menu Utama</p>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('dashboard') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Dashboard</span>
            </a>
            <a href="{{ route('catalog.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('catalog.*') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="shapes" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Katalog Inventaris</span>
            </a>

            @if(auth()->user()->hasRole(['guru', 'siswa']))
            <a href="{{ route('borrowings.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('borrowings.create') ? 'bg-accent-yellow text-ocean-deep shadow-tactile' : 'hover:bg-accent-yellow/30' }}">
                <i data-lucide="hand-helping" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Ajukan Peminjaman</span>
            </a>
            @endif

            <a href="{{ route('borrowings.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('borrowings.index') || request()->routeIs('borrowings.show') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="clipboard-list" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">{{ auth()->user()->hasRole(['guru', 'siswa']) ? 'Riwayat Peminjaman' : 'Daftar Peminjaman' }}</span>
            </a>

            @if(auth()->user()->hasRole(['admin', 'petugas']))
            <p class="px-3 pt-4 text-[11px] font-extrabold uppercase tracking-wider text-ocean-sea/70 mb-2 sidebar-label">Operasional Sarpras</p>
            <a href="{{ route('returns.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('returns.index') || request()->routeIs('returns.create') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="package-check" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Pengembalian Barang</span>
            </a>
            <a href="{{ route('returns.history') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('returns.history') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="history" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Riwayat Pengembalian</span>
            </a>
            <a href="{{ route('items.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('items.*') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="boxes" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Data Inventaris</span>
            </a>
            @endif

            @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('categories.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('categories.*') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="tags" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Kategori & Lokasi</span>
            </a>
            <a href="{{ route('users.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('users.*') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="users" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Data Pengguna</span>
            </a>
            @endif

            @if(auth()->user()->hasRole(['admin', 'petugas', 'kepala_sekolah']))
            <p class="px-3 pt-4 text-[11px] font-extrabold uppercase tracking-wider text-ocean-sea/70 mb-2 sidebar-label">Laporan & Audit</p>
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('reports.*') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="bar-chart-3" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Laporan & Export</span>
            </a>
            @endif

            @if(auth()->user()->hasRole(['admin', 'kepala_sekolah']))
            <a href="{{ route('audit-logs.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('audit-logs.*') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="shield-check" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Audit Log</span>
            </a>
            @endif

            @if(auth()->user()->hasRole('admin'))
            <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl font-semibold transition {{ request()->routeIs('settings.*') ? 'bg-ocean-sea text-white shadow-tactile' : 'hover:bg-ocean-pale' }}">
                <i data-lucide="settings" class="w-5 h-5 shrink-0"></i><span class="sidebar-label">Pengaturan Sistem</span>
            </a>
            @endif
        </nav>

        <div class="p-4 border-t-2 border-bone-ivory bg-bone-base/60">
            <div class="flex items-center gap-3">
                <a href="{{ route('profile.index') }}" class="w-10 h-10 rounded-2xl bg-accent-yellow border-2 border-ocean-deep flex items-center justify-center font-display font-black text-ocean-deep shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </a>
                <a href="{{ route('profile.index') }}" class="min-w-0 flex-1 sidebar-label">
                    <p class="text-sm font-bold truncate">{{ auth()->user()->name }}</p>
                    <span class="inline-block text-[11px] font-bold px-2 py-0.5 rounded-lg bg-ocean-sky/60 text-ocean-deep">
                        {{ auth()->user()->roleLabel() }}
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2 rounded-xl text-ocean-deep hover:bg-accent-coral/30" title="Keluar">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-30 bg-bone-base/95 border-b-2 border-bone-ivory px-4 lg:px-8 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button onclick="toggleMobileSidebar()" class="lg:hidden p-2.5 rounded-2xl bg-white border-2 border-ocean-sky">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div>
                    <h1 class="font-display font-extrabold text-xl lg:text-2xl text-ocean-deep">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-ocean-sea hidden sm:block">@yield('page-subtitle', 'Sistem Informasi Inventaris Sekolah')</p>
                </div>
            </div>

            @php
                $unreadCount = auth()->user()->appNotifications()->whereNull('read_at')->count();
                $recentNotifs = auth()->user()->appNotifications()->take(5)->get();
            @endphp
            <div class="relative">
                <button onclick="document.getElementById('notif-dropdown').classList.toggle('hidden')" class="relative p-2.5 rounded-2xl bg-white border-2 border-ocean-sky hover:border-ocean-sea">
                    <i data-lucide="bell" class="w-5 h-5 text-ocean-deep"></i>
                    @if($unreadCount > 0)
                        <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-accent-coral border-2 border-white text-[10px] font-black flex items-center justify-center">{{ $unreadCount }}</span>
                    @endif
                </button>
                <div id="notif-dropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-3xl border-2 border-ocean-sky shadow-xl overflow-hidden z-50">
                    <div class="p-4 bg-ocean-pale flex items-center justify-between border-b border-ocean-sky/50">
                        <span class="font-display font-extrabold text-sm">Notifikasi</span>
                        <a href="{{ route('notifications.index') }}" class="text-xs font-bold text-ocean-sea hover:underline">Lihat Semua</a>
                    </div>
                    <div class="max-h-72 overflow-y-auto divide-y divide-bone-ivory">
                        @forelse($recentNotifs as $notif)
                            <a href="{{ $notif->url ?? route('notifications.index') }}" class="block p-3.5 hover:bg-bone-base {{ is_null($notif->read_at) ? 'bg-ocean-pale/40' : '' }}">
                                <p class="text-xs font-bold">{{ $notif->judul }}</p>
                                <p class="text-xs text-ocean-sea mt-0.5">{{ $notif->pesan }}</p>
                            </a>
                        @empty
                            <div class="p-6 text-center text-xs text-ocean-sea">Belum ada notifikasi.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </header>

        @if(session('success') || session('error') || $errors->any())
        <div class="mx-4 lg:mx-8 mt-4 p-4 rounded-2xl border-2 flex items-center justify-between gap-3 {{ session('success') ? 'bg-accent-green/30 border-accent-green' : 'bg-accent-coral/30 border-accent-coral' }}">
            <span class="text-sm font-bold">{{ session('success') ?? session('error') ?? $errors->first() }}</span>
            <button onclick="this.parentElement.remove()"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        @endif

        <main class="flex-1 p-4 lg:p-8">@yield('content')</main>
    </div>
</div>
<script>
    lucide.createIcons();
    function toggleMobileSidebar() {
        document.getElementById('sidebar').classList.toggle('-translate-x-full');
        document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }
    function toggleSidebarCollapse() {
        const s = document.getElementById('sidebar');
        s.classList.toggle('w-72'); s.classList.toggle('w-20');
        document.querySelectorAll('.sidebar-label').forEach(el => el.classList.toggle('hidden'));
    }
</script>
@stack('scripts')
</body>
</html>
