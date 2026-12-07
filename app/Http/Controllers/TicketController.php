<?php

namespace App\Http\Controllers;

use App\Models\BalasanTiket;
use App\Models\KategoriLayanan;
use App\Models\TiketCrm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = TiketCrm::with(['orangTua', 'kategori'])
            ->withCount('balasan')
            ->orderByDesc('created_at');

        if ($user->role === 'orangtua') {
            $query->where('id_orangtua', $user->id);
        }

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status_tiket', $request->status);
        }

        $tiketList = $query->paginate(10)->withQueryString();
        $kategoriList = KategoriLayanan::orderBy('id_kategori')->get();

        return view('tiket.index', compact('tiketList', 'kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'id_kategori' => ['required', 'exists:tb_kategori_layanan,id_kategori'],
            'subjek_tiket' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'min:10'],
        ], [
            'id_kategori.required' => 'Kategori layanan wajib dipilih.',
            'subjek_tiket.required' => 'Subjek keluhan/pertanyaan wajib diisi.',
            'deskripsi.required' => 'Uraian keluhan wajib diisi.',
            'deskripsi.min' => 'Uraian keluhan minimal 10 karakter.',
        ]);

        $kodeTiket = TiketCrm::generateKode();

        TiketCrm::create([
            'id_tiket' => $kodeTiket,
            'id_orangtua' => Auth::id(),
            'id_kategori' => $request->input('id_kategori'),
            'subjek_tiket' => $request->input('subjek_tiket'),
            'deskripsi' => $request->input('deskripsi'),
            'status_tiket' => 'Buka',
        ]);

        return redirect()
            ->route('tiket.show', $kodeTiket)
            ->with('success', "Tiket pengaduan CRM ({$kodeTiket}) berhasil dibuat dengan status Buka.");
    }

    public function show(string $id): View
    {
        $tiket = TiketCrm::with(['orangTua', 'kategori', 'balasan.pengguna'])->findOrFail($id);
        $user = Auth::user();

        if ($user->role === 'orangtua' && $tiket->id_orangtua !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke percakapan tiket ini.');
        }

        return view('tiket.show', compact('tiket'));
    }

    public function reply(Request $request, string $id): RedirectResponse
    {
        $tiket = TiketCrm::findOrFail($id);
        $user = Auth::user();

        if ($user->role === 'orangtua' && $tiket->id_orangtua !== $user->id) {
            abort(403, 'Anda tidak berhak membalas tiket ini.');
        }

        $request->validate([
            'isi_balasan' => ['required', 'string', 'min:2'],
            'status_tiket' => ['nullable', 'in:Buka,Diproses,Selesai'],
        ], [
            'isi_balasan.required' => 'Pesan balasan tidak boleh kosong.',
        ]);

        BalasanTiket::create([
            'id_tiket' => $tiket->id_tiket,
            'id_pengguna' => $user->id,
            'isi_balasan' => $request->input('isi_balasan'),
        ]);

        if ($user->role === 'admin' && $request->filled('status_tiket')) {
            $tiket->status_tiket = $request->input('status_tiket');
            $tiket->save();
        } elseif ($user->role === 'admin' && $tiket->status_tiket === 'Buka') {
            $tiket->status_tiket = 'Diproses';
            $tiket->save();
        }

        return back()->with('success', 'Pesan tanggapan berhasil dikirim.');
    }

    public function updateStatus(Request $request, string $id): RedirectResponse
    {
        $tiket = TiketCrm::findOrFail($id);

        $request->validate([
            'status_tiket' => ['required', 'in:Buka,Diproses,Selesai'],
        ]);

        $tiket->status_tiket = $request->input('status_tiket');
        $tiket->save();

        return back()->with('success', "Status tiket {$tiket->id_tiket} diperbarui menjadi {$tiket->status_tiket}.");
    }
}