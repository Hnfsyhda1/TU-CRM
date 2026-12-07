<?php

namespace App\Http\Controllers;

use App\Models\JenisDokumen;
use App\Models\PengajuanDokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengajuanController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $pengajuanList = PengajuanDokumen::with('jenisDokumen')
            ->where('id_siswa', $user->id)
            ->orderByDesc('created_at')
            ->paginate(10);

        $stats = [
            'total' => PengajuanDokumen::where('id_siswa', $user->id)->count(),
            'menunggu' => PengajuanDokumen::where('id_siswa', $user->id)->where('status_pengajuan', 'Menunggu')->count(),
            'diproses' => PengajuanDokumen::where('id_siswa', $user->id)->where('status_pengajuan', 'Diproses')->count(),
            'selesai' => PengajuanDokumen::where('id_siswa', $user->id)->where('status_pengajuan', 'Selesai')->count(),
        ];

        return view('pengajuan.index', compact('pengajuanList', 'stats'));
    }

    public function create(): View
    {
        $jenisDokumen = JenisDokumen::orderBy('id_jenis_dokumen')->get();
        return view('pengajuan.create', compact('jenisDokumen'));
    }

    public function store(Request $request): RedirectResponse
    {
        $requiredValidator = Validator::make($request->all(), [
            'id_jenis_dokumen' => ['required', 'exists:tb_jenis_dokumen,id_jenis_dokumen'],
            'keperluan' => ['required', 'string', 'min:5'],
            'file_syarat' => ['required'],
        ], [
            'id_jenis_dokumen.required' => 'Jenis dokumen wajib dipilih.',
            'keperluan.required' => 'Keterangan keperluan pengajuan wajib diisi.',
            'keperluan.min' => 'Keterangan keperluan minimal 5 karakter.',
            'file_syarat.required' => 'Berkas persyaratan wajib diunggah.',
        ]);

        if ($requiredValidator->fails()) {
            return back()->withErrors($requiredValidator)->withInput();
        }

        $fileValidator = Validator::make($request->all(), [
            'file_syarat' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
            'file_syarat.file' => 'Berkas persyaratan tidak valid.',
            'file_syarat.mimes' => 'Format berkas persyaratan wajib berupa PDF, JPG, atau PNG.',
            'file_syarat.max' => 'Ukuran berkas persyaratan maksimal 2 MB.',
        ]);

        if ($fileValidator->fails()) {
            return back()->withErrors($fileValidator)->withInput();
        }

        $storedPath = null;
        try {
            DB::beginTransaction();

            $storedPath = $request->file('file_syarat')->store('syarat', 'public');
            $kodePengajuan = PengajuanDokumen::generateKode();

            PengajuanDokumen::create([
                'id_pengajuan' => $kodePengajuan,
                'id_siswa' => Auth::id(),
                'id_jenis_dokumen' => $request->input('id_jenis_dokumen'),
                'keperluan' => $request->input('keperluan'),
                'file_syarat' => $storedPath,
                'status_pengajuan' => 'Menunggu',
            ]);

            DB::commit();

            $redirectRoute = Auth::user()->role === 'orangtua' ? 'orangtua.dashboard' : 'siswa.dashboard';
            return redirect()
                ->route($redirectRoute)
                ->with('success', "Pengajuan dokumen {$kodePengajuan} berhasil dikirim dan menunggu verifikasi Tata Usaha.");
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($storedPath) {
                Storage::disk('public')->delete($storedPath);
            }

            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem saat menyimpan pengajuan ke basis data. Silakan coba kembali.');
        }
    }

    public function downloadSyarat(string $id): StreamedResponse
    {
        $pengajuan = PengajuanDokumen::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $pengajuan->id_siswa !== $user->id) {
            abort(403, 'Anda tidak berhak mengunduh berkas ini.');
        }

        abort_unless(Storage::disk('public')->exists($pengajuan->file_syarat), 404, 'Berkas persyaratan tidak ditemukan.');

        return Storage::disk('public')->download($pengajuan->file_syarat, "Syarat_{$pengajuan->id_pengajuan}." . pathinfo($pengajuan->file_syarat, PATHINFO_EXTENSION));
    }

    public function downloadHasil(string $id): StreamedResponse
    {
        $pengajuan = PengajuanDokumen::findOrFail($id);
        $user = Auth::user();

        if ($user->role !== 'admin' && $pengajuan->id_siswa !== $user->id) {
            abort(403, 'Anda tidak berhak mengunduh dokumen hasil ini.');
        }

        abort_unless($pengajuan->file_hasil && Storage::disk('public')->exists($pengajuan->file_hasil), 404, 'Dokumen surat hasil belum tersedia.');

        return Storage::disk('public')->download($pengajuan->file_hasil, "Surat_Hasil_{$pengajuan->id_pengajuan}.pdf");
    }
}