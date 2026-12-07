@extends('layouts.app')

@section('title', 'Dashboard Admin TU')
@section('mobile_title', 'Dashboard Admin TU')
@section('header_title', 'Dashboard Admin TU')
@section('header_subtitle', 'Ringkasan Statistik Pelayanan Administrasi & Ticketing CRM Real-Time')

@section('content')
    <!-- Search Bar (Persis Mockup) -->
    <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="relative">
        <span class="absolute inset-y-0 left-3.5 flex items-center text-slate-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/></svg>
        </span>
        <input type="text" name="search" placeholder="Search..."
               class="w-full pl-10 pr-4 py-2.5 bg-white md:bg-white border border-slate-200/90 rounded-xl text-xs sm:text-sm text-slate-700 placeholder:text-slate-400 shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#1D63B8]">
    </form>

    <!-- 4 Kartu Statistik Berwarna (2x2 di HP, 4 Kolom di Desktop) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <!-- Kartu 1: Biru Solid -->
        <div class="bg-[#1D63B8] text-white rounded-2xl p-4 shadow-sm flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] sm:text-xs font-medium text-blue-100">Total Permohonan</p>
                    <p class="text-2xl sm:text-3xl font-extrabold mt-1">{{ $stats['total_pengajuan'] }}</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/></svg>
                </div>
            </div>
            <svg class="w-full h-4 mt-2 text-blue-300/60" viewBox="0 0 100 20" fill="none"><path d="M2 15 Q 25 5, 45 12 T 98 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
        </div>

        <!-- Kartu 2: Hijau Lembut -->
        <div class="bg-[#E3F7ED] border border-emerald-200/70 rounded-2xl p-4 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] sm:text-xs font-semibold text-slate-700">Dokumen Diproses</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['dokumen_diproses'] }}</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-emerald-500/15 text-emerald-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/><path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/></svg>
                </div>
            </div>
            <svg class="w-full h-4 mt-2 text-emerald-500" viewBox="0 0 100 20" fill="none"><path d="M2 16 L25 11 L48 14 L72 6 L98 9" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>

        <!-- Kartu 3: Merah Muda Lembut -->
        <div class="bg-[#FDE8E8] border border-rose-200/70 rounded-2xl p-4 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] sm:text-xs font-semibold text-slate-700">Tiket CRM Terbuka</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['tiket_terbuka'] }}</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-rose-500 text-white flex items-center justify-center flex-shrink-0 font-bold text-xs">
                    !
                </div>
            </div>
            <div class="w-full h-1.5 bg-rose-200 rounded-full mt-3 overflow-hidden">
                <div class="h-full bg-rose-500 rounded-full" style="width: 65%"></div>
            </div>
        </div>

        <!-- Kartu 4: Kuning Lembut -->
        <div class="bg-[#FEF6DC] border border-amber-200/70 rounded-2xl p-4 shadow-2xs flex flex-col justify-between">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] sm:text-xs font-semibold text-slate-700">Dokumen Selesai</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['dokumen_selesai'] }}</p>
                </div>
                <div class="w-8 h-8 rounded-lg bg-amber-500/15 text-amber-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                </div>
            </div>
            <svg class="w-full h-4 mt-2 text-emerald-500" viewBox="0 0 100 20" fill="none"><path d="M2 14 Q 28 18, 52 9 T 98 5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
        </div>
    </div>

    <!-- Dua Kolom Antrean Terbaru (Persis Kartu Beraksen Samping pada Mockup) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Antrean Terbaru Pengajuan -->
        <div class="space-y-2.5">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">Antrean Terbaru</h2>
                <a href="{{ route('admin.pengajuan.index') }}" class="text-xs font-semibold text-[#1D63B8] hover:underline">Lihat Semua</a>
            </div>

            <div class="space-y-2.5">
                @foreach($antreanPengajuan as $item)
                    @php
                        [$borderClass, $pillClass] = match($item->status_pengajuan) {
                            'Selesai' => ['border-l-emerald-500', 'bg-emerald-500 text-white'],
                            'Diproses' => ['border-l-[#1D63B8]', 'bg-[#1D63B8] text-white'],
                            'Ditolak' => ['border-l-rose-500', 'bg-rose-500 text-white'],
                            default => ['border-l-amber-400', 'bg-amber-400 text-slate-900'],
                        };
                    @endphp
                    <a href="{{ route('admin.pengajuan.index', ['search' => $item->id_pengajuan]) }}"
                       class="block bg-white rounded-xl border border-slate-200/80 border-l-4 {{ $borderClass }} p-3.5 shadow-2xs hover:shadow-sm transition">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-slate-900">#{{ $item->id_pengajuan }}</p>
                                <p class="text-xs font-semibold text-slate-700 truncate mt-0.5">{{ $item->pemohon->name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ $item->jenisDokumen->nama_dokumen }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold flex-shrink-0 {{ $pillClass }}">
                                {{ $item->status_pengajuan }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Tiket CRM Terbaru -->
        <div class="space-y-2.5">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-slate-900">Tiket CRM Notification</h2>
                <a href="{{ route('tiket.index') }}" class="text-xs font-semibold text-[#1D63B8] hover:underline">Lihat Semua</a>
            </div>

            <div class="space-y-2.5">
                @foreach($antreanTiket as $tiket)
                    @php
                        [$tBorder, $tPill] = match($tiket->status_tiket) {
                            'Selesai' => ['border-l-emerald-500', 'bg-emerald-500 text-white'],
                            'Diproses' => ['border-l-[#1D63B8]', 'bg-[#1D63B8] text-white'],
                            default => ['border-l-rose-500', 'bg-rose-500 text-white'],
                        };
                    @endphp
                    <a href="{{ route('tiket.show', $tiket->id_tiket) }}"
                       class="block bg-white rounded-xl border border-slate-200/80 border-l-4 {{ $tBorder }} p-3.5 shadow-2xs hover:shadow-sm transition">
                        <div class="flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-slate-900">#{{ $tiket->id_tiket }} &bull; {{ $tiket->orangTua->name }}</p>
                                <p class="text-xs font-medium text-slate-700 truncate mt-0.5">{{ $tiket->subjek_tiket }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ $tiket->kategori->nama_kategori }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold flex-shrink-0 {{ $tPill }}">
                                {{ $tiket->status_tiket }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
