<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK Lulusan Terbaik UPTD BLKI Bontang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 antialiased">

    <div class="min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row">

        <!-- ========================================================= -->
        <!-- BAGIAN KIRI: HALAMAN BERANDA (HERO & BRANDING BLKI)       -->
        <!-- ========================================================= -->
        <div
            class="relative lg:flex-1 flex flex-col justify-between p-6 lg:p-10 text-white overflow-hidden bg-emerald-950 min-h-[380px] lg:h-full">

            <!-- Background Foto Gedung BLKI (Cache-buster otomatis agar foto terbaru langsung terbaca pas pada zoom 100%) -->
            <img src="{{ asset('bg-blki.jpg') }}?v={{ file_exists(public_path('bg-blki.jpg')) ? filemtime(public_path('bg-blki.jpg')) : time() }}"
                alt="Gedung UPTD BLKI Bontang" class="absolute inset-0 w-full h-full object-cover object-[45%_center]">

            <!-- Lapisan Overlay Hijau Gelap Transparan agar foto dan teks sama-sama jelas -->
            <div class="absolute inset-0 bg-gradient-to-b from-emerald-950/65 via-emerald-900/45 to-slate-950/75"></div>

            <!-- Header Kiri Atas -->
            <div class="relative z-10 flex items-center gap-3">
                <img src="{{ asset('logo-blki.png') }}" data-try="0" onerror="cobaEkstensiLogo(this)" alt="Logo Kaltim"
                    class="w-10 h-10 object-contain bg-white/95 rounded-lg p-1 shadow">
                <div>
                    <span class="font-bold tracking-wide text-sm md:text-base block leading-tight">BLKI BONTANG</span>
                    <span class="text-xs text-emerald-200/90">Dinas Tenaga Kerja &amp; Transmigrasi</span>
                </div>
            </div>

            <!-- Konten Utama Beranda (Tepat di Tengah Background) -->
            <div class="relative z-10 my-10 lg:my-auto mx-auto text-center max-w-2xl px-4">
                <span
                    class="inline-block px-4 py-1.5 mb-4 text-xs font-bold tracking-wider text-emerald-950 uppercase bg-white rounded-full shadow-md">
                    Pemerintah Provinsi Kalimantan Timur
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight leading-tight mb-4 drop-shadow-md">
                    UPTD BLKI BONTANG
                </h1>
                <p class="text-sm md:text-lg text-emerald-50/95 leading-relaxed max-w-xl mx-auto drop-shadow">
                    Sistem Pendukung Keputusan Penilaian Lulusan Peserta Pelatihan Terbaik Menggunakan Metode <span
                        class="font-semibold text-white">Simple Additive Weighting (SAW)</span>.
                </p>
            </div>

            <!-- Footer Kiri Bawah -->
            <div
                class="relative z-10 text-xs text-emerald-200/85 flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-t border-white/15 pt-4">
                <p>&copy; 2026 UPTD BLKI Bontang. Hak Cipta Dilindungi.</p>
                <p>Panel Internal Evaluasi Kelulusan</p>
            </div>
        </div>

        <!-- ========================================================= -->
        <!-- BAGIAN KKIRI: SIDEBAR LOGIN SISTEM                        -->
        <!-- ========================================================= -->
        <div
            class="w-full lg:w-[380px] xl:w-[410px] shrink-0 bg-white flex flex-col justify-center px-8 py-10 sm:px-10 shadow-2xl z-20 lg:h-full lg:overflow-y-auto">
            <div class="w-full max-w-sm mx-auto">

                <!-- Logo & Judul Login -->
                <div class="text-center mb-8">
                    <img src="{{ asset('logo-blki.png') }}" data-try="0" onerror="cobaEkstensiLogo(this)"
                        alt="Logo UPTD BLKI Bontang" class="w-16 h-16 mx-auto mb-4 object-contain">
                    <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">LOGIN SISTEM</h2>
                    <p class="text-sm text-slate-500 mt-1">UPTD BLKI Bontang</p>
                </div>

                <!-- Notifikasi Error Jika Login Gagal -->
                @if (session('error'))
                    <div
                        class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-2.5">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form Login -->
                <form action="{{ url('/login_admin') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Alamat Email <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                placeholder="admin@blkibontang.com" required autofocus
                                class="w-full pl-11 pr-4 py-2.5 text-sm text-slate-800 bg-slate-50 border border-slate-300 rounded-lg focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition">
                        </div>
                    </div>

                    <!-- Input Kata Sandi -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Kata Sandi <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div
                                class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input type="password" id="password" name="password" placeholder="Masukkan Kata Sandi"
                                required
                                class="w-full pl-11 pr-11 py-2.5 text-sm text-slate-800 bg-slate-50 border border-slate-300 rounded-lg focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition">
                            <!-- Tombol Show/Hide Password -->
                            <button type="button" onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan/Sembunyikan Kata Sandi">
                                <!-- Ikon Mata Terbuka -->
                                <svg id="eye-open" class="w-5 h-5 hidden" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Ikon Mata Tertutup -->
                                <svg id="eye-closed" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Masuk -->
                    <button type="submit"
                        class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-semibold text-sm rounded-lg shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 cursor-pointer">
                        <span>Masuk Sistem</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </form>

                <!-- Keterangan Bawah -->
                <p class="mt-8 text-center text-xs text-slate-400">
                    Gunakan akun resmi Admin atau Pimpinan UPTD BLKI Bontang untuk mengakses sistem.
                </p>
            </div>
        </div>

    </div>

    <!-- Script Toggle Show/Hide Password & Fallback Ekstensi Logo -->
    <script>
        function cobaEkstensiLogo(img) {
            const daftarLogo = [
                "{{ asset('logo-blki.jpeg') }}",
                "{{ asset('logo-blki.jpg') }}",
                "{{ asset('logo-blki.webp') }}",
                "{{ asset('logo-blki.jfif') }}",
                "{{ asset('logo-blki.svg') }}"
            ];
            let indeks = parseInt(img.getAttribute('data-try') || '0', 10);
            if (indeks < daftarLogo.length) {
                img.setAttribute('data-try', indeks + 1);
                img.src = daftarLogo[indeks];
            } else {
                img.onerror = null;
            }
        }

        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            } else {
                passwordInput.type = 'password';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            }
        }
    </script>
</body>

</html>