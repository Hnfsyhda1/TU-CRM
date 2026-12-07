@extends('layouts.app')

@section('title', 'Layanan Ticketing CRM')
@section('mobile_title', 'Tiket CRM')
@section('header_title', 'Layanan Komunikasi & Pengaduan (Ticketing CRM)')
@section('header_subtitle', 'Saluran komunikasi terpusat antara Orang Tua / Wali Murid dengan Tata Usaha Sekolah')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        @if(auth()->user()->role === 'orangtua')
            <!-- Tombol Toggle Form Khusus Mobile agar Daftar Tiket Langsung Terlihat -->
            <div class="lg:hidden">
                <button type="button" onclick="document.getElementById('formTiketBox').classList.toggle('hidden')"
                        class="w-full py-3 px-4 bg-[#1D63B8] hover:bg-blue-700 text-white text-xs font-bold rounded-full shadow-sm flex items-center justify-center gap-2 transition">
                    <span>+ Buat Tiket Pengaduan Baru</span>
                </button>
            </div>

            <!-- Form Buat Tiket Pengaduan Baru -->
            <div id="formTiketBox" class="hidden lg:block bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 h-fit">
                <h2 class="text-sm font-extrabold text-slate-900 mb-1">Buat Tiket Pengaduan Baru</h2>
                <p class="text-xs text-slate-500 mb-4">Sampaikan pertanyaan, aspirasi, atau kendala administrasi anak Anda.</p>

                <form method="POST" action="{{ route('tiket.store') }}" class="space-y-3.5 text-xs">
                    @csrf
                    <div>
                        <label class="block font-bold text-slate-800 mb-1.5">Kategori Layanan</label>
                        <select name="id_kategori" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#1D63B8]">
                            <option value="">Pilih Kategori Layanan</option>
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1.5">Subjek Keluhan / Pertanyaan</label>
                        <input type="text" name="subjek_tiket" value="{{ old('subjek_tiket') }}" required
                               placeholder="Contoh: Masalah Akses Rapor Digital"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1D63B8]">
                    </div>

                    <div>
                        <label class="block font-bold text-slate-800 mb-1.5">Uraian Detail Keluhan</label>
                        <textarea name="deskripsi" rows="4" required
                                  placeholder="Jelaskan detail pertanyaan atau kendala yang dialami..."
                                  class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1D63B8]">{{ old('deskripsi') }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 bg-[#1D63B8] hover:bg-blue-700 text-white text-xs sm:text-sm font-bold rounded-full shadow-sm transition">
                        Kirim Tiket Pengaduan
                    </button>
                </form>
            </div>
        @endif

        <!-- Daftar Tiket CRM -->
        <div class="{{ auth()->user()->role === 'orangtua' ? 'lg:col-span-2' : 'lg:col-span-3' }} space-y-3.5">
            <div class="bg-white p-3 rounded-2xl border border-slate-200/80 shadow-2xs flex flex-wrap gap-1.5 text-xs">
                @foreach(['Semua', 'Buka', 'Diproses', 'Selesai'] as $st)
                    <a href="{{ route('tiket.index', ['status' => $st]) }}"
                       class="px-3.5 py-1.5 rounded-full font-bold transition {{ request('status', 'Semua') === $st ? 'bg-[#1D63B8] text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $st }}
                    </a>
                @endforeach
            </div>

            <div class="space-y-2.5">
                @forelse($tiketList as $tiket)
                    @php
                        [$tBorder, $tPill] = match($tiket->status_tiket) {
                            'Selesai' => ['border-l-emerald-500', 'bg-emerald-500 text-white'],
                            'Diproses' => ['border-l-[#1D63B8]', 'bg-[#1D63B8] text-white'],
                            default => ['border-l-rose-500', 'bg-rose-500 text-white'],
                        };
                    @endphp
                    <a href="{{ route('tiket.show', $tiket->id_tiket) }}"
                       class="block bg-white rounded-xl border border-slate-200/80 border-l-4 {{ $tBorder }} p-4 shadow-2xs hover:shadow-sm transition">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="text-xs font-extrabold text-[#1D63B8]">#{{ $tiket->id_tiket }}</span>
                                    <span class="text-[11px] px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-medium">{{ $tiket->kategori->nama_kategori }}</span>
                                </div>
                                <p class="text-xs sm:text-sm font-bold text-slate-900 mt-1.5">{{ $tiket->subjek_tiket }}</p>
                                <p class="text-[11px] text-slate-500 mt-1">
                                    Oleh: <span class="font-semibold text-slate-700">{{ $tiket->orangTua->name }}</span> &bull;
                                    {{ $tiket->created_at->format('d M Y, H:i') }} &bull;
                                    {{ $tiket->balasan_count }} balasan
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-full text-[11px] font-bold flex-shrink-0 {{ $tPill }}">
                                {{ $tiket->status_tiket }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-8 text-center text-xs text-slate-400">
                        Belum ada tiket pengaduan CRM.
                    </div>
                @endforelse
            </div>

            <div>{{ $tiketList->links() }}</div>
        </div>
    </div>
@endsection
