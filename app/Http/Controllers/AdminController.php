<?php

namespace App\Http\Controllers;

use App\Models\JenisDokumen;
use App\Models\KategoriLayanan;
use App\Models\PengajuanDokumen;
use App\Models\TiketCrm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'total_pengajuan' => PengajuanDokumen::count(),
            'dokumen_diproses' => PengajuanDokumen::whereIn('status_pengajuan', ['Menunggu', 'Diproses'])->count(),
            'dokumen_selesai' => PengajuanDokumen::where('status_pengajuan', 'Selesai')->count(),
            'tiket_terbuka' => TiketCrm::whereIn('status_tiket', ['Buka', 'Diproses'])->count(),
        ];

        $antreanPengajuan = PengajuanDokumen::with(['pemohon', 'jenisDokumen'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $antreanTiket = TiketCrm::with(['orangTua', 'kategori'])
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'antreanPengajuan', 'antreanTiket'));
    }

    public function pengajuanIndex(Request $request): View
    {
        $query = PengajuanDokumen::with(['pemohon', 'jenisDokumen'])->orderByDesc('created_at');

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status_pengajuan', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id_pengajuan', 'ilike', "%{$search}%")
                  ->orWhereHas('pemohon', fn ($u) => $u->where('name', 'ilike', "%{$search}%"));
            });
        }

        $pengajuanList = $query->paginate(10)->withQueryString();

        return view('admin.pengajuan', compact('pengajuanList'));
    }

    public function pengajuanVerifikasi(Request $request, string $id): RedirectResponse
    {
        $pengajuan = PengajuanDokumen::findOrFail($id);

        $request->validate([
            'status_pengajuan' => ['required', 'in:Menunggu,Diproses,Selesai,Ditolak'],
            'file_hasil' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [
            'file_hasil.mimes' => 'Dokumen surat hasil wajib berformat PDF.',
            'file_hasil.max' => 'Ukuran file surat hasil maksimal 5 MB.',
        ]);

        if ($request->status_pengajuan === 'Selesai' && ! $request->hasFile('file_hasil') && ! $pengajuan->file_hasil) {
            return back()->with('error', 'Unggah file surat hasil (PDF) sebelum mengubah status menjadi Selesai.');
        }

        if ($request->hasFile('file_hasil')) {
            if ($pengajuan->file_hasil && $pengajuan->file_hasil !== 'hasil/contoh_surat_resmi_tu.pdf') {
                Storage::disk('public')->delete($pengajuan->file_hasil);
            }
            $pengajuan->file_hasil = $request->file('file_hasil')->store('hasil', 'public');
        }

        $pengajuan->status_pengajuan = $request->status_pengajuan;
        $pengajuan->catatan_admin = $request->catatan_admin;
        $pengajuan->save();

        return back()->with('success', "Status pengajuan {$pengajuan->id_pengajuan} berhasil diperbarui menjadi {$pengajuan->status_pengajuan}.");
    }

    public function masterIndex(): View
    {
        $jenisDokumen = JenisDokumen::orderBy('id_jenis_dokumen')->get();
        $kategoriLayanan = KategoriLayanan::orderBy('id_kategori')->get();

        return view('admin.master', compact('jenisDokumen', 'kategoriLayanan'));
    }

    public function storeJenisDokumen(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_dokumen' => ['required', 'string', 'max:100'],
            'syarat' => ['required', 'string'],
        ]);

        JenisDokumen::create($data);
        return back()->with('success', 'Master Jenis Dokumen berhasil ditambahkan.');
    }

    public function destroyJenisDokumen(int $id): RedirectResponse
    {
        $dok = JenisDokumen::findOrFail($id);
        if ($dok->pengajuanDokumen()->exists()) {
            return back()->with('error', 'Jenis dokumen tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }
        $dok->delete();
        return back()->with('success', 'Master Jenis Dokumen berhasil dihapus.');
    }

    public function storeKategoriLayanan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        KategoriLayanan::create($data);
        return back()->with('success', 'Master Kategori Layanan CRM berhasil ditambahkan.');
    }

    public function destroyKategoriLayanan(int $id): RedirectResponse
    {
        $kat = KategoriLayanan::findOrFail($id);
        if ($kat->tiketCrm()->exists()) {
            return back()->with('error', 'Kategori layanan tidak dapat dihapus karena masih digunakan pada tiket CRM.');
        }
        $kat->delete();
        return back()->with('success', 'Master Kategori Layanan CRM berhasil dihapus.');
    }
}