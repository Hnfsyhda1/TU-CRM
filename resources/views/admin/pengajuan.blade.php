@extends('layouts.app')

@section('title', 'Kelola Pengajuan Dokumen - Admin TU')
@section('mobile_title', 'Kelola Pengajuan')
@section('header_title', 'Pengelolaan Pengajuan Dokumen')
@section('header_subtitle', 'Verifikasi berkas persyaratan, unggah dokumen jadi (PDF), atau berikan catatan penolakan')

@section('content')
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-2xs flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-1.5 text-xs">
            @foreach(['Semua', 'Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $st)
                <a href="{{ route('admin.pengajuan.index', ['status' => $st, 'search' => request('search')]) }}"
                   class="px-3.5 py-1.5 rounded-full font-bold transition {{ request('status', 'Semua') === $st ? 'bg-[#1D63B8] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $st }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="flex gap-2 w-full sm:w-auto">
            <input type="hidden" name="status" value="{{ request('status', 'Semua') }}">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode PJU / nama pemohon..."
                   class="flex-1 sm:w-56 px-3.5 py-1.5 text-xs rounded-full border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#1D63B8]">
            <button type="submit" class="px-4 py-1.5 bg-slate-800 text-white text-xs font-bold rounded-full">Cari</button>
        </form>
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
                        <p class="text-xs font-bold text-slate-900 mt-0.5">{{ $item->pemohon->name }}</p>
                        <p class="text-[11px] text-slate-500">{{ $item->jenisDokumen->nama_dokumen }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold flex-shrink-0 {{ $pillClass }}">
                        {{ $item->status_pengajuan }}
                    </span>
                </div>

                <p class="text-[11px] text-slate-600 bg-slate-50 p-2.5 rounded-lg">{{ $item->keperluan }}</p>

                <div class="flex items-center justify-between gap-2 pt-1 text-xs">
                    <a href="{{ route('pengajuan.download.syarat', $item->id_pengajuan) }}"
                       class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 font-bold">
                        Unduh Syarat
                    </a>
                    <button type="button"
                            onclick="openVerifikasiModal('{{ $item->id_pengajuan }}', '{{ addslashes($item->pemohon->name) }}', '{{ addslashes($item->jenisDokumen->nama_dokumen) }}', '{{ $item->status_pengajuan }}', '{{ addslashes($item->catatan_admin ?? '') }}')"
                            class="px-4 py-1.5 rounded-full bg-[#1D63B8] text-white font-bold">
                        Verifikasi
                    </button>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-xs text-slate-400">
                Tidak ada data pengajuan dokumen.
            </div>
        @endforelse
    </div>

    <!-- Tampilan Tabel Khusus Desktop (>= md) -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Pemohon</th>
                    <th class="px-4 py-3">Jenis Dokumen</th>
                    <th class="px-4 py-3">Keperluan</th>
                    <th class="px-4 py-3">Berkas Syarat</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pengajuanList as $item)
                    <tr class="hover:bg-slate-50/80">
                        <td class="px-4 py-3.5 font-bold text-[#1D63B8] whitespace-nowrap">{{ $item->id_pengajuan }}</td>
                        <td class="px-4 py-3.5">
                            <p class="font-semibold text-slate-800">{{ $item->pemohon->name }}</p>
                            <p class="text-[11px] text-slate-400">{{ ucfirst($item->pemohon->role) }} &bull; {{ $item->pemohon->nomor_induk }}</p>
                        </td>
                        <td class="px-4 py-3.5 font-medium text-slate-700">{{ $item->jenisDokumen->nama_dokumen }}</td>
                        <td class="px-4 py-3.5 text-slate-600 max-w-xs">{{ $item->keperluan }}</td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
                            <a href="{{ route('pengajuan.download.syarat', $item->id_pengajuan) }}"
                               class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">
                                Unduh Syarat
                            </a>
                        </td>
                        <td class="px-4 py-3.5 whitespace-nowrap">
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
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <button type="button"
                                    onclick="openVerifikasiModal('{{ $item->id_pengajuan }}', '{{ addslashes($item->pemohon->name) }}', '{{ addslashes($item->jenisDokumen->nama_dokumen) }}', '{{ $item->status_pengajuan }}', '{{ addslashes($item->catatan_admin ?? '') }}')"
                                    class="px-3.5 py-1.5 bg-[#1D63B8] hover:bg-blue-700 text-white font-bold rounded-full">
                                Verifikasi
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-400">Tidak ada data pengajuan dokumen.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $pengajuanList->links() }}</div>

    <!-- Modal Verifikasi Pengajuan -->
    <div id="verifikasiModal" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">Verifikasi Pengajuan <span id="modalKode" class="text-[#1D63B8]"></span></h3>
                    <p id="modalSub" class="text-xs text-slate-500"></p>
                </div>
                <button type="button" onclick="closeVerifikasiModal()" class="w-7 h-7 rounded-full bg-slate-100 text-slate-500 hover:text-slate-800 font-bold">X</button>
            </div>

            <form id="verifikasiForm" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">Ubah Status Pengajuan</label>
                    <select id="modalStatus" name="status_pengajuan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white">
                        <option value="Menunggu">Menunggu</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai (Terbitkan Surat)</option>
                        <option value="Ditolak">Ditolak</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">Unggah Berkas Surat Hasil (PDF, Wajib jika Selesai)</label>
                    <input type="file" name="file_hasil" accept=".pdf"
                           class="w-full px-3.5 py-2 rounded-xl border border-dashed border-slate-300 bg-slate-50">
                </div>

                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">Catatan Admin / Alasan Penolakan (Opsional)</label>
                    <textarea id="modalCatatan" name="catatan_admin" rows="3"
                              placeholder="Tulis catatan verifikasi atau alasan penolakan jika berkas tidak lengkap..."
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-300"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeVerifikasiModal()" class="px-4 py-2 rounded-full bg-slate-100 text-slate-700 font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-full bg-[#1D63B8] hover:bg-blue-700 text-white font-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openVerifikasiModal(kode, nama, jenis, status, catatan) {
            document.getElementById('modalKode').textContent = kode;
            document.getElementById('modalSub').textContent = `${nama} — ${jenis}`;
            document.getElementById('modalStatus').value = status;
            document.getElementById('modalCatatan').value = catatan;
            document.getElementById('verifikasiForm').action = `/admin/pengajuan/${kode}/verifikasi`;
            const modal = document.getElementById('verifikasiModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeVerifikasiModal() {
            const modal = document.getElementById('verifikasiModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
