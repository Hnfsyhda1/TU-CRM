@extends('layouts.app')

@section('title', 'Pengajuan Dokumen')
@section('mobile_title', 'Pengajuan Dokumen')
@section('header_title', 'Pengajuan Dokumen')
@section('header_subtitle', 'Lengkapi formulir permohonan surat dan unggah berkas persyaratan (PDF/JPG/PNG maks. 2 MB)')

@section('content')
    <div class="max-w-lg mx-auto bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 sm:p-6">
        <form method="POST" action="{{ route('pengajuan.store') }}" enctype="multipart/form-data" class="space-y-4 text-sm">
            @csrf

            <!-- Pilih Jenis Dokumen -->
            <div>
                <label for="id_jenis_dokumen" class="block text-xs font-bold text-slate-800 mb-1.5">Pilih Jenis Dokumen</label>
                <select id="id_jenis_dokumen" name="id_jenis_dokumen" onchange="updateSyaratBox()"
                        class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 bg-white text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#1D63B8]">
                    <option value="">Pilih Jenis Dokumen</option>
                    @foreach($jenisDokumen as $dok)
                        <option value="{{ $dok->id_jenis_dokumen }}"
                                data-syarat="{{ $dok->syarat }}"
                                {{ old('id_jenis_dokumen') == $dok->id_jenis_dokumen ? 'selected' : '' }}>
                            {{ $dok->nama_dokumen }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Info Persyaratan Dinamis -->
            <div id="syaratBox" class="hidden bg-blue-50 border border-blue-200 rounded-xl p-3.5 text-xs text-blue-900">
                <p class="font-bold mb-0.5">Persyaratan Wajib:</p>
                <p id="syaratText"></p>
            </div>

            <!-- Nama Siswa / Pemohon (Sesuai Mockup) -->
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Nama Siswa / Pemohon</label>
                <input type="text" value="{{ auth()->user()->name }}" readonly
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 bg-slate-50 text-slate-700">
            </div>

            <!-- Nomor Induk / Identitas (Sesuai Mockup) -->
            <div>
                <label class="block text-xs font-bold text-slate-800 mb-1.5">Nomor Induk (NIS / NIK)</label>
                <input type="text" value="{{ auth()->user()->nomor_induk ?? '-' }}" readonly
                       class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 bg-slate-50 text-slate-700">
            </div>

            <!-- Alasan Pengajuan -->
            <div>
                <label for="keperluan" class="block text-xs font-bold text-slate-800 mb-1.5">Alasan Pengajuan</label>
                <textarea id="keperluan" name="keperluan" rows="3"
                          placeholder="Alasan Pengajuan"
                          class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1D63B8]">{{ old('keperluan') }}</textarea>
            </div>

            <!-- Area Dropzone Upload Berkas dengan Ikon Awan (Persis Mockup) -->
            <div>
                <label for="file_syarat" id="dropZone"
                       class="block rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50/80 hover:bg-blue-50/40 hover:border-[#1D63B8] transition p-6 text-center cursor-pointer">
                    <div class="w-11 h-11 rounded-full bg-slate-200/80 text-slate-600 mx-auto mb-2.5 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    </div>
                    <p class="text-xs sm:text-sm font-bold text-slate-800">Unggah Berkas Persyaratan</p>
                    <p class="text-[11px] text-slate-500 mt-0.5">(PDF, JPG, PNG &bull; Maks. 2MB)</p>
                    <p id="fileNameDisplay" class="text-xs font-semibold text-[#1D63B8] mt-2 hidden"></p>
                </label>
                <input id="file_syarat" type="file" name="file_syarat" accept=".pdf,.jpg,.jpeg,.png" onchange="showSelectedFile(this)" class="hidden">
            </div>

            <!-- Dua Tombol Penuh Bertumpuk (Persis Mockup) -->
            <div class="space-y-2.5 pt-2">
                <button type="submit"
                        class="w-full py-3 bg-[#1D63B8] hover:bg-blue-700 text-white text-sm font-bold rounded-full shadow-sm transition">
                    Kirim Pengajuan
                </button>
                <a href="{{ auth()->user()->role === 'orangtua' ? route('orangtua.dashboard') : route('siswa.dashboard') }}"
                   class="block w-full py-2.5 bg-slate-500 hover:bg-slate-600 text-white text-sm font-bold rounded-full text-center transition">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        function updateSyaratBox() {
            const select = document.getElementById('id_jenis_dokumen');
            const selected = select.options[select.selectedIndex];
            const box = document.getElementById('syaratBox');
            const text = document.getElementById('syaratText');
            if (selected && selected.dataset.syarat) {
                text.textContent = selected.dataset.syarat;
                box.classList.remove('hidden');
            } else {
                box.classList.add('hidden');
            }
        }
        function showSelectedFile(input) {
            const display = document.getElementById('fileNameDisplay');
            if (input.files && input.files[0]) {
                display.textContent = 'File terpilih: ' + input.files[0].name;
                display.classList.remove('hidden');
            }
        }
        document.addEventListener('DOMContentLoaded', updateSyaratBox);
    </script>
@endsection
