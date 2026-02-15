<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Simulasi Antrian ATM - Sistem Analisis Berbasis Queueing Theory</title>
        <meta name="description" content="Aplikasi simulasi antrian ATM menggunakan model M/G/1 dengan ensemble ML models untuk prediksi dan analisis performa layanan.">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            }
            .gradient-bg {
                background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0d9488 100%);
            }
            .card-hover {
                transition: all 0.3s ease;
            }
            .card-hover:hover {
                transform: translateY(-5px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            }
            .pulse-animation {
                animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            }
            @keyframes pulse {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.7; }
            }
            .floating {
                animation: floating 3s ease-in-out infinite;
            }
            @keyframes floating {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }
        </style>
    </head>
    <body class="bg-gray-50 dark:bg-gray-900 antialiased">
        <!-- Navigation -->
        <nav class="fixed w-full z-50 bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="/" class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="text-xl font-bold text-gray-900 dark:text-white">ATM Simulator</span>
                        </a>
                    </div>
                    <div class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-gray-600 dark:text-gray-300 hover:text-teal-600 dark:hover:text-teal-400 text-sm font-medium transition">
                                    Masuk
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-medium rounded-lg transition">
                                        Daftar
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="gradient-bg min-h-screen flex items-center pt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="text-white">
                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-teal-500/20 border border-teal-400/30 text-teal-300 text-sm mb-6">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Model M/G/1 Queueing Theory
                        </div>
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                            Simulasi 
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-cyan-300">Antrian ATM</span>
                            Berbasis AI
                        </h1>
                        <p class="text-lg md:text-xl text-gray-300 mb-8 leading-relaxed">
                            Analisis performa layanan ATM dengan simulasi berbasis teori antrian M/G/1. 
                            Dilengkapi ensemble machine learning untuk prediksi waktu tunggu dan 
                            optimasi jumlah server yang optimal.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-6 py-3 bg-teal-500 hover:bg-teal-400 text-white font-semibold rounded-xl transition transform hover:scale-105">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    Mulai Simulasi
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-6 py-3 bg-teal-500 hover:bg-teal-400 text-white font-semibold rounded-xl transition transform hover:scale-105">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    Mulai Sekarang
                                </a>
                            @endauth
                            <a href="#features" class="inline-flex items-center justify-center px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl border border-white/20 transition">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Pelajari Lebih
                            </a>
                        </div>
                        
                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-6 mt-12 pt-8 border-t border-white/10">
                            <div>
                                <div class="text-3xl font-bold text-teal-400">11.5K+</div>
                                <div class="text-sm text-gray-400">Data ATM</div>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-cyan-400">M/G/1</div>
                                <div class="text-sm text-gray-400">Model Antrian</div>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-blue-400">95%</div>
                                <div class="text-sm text-gray-400">Akurasi</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hero Illustration -->
                    <div class="hidden lg:flex justify-center">
                        <div class="relative">
                            <!-- ATM Machine Illustration -->
                            <div class="floating bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                                <div class="w-64 h-80 bg-gradient-to-b from-gray-700 to-gray-800 rounded-xl shadow-2xl p-4">
                                    <div class="w-full h-32 bg-blue-500 rounded-lg mb-4 flex items-center justify-center">
                                        <div class="text-center text-white">
                                            <div class="text-xs mb-1">Selamat Datang</div>
                                            <div class="text-lg font-bold">ATM BANK</div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-3 gap-2 mb-4">
                                        @for($i = 1; $i <= 9; $i++)
                                            <div class="w-10 h-10 bg-gray-600 rounded-lg flex items-center justify-center text-white text-sm font-bold hover:bg-gray-500 transition">{{ $i }}</div>
                                        @endfor
                                    </div>
                                    <div class="grid grid-cols-3 gap-2">
                                        <div class="w-10 h-10 bg-red-500 rounded-lg"></div>
                                        <div class="w-10 h-10 bg-gray-600 rounded-lg flex items-center justify-center text-white text-sm font-bold">0</div>
                                        <div class="w-10 h-10 bg-green-500 rounded-lg"></div>
                                    </div>
                                </div>
                                <!-- Queue visualization -->
                                <div class="absolute -left-20 top-1/2 transform -translate-y-1/2 flex flex-col space-y-2">
                                    <div class="pulse-animation w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center text-xs font-bold">1</div>
                                    <div class="w-8 h-8 bg-orange-400 rounded-full flex items-center justify-center text-xs font-bold">2</div>
                                    <div class="w-8 h-8 bg-red-400 rounded-full flex items-center justify-center text-xs font-bold">3</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-20 bg-white dark:bg-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                        Fitur Unggulan
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                        Sistem simulasi lengkap dengan analisis statistik dan visualisasi real-time
                    </p>
                </div>
                
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div class="card-hover bg-gray-50 dark:bg-gray-700 rounded-2xl p-8">
                        <div class="w-14 h-14 bg-teal-100 dark:bg-teal-900 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-teal-600 dark:text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Model M/G/1</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Simulasi berbasis teori antrian M/G/1 dengan distribusi eksponensial untuk kedatangan 
                            dan distribusi uniform untuk waktu pelayanan.
                        </p>
                    </div>
                    
                    <!-- Feature 2 -->
                    <div class="card-hover bg-gray-50 dark:bg-gray-700 rounded-2xl p-8">
                        <div class="w-14 h-14 bg-blue-100 dark:bg-blue-900 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Ensemble ML Models</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Prediksi akurat menggunakan kombinasi Random Forest, XGBoost, dan 
                            LightGBM untuk estimasi waktu tunggu optimal.
                        </p>
                    </div>
                    
                    <!-- Feature 3 -->
                    <div class="card-hover bg-gray-50 dark:bg-gray-700 rounded-2xl p-8">
                        <div class="w-14 h-14 bg-purple-100 dark:bg-purple-900 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Visualisasi Real-time</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Dashboard interaktif dengan grafik dinamis untuk monitoring 
                            NQ, waktu tunggu, dan utilisasi server secara real-time.
                        </p>
                    </div>
                    
                    <!-- Feature 4 -->
                    <div class="card-hover bg-gray-50 dark:bg-gray-700 rounded-2xl p-8">
                        <div class="w-14 h-14 bg-orange-100 dark:bg-orange-900 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Analisis Statistik</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Perhitungan Simple Average, Time-Weighted Average, dan metrik 
                            performa lainnya dengan akurasi tinggi.
                        </p>
                    </div>
                    
                    <!-- Feature 5 -->
                    <div class="card-hover bg-gray-50 dark:bg-gray-700 rounded-2xl p-8">
                        <div class="w-14 h-14 bg-green-100 dark:bg-green-900 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Multi-Role Access</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Sistem autentikasi dengan tiga level akses: Admin, Operator, 
                            dan Pengguna dengan hak akses yang berbeda.
                        </p>
                    </div>
                    
                    <!-- Feature 6 -->
                    <div class="card-hover bg-gray-50 dark:bg-gray-700 rounded-2xl p-8">
                        <div class="w-14 h-14 bg-red-100 dark:bg-red-900 rounded-xl flex items-center justify-center mb-6">
                            <svg class="w-7 h-7 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-3">Export & Reporting</h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            Ekspor hasil simulasi ke format CSV/Excel dan generate 
                            laporan PDF untuk dokumentasi dan analisis lanjutan.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="py-20 bg-gray-100 dark:bg-gray-900">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                        Cara Kerja Simulasi
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                        Proses simulasi antrian ATM dalam 4 langkah sederhana
                    </p>
                </div>
                
                <div class="grid md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-teal-500 rounded-full flex items-center justify-center mx-auto mb-4 text-white text-2xl font-bold">1</div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Konfigurasi Parameter</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Atur λ (arrival rate), waktu pelayanan, dan jumlah nasabah</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4 text-white text-2xl font-bold">2</div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Jalankan Simulasi</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Sistem mensimulasi kedatangan dan pelayanan nasabah</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-4 text-white text-2xl font-bold">3</div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Analisis Hasil</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Lihat statistik NQ, Wq, utilisasi dan metrik lainnya</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4 text-white text-2xl font-bold">4</div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2">Optimasi Layanan</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Gunakan insight untuk meningkatkan performa ATM</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 gradient-bg">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                    Siap Mengoptimalkan Layanan ATM?
                </h2>
                <p class="text-lg text-gray-300 mb-8">
                    Daftar sekarang dan mulai simulasi untuk menganalisis performa antrian ATM Anda
                </p>
                @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-4 bg-white text-teal-600 font-bold rounded-xl hover:bg-gray-100 transition transform hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        Daftar Gratis
                    </a>
                @endguest
                @auth
                    <a href="{{ url('/simulation/create') }}" class="inline-flex items-center px-8 py-4 bg-white text-teal-600 font-bold rounded-xl hover:bg-gray-100 transition transform hover:scale-105">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Buat Simulasi Baru
                    </a>
                @endauth
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-8">
                    <div class="md:col-span-2">
                        <div class="flex items-center space-x-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-blue-600 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="text-xl font-bold">ATM Simulator</span>
                        </div>
                        <p class="text-gray-400 mb-4">
                            Aplikasi simulasi antrian ATM berbasis teori antrian M/G/1 dengan 
                            machine learning untuk analisis dan optimasi performa layanan.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-bold mb-4">Tautan</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="#features" class="hover:text-teal-400 transition">Fitur</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-teal-400 transition">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-teal-400 transition">Daftar</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold mb-4">Teknologi</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li>Laravel 12</li>
                            <li>Livewire 4</li>
                            <li>MySQL 8</li>
                            <li>Tailwind CSS</li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-500 text-sm">
                    &copy; {{ date('Y') }} Simulasi Antrian ATM. Dibuat dengan ❤️ menggunakan Laravel.
                </div>
            </div>
        </footer>
    </body>
</html>
