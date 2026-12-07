<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Administrasi & CRM Tata Usaha</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#F2F4F8] min-h-screen flex items-center justify-center sm:p-4">
    <div class="w-full sm:max-w-[410px] min-h-screen sm:min-h-0 bg-white sm:rounded-[28px] sm:shadow-xl sm:border sm:border-slate-200/80 px-6 py-8 flex flex-col justify-between">
        <div>
            <!-- Emblem Logo Sekolah (Sesuai Mockup) -->
            <div class="flex justify-center mb-4">
                <div class="w-24 h-24 rounded-full bg-amber-300/30 p-1.5 flex items-center justify-center shadow-sm">
                    <svg class="w-full h-full" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="46" fill="#FACC15" stroke="#CA8A04" stroke-width="3"/>
                        <circle cx="50" cy="50" r="37" fill="#FFFFFF" stroke="#1D4ED8" stroke-width="2.5"/>
                        <polygon points="50,15 83,50 50,85 17,50" fill="#1E40AF"/>
                        <circle cx="50" cy="50" r="16" fill="#FEF08A" stroke="#16A34A" stroke-width="2.5"/>
                        <path d="M43 43L57 57M57 43L43 57" stroke="#15803D" stroke-width="3.5" stroke-linecap="round"/>
                    </svg>
                </div>
            </div>

            <!-- Judul Sistem -->
            <div class="text-center mb-6">
                <h1 class="text-[19px] font-extrabold text-[#163A63] leading-snug tracking-tight">
                    SISTEM ADMINISTRASI<br>&amp; CRM TATA USAHA
                </h1>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs px-3.5 py-2.5 rounded-xl mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-3.5 py-2.5 rounded-xl mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <!-- Pemilih Role 3 Kartu Berikon -->
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-2">Role</label>
                    <div class="grid grid-cols-3 gap-2.5">
                        <!-- Admin -->
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="admin" class="peer hidden" {{ old('role', 'admin') === 'admin' ? 'checked' : '' }}>
                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 py-3 px-2 flex flex-col items-center justify-center gap-1.5 text-slate-600 peer-checked:border-[#1D63B8] peer-checked:bg-blue-50/60 peer-checked:text-[#1D63B8] peer-checked:ring-2 peer-checked:ring-blue-100 transition">
                                <div class="w-9 h-9 rounded-lg bg-blue-100/80 text-[#1D63B8] flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                                </div>
                                <span class="text-xs font-bold">Admin</span>
                            </div>
                        </label>

                        <!-- Siswa -->
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="siswa" class="peer hidden" {{ old('role') === 'siswa' ? 'checked' : '' }}>
                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 py-3 px-2 flex flex-col items-center justify-center gap-1.5 text-slate-600 peer-checked:border-[#1D63B8] peer-checked:bg-blue-50/60 peer-checked:text-[#1D63B8] peer-checked:ring-2 peer-checked:ring-blue-100 transition">
                                <div class="w-9 h-9 rounded-lg bg-slate-200/80 text-slate-700 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0z"/></svg>
                                </div>
                                <span class="text-xs font-bold">Siswa</span>
                            </div>
                        </label>

                        <!-- Orang Tua -->
                        <label class="cursor-pointer">
                            <input type="radio" name="role" value="orangtua" class="peer hidden" {{ old('role') === 'orangtua' ? 'checked' : '' }}>
                            <div class="rounded-xl border border-slate-200 bg-slate-50/70 py-3 px-2 flex flex-col items-center justify-center gap-1.5 text-slate-600 peer-checked:border-[#1D63B8] peer-checked:bg-blue-50/60 peer-checked:text-[#1D63B8] peer-checked:ring-2 peer-checked:ring-blue-100 transition">
                                <div class="w-9 h-9 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg>
                                </div>
                                <span class="text-xs font-bold">Orang Tua</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Nomor Induk / Email -->
                <div>
                    <label for="identity" class="block text-xs font-bold text-slate-800 mb-1.5">Nomor Induk / Email</label>
                    <input id="identity" type="text" name="identity" value="{{ old('identity') }}" required
                           placeholder="Nomor Induk / Email"
                           class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-300 bg-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1D63B8] focus:border-[#1D63B8]">
                </div>

                <!-- Kata Sandi dengan Ikon Mata -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-800 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required
                               placeholder="Kata Sandi"
                               class="w-full pl-3.5 pr-10 py-2.5 text-sm rounded-xl border border-slate-300 bg-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1D63B8] focus:border-[#1D63B8]">
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600" aria-label="Lihat Kata Sandi">
                            <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Ingat Saya & Lupa Kata Sandi -->
                <div class="flex items-center justify-between text-xs pt-0.5">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#1D63B8] focus:ring-[#1D63B8]">
                        <span>Ingat Saya</span>
                    </label>
                    <button type="button" onclick="alert('Silakan hubungi staf Tata Usaha sekolah dengan membawa kartu identitas untuk melakukan reset kata sandi akun Anda.')" class="text-[#1D63B8] font-semibold hover:underline">
                        Lupa Kata Sandi?
                    </button>
                </div>

                <!-- Tombol Masuk -->
                <button type="submit"
                        class="w-full py-3 px-4 bg-[#1D63B8] hover:bg-blue-700 text-white font-bold text-sm rounded-full shadow-md transition">
                    Masuk
                </button>
            </form>
        </div>

        <!-- Footer + Isi Cepat Akun Simulasi -->
        <div class="mt-6 pt-4 border-t border-slate-100 text-center space-y-3">
            <p class="text-xs text-slate-600">
                Belum punya akun?
                <button type="button" onclick="document.getElementById('demoBox').classList.toggle('hidden')" class="text-[#1D63B8] font-bold hover:underline">
                    Hubungi TU
                </button>
            </p>

            <div id="demoBox" class="hidden bg-slate-50 border border-slate-200 rounded-xl p-2.5 text-[11px]">
                <p class="text-slate-500 mb-1.5">Akun Simulasi Seeder (<code class="text-[#1D63B8] font-bold">password123</code>):</p>
                <div class="grid grid-cols-3 gap-1.5">
                    <button type="button" onclick="fillDemo('admin', 'admin1@sekolah.sch.id')" class="py-1.5 px-2 rounded-lg bg-white hover:bg-blue-50 text-slate-700 font-semibold border border-slate-200">Admin</button>
                    <button type="button" onclick="fillDemo('siswa', 'siswa1@sekolah.sch.id')" class="py-1.5 px-2 rounded-lg bg-white hover:bg-blue-50 text-slate-700 font-semibold border border-slate-200">Siswa</button>
                    <button type="button" onclick="fillDemo('orangtua', 'ortu1@sekolah.sch.id')" class="py-1.5 px-2 rounded-lg bg-white hover:bg-blue-50 text-slate-700 font-semibold border border-slate-200">Orang Tua</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            pwd.type = pwd.type === 'password' ? 'text' : 'password';
        }
        function fillDemo(role, email) {
            document.querySelector(`input[name="role"][value="${role}"]`).checked = true;
            document.getElementById('identity').value = email;
            document.getElementById('password').value = 'password123';
        }
    </script>
</body>
</html>
