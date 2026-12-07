<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
            'role' => ['nullable', 'in:admin,siswa,orangtua'],
        ], [
            'identity.required' => 'Nomor Induk atau Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identity = trim($request->input('identity'));
        $field = filter_var($identity, FILTER_VALIDATE_EMAIL) ? 'email' : 'nomor_induk';

        $user = User::where($field, $identity)->first();

        if ($user && $request->filled('role') && $user->role !== $request->input('role')) {
            return back()
                ->withInput($request->only('identity', 'role'))
                ->withErrors(['identity' => 'Akun tersebut tidak terdaftar pada peran ' . ucfirst($request->input('role')) . '.']);
        }

        if (Auth::attempt([$field => $identity, 'password' => $request->input('password')], $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user()->role);
        }

        return back()
            ->withInput($request->only('identity', 'role'))
            ->withErrors(['identity' => 'Kredensial login tidak valid. Periksa kembali Nomor Induk/Email dan kata sandi Anda.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectByRole(string $role): RedirectResponse
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'orangtua' => redirect()->route('orangtua.dashboard'),
            default => redirect()->route('siswa.dashboard'),
        };
    }
}