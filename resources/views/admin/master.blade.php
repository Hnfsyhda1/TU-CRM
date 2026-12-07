@extends('layouts.app')

@section('title', 'Master Data Layanan - Admin TU')
@section('mobile_title', 'Master Data')
@section('header_title', 'Pengelolaan Master Data Layanan')
@section('header_subtitle', 'Kelola daftar Master Jenis Dokumen Administrasi dan Master Kategori Layanan CRM')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Master Jenis Dokumen -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900">Master Jenis Dokumen</h2>

            <form method="POST" action="{{ route('admin.master.dokumen.store') }}" class="space-y-3 bg-slate-50 p-4 rounded-xl border border-slate-200/80 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Nama Dokumen / Surat</label>
                    <input type="text" name="nama_dokumen" required placeholder="Contoh: Surat Keterangan Lulus"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white">
                </div>
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Persyaratan Wajib</label>
                    <textarea name="syarat" rows="2" required placeholder="Tuliskan berkas syarat yang harus diunggah pemohon..."
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white"></textarea>
                </div>
                <button type="submit" class="px-5 py-2 bg-[#1D63B8] hover:bg-blue-700 text-white font-bold rounded-full">Tambah Jenis Dokumen</button>
            </form>

            <div class="divide-y divide-slate-100 text-xs">
                @foreach($jenisDokumen as $dok)
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div>
                            <p class="font-bold text-slate-900">{{ $dok->nama_dokumen }}</p>
                            <p class="text-slate-500 mt-0.5">{{ $dok->syarat }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.master.dokumen.destroy', $dok->id_jenis_dokumen) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline font-bold">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Master Kategori Layanan CRM -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-5 space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900">Master Kategori Layanan CRM</h2>

            <form method="POST" action="{{ route('admin.master.kategori.store') }}" class="space-y-3 bg-slate-50 p-4 rounded-xl border border-slate-200/80 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Nama Kategori Layanan CRM</label>
                    <input type="text" name="nama_kategori" required placeholder="Contoh: Layanan Konsultasi Akademik"
                           class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white">
                </div>
                <div>
                    <label class="block font-bold text-slate-800 mb-1">Deskripsi Ruang Lingkup</label>
                    <textarea name="deskripsi" rows="2" placeholder="Penjelasan singkat kategori layanan..."
                              class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white"></textarea>
                </div>
                <button type="submit" class="px-5 py-2 bg-[#1D63B8] hover:bg-blue-700 text-white font-bold rounded-full">Tambah Kategori CRM</button>
            </form>

            <div class="divide-y divide-slate-100 text-xs">
                @foreach($kategoriLayanan as $kat)
                    <div class="py-3 flex items-start justify-between gap-3">
                        <div>
                            <p class="font-bold text-slate-900">{{ $kat->nama_kategori }}</p>
                            <p class="text-slate-500 mt-0.5">{{ $kat->deskripsi }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.master.kategori.destroy', $kat->id_kategori) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline font-bold">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
