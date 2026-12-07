@extends('layouts.app')

@section('title', "Tiket {$tiket->id_tiket} - Tiket CRM")
@section('mobile_title', 'Tiket CRM')
@section('header_title', "Ruang Percakapan Tiket {$tiket->id_tiket}")
@section('header_subtitle', $tiket->subjek_tiket)

@section('content')
    <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
        <!-- Header Tiket (Persis Mockup) -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">
                    {{ $tiket->id_tiket }}: {{ $tiket->subjek_tiket }}
                </h2>
                <p class="text-[11px] sm:text-xs text-slate-500 mt-1">
                    {{ $tiket->kategori->nama_kategori }} &bull; {{ $tiket->orangTua->name }}
                </p>
            </div>

            <div class="flex flex-col items-end gap-2 flex-shrink-0">
                @php
                    $tPill = match($tiket->status_tiket) {
                        'Selesai' => 'bg-emerald-600 text-white',
                        'Diproses' => 'bg-[#1D63B8] text-white',
                        default => 'bg-rose-600 text-white',
                    };
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $tPill }}">{{ $tiket->status_tiket }}</span>

                @if(auth()->user()->role === 'admin')
                    <form method="POST" action="{{ route('tiket.status', $tiket->id_tiket) }}" class="flex items-center gap-1">
                        @csrf
                        @method('PATCH')
                        <select name="status_tiket" class="px-2 py-1 text-[11px] rounded-lg border border-slate-300 bg-slate-50">
                            <option value="Buka" {{ $tiket->status_tiket === 'Buka' ? 'selected' : '' }}>Buka</option>
                            <option value="Diproses" {{ $tiket->status_tiket === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                            <option value="Selesai" {{ $tiket->status_tiket === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        <button type="submit" class="px-2.5 py-1 bg-slate-800 text-white text-[11px] font-semibold rounded-lg">Ubah</button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Thread Percakapan Gelembung Chat (Persis Mockup) -->
        <div class="p-4 sm:p-5 bg-[#F8FAFC] space-y-4 min-h-[340px] max-h-[60vh] overflow-y-auto">
            <!-- Pesan Pembuka Wali Murid (Kiri, Abu-abu + Avatar) -->
            <div class="flex items-start gap-2.5">
                <div class="w-8 h-8 rounded-full bg-slate-300 text-slate-700 font-bold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">
                    {{ strtoupper(substr($tiket->orangTua->name, 0, 1)) }}
                </div>
                <div class="max-w-[82%] bg-[#E5E7EB] text-slate-800 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-xs sm:text-sm shadow-2xs">
                    <p class="font-bold text-slate-900">{{ $tiket->orangTua->name }} (Wali):</p>
                    <p class="mt-1 leading-relaxed">{{ $tiket->deskripsi }}</p>
                    <p class="text-[10px] text-slate-500 text-right mt-1">{{ $tiket->created_at->format('H:i') }}</p>
                </div>
            </div>

            <!-- Riwayat Balasan -->
            @foreach($tiket->balasan as $msg)
                @php
                    $isAdminMsg = $msg->pengguna->role === 'admin';
                @endphp
                @if($isAdminMsg)
                    <!-- Gelembung Kanan Biru (Admin TU) -->
                    <div class="flex justify-end">
                        <div class="max-w-[82%] bg-[#1D63B8] text-white rounded-2xl rounded-tr-sm px-3.5 py-2.5 text-xs sm:text-sm shadow-xs">
                            <p class="font-bold text-blue-100">Admin ({{ $msg->pengguna->name }}):</p>
                            <p class="mt-1 leading-relaxed">{{ $msg->isi_balasan }}</p>
                            <p class="text-[10px] text-blue-200 text-right mt-1">{{ $msg->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                @else
                    <!-- Gelembung Kiri Abu-abu (Wali Murid) -->
                    <div class="flex items-start gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-slate-300 text-slate-700 font-bold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">
                            {{ strtoupper(substr($msg->pengguna->name, 0, 1)) }}
                        </div>
                        <div class="max-w-[82%] bg-[#E5E7EB] text-slate-800 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-xs sm:text-sm shadow-2xs">
                            <p class="font-bold text-slate-900">{{ $msg->pengguna->name }} (Wali):</p>
                            <p class="mt-1 leading-relaxed">{{ $msg->isi_balasan }}</p>
                            <p class="text-[10px] text-slate-500 text-right mt-1">{{ $msg->created_at->format('H:i') }}</p>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <!-- Bilah Input Balas Bawah (Persis Mockup) -->
        <form method="POST" action="{{ route('tiket.reply', $tiket->id_tiket) }}" class="p-3 sm:p-4 bg-white border-t border-slate-200 space-y-2.5">
            @csrf

            @if(auth()->user()->role === 'admin')
                <div class="flex items-center justify-between text-xs px-1">
                    <a href="{{ route('tiket.index') }}" class="text-slate-500 hover:underline font-semibold">&larr; Daftar Tiket</a>
                    <select name="status_tiket" class="px-2.5 py-1 rounded-lg border border-slate-300 text-xs bg-slate-50">
                        <option value="Diproses" selected>Kirim &amp; Set Diproses</option>
                        <option value="Selesai">Kirim &amp; Tutup Tiket (Selesai)</option>
                    </select>
                </div>
            @endif

            <div class="flex items-center gap-2">
                <div class="flex-1 flex items-center bg-slate-50 border border-slate-300 rounded-full px-4 py-2 focus-within:ring-2 focus-within:ring-[#1D63B8] focus-within:bg-white">
                    <input type="text" name="isi_balasan" required
                           placeholder="Ketik pesan..."
                           class="w-full bg-transparent text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none">
                </div>

                <button type="submit" aria-label="Kirim Pesan"
                        class="w-10 h-10 rounded-full bg-[#1D63B8] hover:bg-blue-700 text-white flex items-center justify-center flex-shrink-0 shadow-sm transition">
                    <svg class="w-4 h-4 translate-x-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/></svg>
                </button>
            </div>
        </form>
    </div>
@endsection
