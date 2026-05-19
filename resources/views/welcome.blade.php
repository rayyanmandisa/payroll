<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PayrollPro — Sistem Penggajian Modern</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-dark-950 text-white overflow-x-hidden">
    <!-- Background Effects -->
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-0 left-1/4 w-[600px] h-[600px] bg-accent-600/8 rounded-full blur-[120px] animate-float"></div>
        <div class="absolute bottom-0 right-1/4 w-[500px] h-[500px] bg-neon-pink/8 rounded-full blur-[120px] animate-float" style="animation-delay:3s"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[400px] h-[400px] bg-neon-blue/5 rounded-full blur-[100px] animate-float" style="animation-delay:5s"></div>
        <div class="absolute inset-0 opacity-[0.02]" style="background-image: radial-gradient(circle, rgba(255,255,255,0.2) 1px, transparent 1px); background-size: 40px 40px;"></div>
    </div>

    <!-- Navigation -->
    <nav class="relative z-30 border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-accent-500 to-neon-pink flex items-center justify-center shadow-lg shadow-accent-500/20 group-hover:shadow-accent-500/40 transition-all duration-300 group-hover:scale-110">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-xl font-bold gradient-text">PayrollPro</span>
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-gradient-sm text-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-sm font-medium text-gray-300 hover:text-white border border-white/10 hover:border-white/20 hover:bg-white/5 transition-all duration-300">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-gradient-sm text-sm">Daftar</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 pt-20 lg:pt-32 pb-20">
        <div class="text-center max-w-4xl mx-auto">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-accent-500/10 border border-accent-500/20 text-accent-300 text-sm mb-8 animate-fade-in-up">
                <span class="w-2 h-2 rounded-full bg-accent-400 animate-pulse"></span>
                Sistem Payroll Terpercaya
            </div>
            <h1 class="text-5xl lg:text-7xl font-black leading-tight animate-fade-in-up" style="opacity:0;animation-delay:.1s">
                Kelola <span class="gradient-text">Penggajian</span><br>
                dengan Mudah & Cepat
            </h1>
            <p class="text-lg lg:text-xl text-gray-400 mt-6 max-w-2xl mx-auto animate-fade-in-up" style="opacity:0;animation-delay:.2s">
                PayrollPro membantu Anda mengelola data karyawan, menghitung gaji, dan menghasilkan laporan penggajian secara otomatis.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mt-10 animate-fade-in-up" style="opacity:0;animation-delay:.3s">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-gradient px-8 py-4 text-base">
                        Buka Dashboard
                        <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn-gradient px-8 py-4 text-base">
                        Mulai Gratis
                        <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                    </a>
                    <a href="{{ route('login') }}" class="px-8 py-4 rounded-xl text-base font-medium text-gray-300 border border-white/10 hover:border-white/20 hover:bg-white/5 transition-all duration-300">
                        Masuk ke Akun
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 pb-32">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="glass-card p-8 group hover:border-accent-500/30 transition-all duration-500 animate-fade-in-up" style="opacity:0;animation-delay:.4s">
                <div class="w-14 h-14 rounded-2xl bg-accent-500/15 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-accent-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Manajemen Karyawan</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Tambah, edit, dan kelola data karyawan dengan interface yang intuitif dan modern.</p>
            </div>

            <div class="glass-card p-8 group hover:border-neon-blue/30 transition-all duration-500 animate-fade-in-up" style="opacity:0;animation-delay:.5s">
                <div class="w-14 h-14 rounded-2xl bg-neon-blue/15 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-neon-blue" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Perhitungan Gaji</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Hitung gaji otomatis dengan komponen tunjangan, potongan, dan pajak yang akurat.</p>
            </div>

            <div class="glass-card p-8 group hover:border-emerald-500/30 transition-all duration-500 animate-fade-in-up" style="opacity:0;animation-delay:.6s">
                <div class="w-14 h-14 rounded-2xl bg-emerald-500/15 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-3">Aman & Terpercaya</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Data terenkripsi dan terlindungi dengan sistem keamanan berlapis tingkat enterprise.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-white/5 py-8">
        <p class="text-center text-sm text-gray-600">&copy; {{ date('Y') }} PayrollPro. Built with Laravel v{{ Illuminate\Foundation\Application::VERSION }}</p>
    </footer>
</body>
</html>
