@extends('layouts.app')

@section('title', 'Layanan Pengajuan Dokumen')
@section('mobile_title', 'Layanan Dokumen')
@section('header_title', 'Layanan Pengajuan Dokumen Mandiri')
@section('header_subtitle', 'Pantau status permohonan surat akademik Anda secara real-time dan unduh dokumen jadi')

@section('content')
    <!-- 4 Kartu Statistik Berwarna (Seragam dengan Mockup) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
        <div class="bg-[#1D63B8] text-white rounded-2xl p-4 shadow-sm">
            <p class="text-[11px] sm:text-xs font-medium text-blue-100">Total Pengajuan</p>
            <p class="text-2xl sm:text-3xl font-extrabold mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-[#FEF6DC] border border-amber-200/70 rounded-2xl p-4 shadow-2xs">
            <p class="text-[11px] sm:text-xs font-semibold text-slate-700">Menunggu</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['menunggu'] }}</p>
        </div>
        <div class="bg-[#E0F2FE] border border-sky-200/70 rounded-2xl p-4 shadow-2xs">
            <p class="text-[11px] sm:text-xs font-semibold text-slate-700">Diproses TU</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['diproses'] }}</p>
        </div>
        <div class="bg-[#E3F7ED] border border-emerald-200/70 rounded-2xl p-4 shadow-2xs">
            <p class="text-[11px] sm:text-xs font-semibold text-slate-700">Selesai / Terbit</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['selesai'] }}</p>
        </div>
    </div>

    <div class="flex items-center justify-between gap-2">
        <h2 class="text-sm font-extrabold text-slate-900">Riwayat Permohonan Dokumen</h2>
        <a href="{{ route('pengajuan.create') }}"
           class="px-4 py-2 bg-[#1D63B8] hover:bg-blue-700 text-white text-xs font-bold rounded-full shadow-sm transition">
            + Ajukan Dokumen Baru
        </a>
    </div>

    <!-- Tampilan Kartu Khusus Mobile (< md) -->
    <div class="md:hidden space-y-2.5">
        @forelse($pengajuanList as $item)
            @php
                [$borderClass, $pillClass] = match($item->status_pengajuan) {
                    'Selesai' => ['border-l-emerald-500', 'bg-emerald-500 text-white'],
                    'Diproses' => ['border-l-[#1D63B8]', 'bg-[#1D63B8] text-white'],
                    'Ditolak' => ['border-l-rose-500', 'bg-rose-500 text-white'],
                    default => ['border-l-amber-400', 'bg-amber-400 text-slate-900'],
                };
            @endphp
            <div class="bg-white rounded-xl border border-slate-200/80 border-l-4 {{ $borderClass }} p-4 shadow-2xs space-y-2.5">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-[#1D63B8]">#{{ $item->id_pengajuan }}</p>
                        <p class="text-xs font-bold text-slate-900 mt-0.5">{{ $item->jenisDokumen->nama_dokumen }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $item->keperluan }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold flex-shrink-0 {{ $pillClass }}">
                        {{ $item->status_pengajuan }}
                    </span>
                </div>

                @if($item->catatan_admin)
                    <p class="text-[11px] text-rose-600 bg-rose-50 px-2.5 py-1.5 rounded-lg font-medium">
                        Catatan TU: {{ $item->catatan_admin }}
                    </p>
                @endif

                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-[11px]">
                    <span class="text-slate-400">{{ $item->created_at->format('d M Y, H:i') }}</span>
                    @if($item->status_pengajuan === 'Selesai' && $item->file_hasil)
                        <a href="{{ route('pengajuan.download.hasil', $item->id_pengajuan) }}"
                           class="px-3 py-1 rounded-full bg-emerald-600 text-white font-bold">
                            Unduh Surat (PDF)
                        </a>
                    @else
                        <span class="text-slate-400">Menunggu terbit</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-xs text-slate-400">
                Belum ada pengajuan dokumen. Tekan tombol "+ Ajukan Dokumen Baru" untuk memulai.
            </div>
        @endforelse
    </div>

    <!-- Tampilan Tabel Khusus Desktop (>= md) -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Jenis Dokumen</th>
                    <th class="px-4 py-3">Keperluan</th>
                    <th class="px-4 py-3">Tanggal Pengajuan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Dokumen Hasil</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pengajuanList as $item)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-4 py-3.5 font-bold text-[#1D63B8]">{{ $item->id_pengajuan }}</td>
                        <td class="px-4 py-3.5 font-semibold text-slate-800">{{ $item->jenisDokumen->nama_dokumen }}</td>
                        <td class="px-4 py-3.5 text-slate-600">
                            {{ $item->keperluan }}
                            @if($item->catatan_admin)
                                <p class="text-[11px] text-rose-600 mt-1 font-medium">Catatan TU: {{ $item->catatan_admin }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-slate-500">{{ $item->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3.5">
                            @php
                                $badge = match($item->status_pengajuan) {
                                    'Selesai' => 'bg-emerald-500 text-white',
                                    'Diproses' => 'bg-[#1D63B8] text-white',
                                    'Ditolak' => 'bg-rose-500 text-white',
                                    default => 'bg-amber-400 text-slate-900',
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full font-bold {{ $badge }}">{{ $item->status_pengajuan }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if($item->status_pengajuan === 'Selesai' && $item->file_hasil)
                                <a href="{{ route('pengajuan.download.hasil', $item->id_pengajuan) }}"
                                   class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold">
                                    Unduh Surat (PDF)
                                </a>
                            @else
                                <span class="text-slate-400">Belum tersedia</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada pengajuan dokumen. Klik tombol "+ Ajukan Dokumen Baru" untuk memulai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $pengajuanList->links() }}</div>
@endsection
