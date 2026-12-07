<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Administrasi & CRM Tata Usaha')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col md:flex-row">
    @php
        $user = auth()->user();
        $roleLabel = match($user->role) {
            'admin' => 'Admin Tata Usaha',
            'orangtua' => 'Orang Tua / Wali Murid',
            default => 'Siswa',
        };
    @endphp

    <aside class="w-full md:w-64 bg-slate-900 text-white flex-shrink-0 flex flex-col justify-between">
        <div>
            <div class="p-5 border-b border-slate-800 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center font-bold text-lg shadow">TU</div>
                <div>
                    <p class="font-bold text-sm leading-tight">SI-TU & CRM</p>
                    <p class="text-xs text-slate-400">Layanan Tata Usaha</p>
                </div>
            </div>

            <nav class="p-4 space-y-1.5 text-sm">
                @if($user->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Dashboard Admin TU</span>
                    </a>
                    <a href="{{ route('admin.pengajuan.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.pengajuan.*') ? 'bg-blue-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Kelola Pengajuan Surat</span>
                    </a>
                    <a href="{{ route('tiket.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('tiket.*') ? 'bg-blue-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Layanan Ticketing CRM</span>
                    </a>
                    <a href="{{ route('admin.master.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('admin.master.*') ? 'bg-blue-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Master Data Layanan</span>
                    </a>
                @elseif($user->role === 'siswa')
                    <a href="{{ route('siswa.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('siswa.dashboard') ? 'bg-blue-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Riwayat Pengajuan Saya</span>
                    </a>
                    <a href="{{ route('pengajuan.create') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('pengajuan.create') ? 'bg-blue-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Ajukan Dokumen Baru</span>
                    </a>
                @else
                    <a href="{{ route('orangtua.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('orangtua.dashboard') ? 'bg-blue-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Layanan Dokumen Anak</span>
                    </a>
                    <a href="{{ route('pengajuan.create') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('pengajuan.create') ? 'bg-blue-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Ajukan Dokumen Baru</span>
                    </a>
                    <a href="{{ route('tiket.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('tiket.*') ? 'bg-blue-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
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
                <button type="submit" class="w-full py-2 px-3 rounded-lg bg-rose-600/90 hover:bg-rose-600 text-white text-xs font-semibold transition">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-6 py-4 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h1 class="text-lg font-bold text-slate-800">@yield('header_title', 'Dashboard')</h1>
                <p class="text-xs text-slate-500">@yield('header_subtitle', 'Sistem Informasi Administrasi Tata Usaha Berbasis CRM')</p>
            </div>
            <div class="text-xs text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </header>

        <main class="flex-1 p-6 max-w-7xl w-full mx-auto space-y-6">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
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
</body>
</html>