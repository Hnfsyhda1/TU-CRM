<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Administrasi & CRM Tata Usaha')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F4F6F9] text-slate-800 min-h-screen">
    @php
        $user = auth()->user();
        $roleLabel = match($user->role) {
            'admin' => 'Admin Tata Usaha',
            'orangtua' => 'Orang Tua / Wali Murid',
            default => 'Siswa',
        };
        $notifCount = $user->role === 'admin'
            ? (\App\Models\PengajuanDokumen::where('status_pengajuan', 'Menunggu')->count() + \App\Models\TiketCrm::where('status_tiket', 'Buka')->count())
            : \App\Models\PengajuanDokumen::where('id_siswa', $user->id)->where('status_pengajuan', 'Selesai')->count();

        $isDashboard = request()->routeIs('admin.dashboard', 'siswa.dashboard', 'orangtua.dashboard');
        $homeRoute = match($user->role) {
            'admin' => route('admin.dashboard'),
            'orangtua' => route('orangtua.dashboard'),
            default => route('siswa.dashboard'),
        };
    @endphp

    <!-- Drawer Menu Mobile (Slide-over) -->
    <div id="mobileDrawer" class="fixed inset-0 z-50 hidden md:hidden">
        <div onclick="toggleMobileDrawer()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <aside class="relative w-72 max-w-[82vw] h-full bg-slate-900 text-white flex flex-col justify-between p-5 shadow-2xl">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-amber-300/20 p-1 flex items-center justify-center flex-shrink-0 shadow">
                            <svg class="w-full h-full" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="50" cy="50" r="46" fill="#FACC15" stroke="#CA8A04" stroke-width="3"/>
                                <circle cx="50" cy="50" r="37" fill="#FFFFFF" stroke="#1D4ED8" stroke-width="2.5"/>
                                <polygon points="50,15 83,50 50,85 17,50" fill="#1E40AF"/>
                                <circle cx="50" cy="50" r="16" fill="#FEF08A" stroke="#16A34A" stroke-width="2.5"/>
                                <path d="M43 43L57 57M57 43L43 57" stroke="#15803D" stroke-width="3.5" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-sm">SI-TU &amp; CRM</p>
                            <p class="text-[11px] text-slate-400">Layanan Tata Usaha</p>
                        </div>
                    </div>
                    <button type="button" onclick="toggleMobileDrawer()" class="p-1.5 rounded-lg text-slate-400 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <nav class="mt-5 space-y-1.5 text-sm">
                    @if($user->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Dashboard Admin TU</a>
                        <a href="{{ route('admin.pengajuan.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.pengajuan.*') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Kelola Pengajuan Surat</a>
                        <a href="{{ route('tiket.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('tiket.*') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Layanan Ticketing CRM</a>
                        <a href="{{ route('admin.master.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.master.*') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Master Data Layanan</a>
                    @elseif($user->role === 'siswa')
                        <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('siswa.dashboard') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Riwayat Pengajuan Saya</a>
                        <a href="{{ route('pengajuan.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('pengajuan.create') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Ajukan Dokumen Baru</a>
                    @else
                        <a href="{{ route('orangtua.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('orangtua.dashboard') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Layanan Dokumen Anak</a>
                        <a href="{{ route('pengajuan.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('pengajuan.create') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Ajukan Dokumen Baru</a>
                        <a href="{{ route('tiket.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('tiket.*') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">Ticketing Pengaduan CRM</a>
                    @endif
                </nav>
            </div>

            <div class="pt-4 border-t border-slate-800">
                <div class="bg-slate-800/90 rounded-xl p-3 mb-3">
                    <p class="text-xs font-semibold text-white truncate">{{ $user->name }}</p>
                    <p class="text-[11px] text-blue-300">{{ $roleLabel }}</p>
                    @if($user->nomor_induk)
                        <p class="text-[11px] text-slate-400 mt-0.5">ID: {{ $user->nomor_induk }}</p>
                    @endif
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold transition">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>
    </div>

    <!-- Sidebar Desktop Fixed (>= md, Terkunci Setinggi Layar) -->
    <aside class="hidden md:flex md:fixed md:inset-y-0 md:left-0 md:z-40 w-64 bg-slate-900 text-white flex-col justify-between overflow-y-auto">
        <div>
            <div class="p-5 border-b border-slate-800 flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-amber-300/20 p-1 flex items-center justify-center flex-shrink-0 shadow">
                    <svg class="w-full h-full" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="46" fill="#FACC15" stroke="#CA8A04" stroke-width="3"/>
                        <circle cx="50" cy="50" r="37" fill="#FFFFFF" stroke="#1D4ED8" stroke-width="2.5"/>
                        <polygon points="50,15 83,50 50,85 17,50" fill="#1E40AF"/>
                        <circle cx="50" cy="50" r="16" fill="#FEF08A" stroke="#16A34A" stroke-width="2.5"/>
                        <path d="M43 43L57 57M57 43L43 57" stroke="#15803D" stroke-width="3.5" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-sm leading-tight">SI-TU &amp; CRM</p>
                    <p class="text-xs text-slate-400">Layanan Tata Usaha</p>
                </div>
            </div>

            <nav class="p-4 space-y-1.5 text-sm">
                @if($user->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Dashboard Admin TU</span>
                    </a>
                    <a href="{{ route('admin.pengajuan.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.pengajuan.*') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Kelola Pengajuan Surat</span>
                    </a>
                    <a href="{{ route('tiket.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('tiket.*') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Layanan Ticketing CRM</span>
                    </a>
                    <a href="{{ route('admin.master.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.master.*') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Master Data Layanan</span>
                    </a>
                @elseif($user->role === 'siswa')
                    <a href="{{ route('siswa.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('siswa.dashboard') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Riwayat Pengajuan Saya</span>
                    </a>
                    <a href="{{ route('pengajuan.create') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('pengajuan.create') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Ajukan Dokumen Baru</span>
                    </a>
                @else
                    <a href="{{ route('orangtua.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('orangtua.dashboard') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Layanan Dokumen Anak</span>
                    </a>
                    <a href="{{ route('pengajuan.create') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('pengajuan.create') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Ajukan Dokumen Baru</span>
                    </a>
                    <a href="{{ route('tiket.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('tiket.*') ? 'bg-[#1D63B8] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Ticketing Pengaduan CRM</span>
                    </a>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800">
            <div class="bg-slate-800/80 rounded-xl p-3 mb-3">
                <p class="text-xs font-semibold text-white truncate">{{ $user->name }}</p>
                <p class="text-[11px] text-blue-300">{{ $roleLabel }}</p>
                @if($user->nomor_induk)
                    <p class="text-[11px] text-slate-400 mt-0.5">ID: {{ $user->nomor_induk }}</p>
                @endif
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full py-2 px-3 rounded-xl bg-rose-600/90 hover:bg-rose-600 text-white text-xs font-semibold transition">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- Area Konten Utama -->
    <div class="min-h-screen flex flex-col min-w-0 md:pl-64">
        <!-- Mobile Top App Bar -->
        <header class="md:hidden sticky top-0 z-30 bg-white border-b border-slate-200/80 px-4 py-3 flex items-center justify-between">
            @if($isDashboard)
                <button type="button" onclick="toggleMobileDrawer()" class="p-1.5 -ml-1.5 rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            @else
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : $homeRoute }}" class="p-1.5 -ml-1.5 rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Kembali">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/></svg>
                </a>
            @endif

            <h1 class="text-base font-bold text-slate-900 truncate px-2">@hasSection('mobile_title')@yield('mobile_title')@else@yield('header_title', 'Dashboard')@endif</h1>

            <a href="{{ $user->role === 'admin' ? route('tiket.index') : $homeRoute }}" class="relative p-1.5 -mr-1.5 rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Notifikasi">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                @if($notifCount > 0)
                    <span class="absolute top-1 right-1 w-4 h-4 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">
                        {{ $notifCount > 9 ? '9+' : $notifCount }}
                    </span>
                @endif
            </a>
        </header>

        <!-- Desktop Top Header (>= md) -->
        <header class="hidden md:flex bg-white border-b border-slate-200 px-6 py-4 items-center justify-between gap-2">
            <div>
                <h1 class="text-lg font-bold text-slate-800">@yield('header_title', 'Dashboard')</h1>
                <p class="text-xs text-slate-500">@yield('header_subtitle', 'Sistem Informasi Administrasi Tata Usaha Berbasis CRM')</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-xs text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full">
                    {{ now()->translatedFormat('l, d F Y') }}
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 pb-24 md:pb-8 max-w-7xl w-full mx-auto space-y-5">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs sm:text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs sm:text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs sm:text-sm">
                    <p class="font-semibold mb-1">Periksa kembali isian formulir berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bottom Navigation Bar Khusus Mobile (< md) -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-slate-200 px-2 py-1.5 grid grid-cols-4 text-[10px] font-medium">
        @if($user->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center justify-center py-1 {{ request()->routeIs('admin.dashboard') ? 'text-[#1D63B8] font-bold' : 'text-slate-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('admin.pengajuan.index') }}" class="flex flex-col items-center justify-center py-1 {{ request()->routeIs('admin.pengajuan.*') ? 'text-[#1D63B8] font-bold' : 'text-slate-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Pengajuan</span>
            </a>
            <a href="{{ route('tiket.index') }}" class="flex flex-col items-center justify-center py-1 {{ request()->routeIs('tiket.*') ? 'text-[#1D63B8] font-bold' : 'text-slate-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                <span>Tiket CRM</span>
            </a>
            <a href="{{ route('admin.master.index') }}" class="flex flex-col items-center justify-center py-1 {{ request()->routeIs('admin.master.*') ? 'text-[#1D63B8] font-bold' : 'text-slate-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Master</span>
            </a>
        @elseif($user->role === 'siswa')
            <a href="{{ route('siswa.dashboard') }}" class="flex flex-col items-center justify-center py-1 {{ request()->routeIs('siswa.dashboard') ? 'text-[#1D63B8] font-bold' : 'text-slate-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('pengajuan.create') }}" class="flex flex-col items-center justify-center py-1 {{ request()->routeIs('pengajuan.create') ? 'text-[#1D63B8] font-bold' : 'text-slate-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Ajukan</span>
            </a>
            <a href="{{ route('siswa.dashboard') }}" class="flex flex-col items-center justify-center py-1 text-slate-400">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Riwayat</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="flex items-center justify-center">
                @csrf
                <button type="submit" class="flex flex-col items-center justify-center py-1 text-rose-500">
                    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        @else
            <a href="{{ route('orangtua.dashboard') }}" class="flex flex-col items-center justify-center py-1 {{ request()->routeIs('orangtua.dashboard') ? 'text-[#1D63B8] font-bold' : 'text-slate-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                <span>Beranda</span>
            </a>
            <a href="{{ route('pengajuan.create') }}" class="flex flex-col items-center justify-center py-1 {{ request()->routeIs('pengajuan.create') ? 'text-[#1D63B8] font-bold' : 'text-slate-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Ajukan</span>
            </a>
            <a href="{{ route('tiket.index') }}" class="flex flex-col items-center justify-center py-1 {{ request()->routeIs('tiket.*') ? 'text-[#1D63B8] font-bold' : 'text-slate-400' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                <span>Tiket CRM</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="flex items-center justify-center">
                @csrf
                <button type="submit" class="flex flex-col items-center justify-center py-1 text-rose-500">
                    <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        @endif
    </nav>

    <script>
        function toggleMobileDrawer() {
            document.getElementById('mobileDrawer').classList.toggle('hidden');
        }
    </script>
</body>
</html>

