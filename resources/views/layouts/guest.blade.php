<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PayrollPro') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-dark-950 flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
            
            <!-- Animated Background Orbs -->
            <div class="orb w-96 h-96 bg-accent-600 -top-48 -left-48" style="animation-delay: 0s;"></div>
            <div class="orb w-80 h-80 bg-neon-pink -bottom-40 -right-40" style="animation-delay: 2s;"></div>
            <div class="orb w-64 h-64 bg-neon-blue top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2" style="animation-delay: 4s;"></div>

            <!-- Grid Pattern Overlay -->
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle, rgba(255,255,255,0.15) 1px, transparent 1px); background-size: 30px 30px;"></div>

            <!-- Logo -->
            <div class="relative z-10 animate-fade-in-up">
                <a href="/" wire:navigate class="flex items-center gap-3 group">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-accent-500 to-neon-pink flex items-center justify-center shadow-lg shadow-accent-500/25 group-hover:shadow-accent-500/40 transition-all duration-300 group-hover:scale-110">
                        <svg class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold gradient-text">PayrollPro</span>
                </a>
            </div>

            <!-- Form Card -->
            <div class="w-full sm:max-w-md mt-8 relative z-10 animate-fade-in-up animation-delay-200" style="opacity: 0;">
                <div class="glass-card p-8 shadow-2xl shadow-black/20">
                    {{ $slot }}
                </div>
            </div>
            
            <!-- Footer -->
            <p class="relative z-10 mt-8 text-sm text-gray-600 animate-fade-in animation-delay-600" style="opacity: 0;">
                &copy; {{ date('Y') }} PayrollPro. All rights reserved.
            </p>
        </div>
    </body>
</html>
