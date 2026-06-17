<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Presentasi Projek: Sistem Pakar Naive Bayes') }}
            </h2>
            <div class="flex space-x-2">
                <button id="btn-fullscreen-top" class="px-4 py-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-lg shadow-md hover:shadow-indigo-500/20 transition duration-300 flex items-center space-x-2 text-sm font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5"></path>
                    </svg>
                    <span>Layar Penuh (Presentasi)</span>
                </button>
            </div>
        </div>
    </x-slot>

    <style>
        .slide-container {
            aspect-ratio: 16 / 9;
            perspective: 1000px;
        }
        
        .slide {
            display: none;
            opacity: 0;
            transform: scale(0.97) translateY(15px);
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .slide.active {
            display: flex;
            opacity: 1;
            transform: scale(1) translateY(0);
        }

        /* Presentation dark glassmorphism (Optimized for 13 slides context) */
        .glass-panel {
            background: rgba(30, 41, 59, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .glass-panel:hover {
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(255, 255, 255, 0.15);
            box-shadow: 0 12px 40px 0 rgba(0, 0, 0, 0.5);
        }

        /* Animations for slide elements */
        .slide.active .animate-fade-in {
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .slide.active .animate-slide-up {
            animation: slideUp 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .slide.active .animate-slide-left {
            animation: slideLeft 0.9s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideLeft {
            from { opacity: 0; transform: translateX(40px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Fullscreen styles override */
        :-webkit-full-screen .fullscreen-container {
            width: 100vw !important;
            height: 100vh !important;
            max-width: none !important;
            border-radius: 0 !important;
        }
        :-moz-full-screen .fullscreen-container {
            width: 100vw !important;
            height: 100vh !important;
            max-width: none !important;
            border-radius: 0 !important;
        }
        :fullscreen .fullscreen-container {
            width: 100vw !important;
            height: 100vh !important;
            max-width: none !important;
            border-radius: 0 !important;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.3);
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(99, 102, 241, 0.4);
            border-radius: 3px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(99, 102, 241, 0.7);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #ffffff 30%, #a5b4fc 70%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-200 dark:border-gray-700">
                <div class="flex flex-col lg:flex-row min-h-[620px]">
                    
                    <!-- Sidebar Navigasi (Daftar Slide - 13 Items) -->
                    <div class="w-full lg:w-80 bg-slate-900 border-r border-slate-800 p-5 flex flex-col justify-between custom-scrollbar overflow-y-auto h-[350px] lg:h-[620px]">
                        <div>
                            <div class="flex items-center space-x-2 pb-4 mb-4 border-b border-slate-800">
                                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                                <span class="font-bold text-slate-200 text-xs tracking-wider uppercase">Daftar Slide Materi</span>
                            </div>
                            
                            <nav class="space-y-1" id="slide-menu">
                                <button onclick="goToSlide(0)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-indigo-400 bg-indigo-950/40 border border-indigo-900/50">
                                    <span class="w-5 h-5 rounded-full bg-indigo-900/80 text-indigo-300 flex items-center justify-center font-bold text-[9px] shrink-0">1</span>
                                    <span class="truncate">Judul & Ringkasan Projek</span>
                                </button>
                                <button onclick="goToSlide(1)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">2</span>
                                    <span class="truncate">Latar Belakang & Masalah</span>
                                </button>
                                <button onclick="goToSlide(2)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">3</span>
                                    <span class="truncate">Arsitektur Aliran Data</span>
                                </button>
                                <button onclick="goToSlide(3)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">4</span>
                                    <span class="truncate">Teknologi Sisi Depan (Front-End)</span>
                                </button>
                                <button onclick="goToSlide(4)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">5</span>
                                    <span class="truncate">Teknologi Sisi Belakang (Back-End)</span>
                                </button>
                                <button onclick="goToSlide(5)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">6</span>
                                    <span class="truncate">Skema Database PostgreSQL</span>
                                </button>
                                <button onclick="goToSlide(6)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">7</span>
                                    <span class="truncate">Daftar Variabel Dataset</span>
                                </button>
                                <button onclick="goToSlide(7)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">8</span>
                                    <span class="truncate">Pengelompokan Nilai Kategori</span>
                                </button>
                                <button onclick="goToSlide(8)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">9</span>
                                    <span class="truncate">Konsep Matematika AI</span>
                                </button>
                                <button onclick="goToSlide(9)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">10</span>
                                    <span class="truncate">Simulasi Perhitungan Manual</span>
                                </button>
                                <button onclick="goToSlide(10)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">11</span>
                                    <span class="truncate">Alur Kerja Lengkap Sistem</span>
                                </button>
                                <button onclick="goToSlide(11)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">12</span>
                                    <span class="truncate">Hubungan Data & Integrasi API</span>
                                </button>
                                <button onclick="goToSlide(12)" class="menu-item w-full text-left px-3 py-2 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent">
                                    <span class="w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0">13</span>
                                    <span class="truncate">Keunggulan & Kesimpulan</span>
                                </button>
                            </nav>
                        </div>

                        <!-- Keyboard Controls Help -->
                        <div class="mt-6 pt-3 border-t border-slate-850 hidden lg:block text-slate-500 text-[10px] space-y-1.5">
                            <span class="font-bold text-slate-400 uppercase tracking-wider text-[9px]">Pintasan Keyboard</span>
                            <div class="flex justify-between items-center">
                                <span>Selanjutnya:</span>
                                <span class="bg-slate-800 px-1.5 py-0.5 rounded text-slate-300 font-mono text-[9px]">Spasi / ➔</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span>Sebelumnya:</span>
                                <span class="bg-slate-800 px-1.5 py-0.5 rounded text-slate-300 font-mono text-[9px]">➔ / Backsp</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span>Layar Penuh:</span>
                                <span class="bg-slate-800 px-1.5 py-0.5 rounded text-slate-300 font-mono text-[9px]">F</span>
                            </div>
                        </div>
                    </div>

                    <!-- Area Slide Show Player Area -->
                    <div id="presentation-player" class="flex-1 bg-slate-950 flex flex-col justify-between p-3 lg:p-6 fullscreen-container">
                        
                        <!-- Top Bar -->
                        <div class="flex items-center justify-between px-4 py-2 border-b border-slate-900 mb-2">
                            <div class="flex items-center space-x-2">
                                <span class="px-2.5 py-0.5 bg-gradient-to-r from-indigo-900 to-indigo-950 text-indigo-300 text-[10px] rounded-full font-bold tracking-wider border border-indigo-800/40 uppercase">Slide Projek</span>
                                <span class="text-slate-400 text-xs font-semibold" id="current-slide-title">Slide 1 dari 13</span>
                            </div>
                            
                            <!-- Progress Bar Wrapper -->
                            <div class="w-32 lg:w-48 bg-slate-900 rounded-full h-2 overflow-hidden border border-slate-800/50">
                                <div id="slide-progress" class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 h-2 rounded-full transition-all duration-300" style="width: 7.69%"></div>
                            </div>
                        </div>

                        <!-- Slide Viewport (16:9 Aspect Ratio) -->
                        <div class="flex-1 slide-container w-full relative overflow-hidden flex items-center justify-center rounded-2xl bg-gradient-to-b from-slate-900/10 to-slate-950/15 border border-slate-900/60 shadow-inner">
                            
                            <!-- SLIDE 1: JUDUL UTAMA -->
                            <div class="slide active w-full h-full p-6 lg:p-14 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-indigo-950/30 via-transparent to-transparent"></div>
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest animate-fade-in">Sistem Pakar Penyaringan Karyawan</span>
                                    <div class="flex space-x-1.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/30 animate-pulse"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-500 shadow-lg shadow-indigo-500/30"></span>
                                        <span class="w-2.5 h-2.5 rounded-full bg-purple-500 shadow-lg shadow-purple-500/30"></span>
                                    </div>
                                </div>
                                <div class="my-auto space-y-4 lg:space-y-6 z-10 max-w-4xl animate-slide-up">
                                    <h1 class="text-3xl lg:text-5xl font-black tracking-tight leading-tight gradient-text">
                                        Sistem Pakar Penyaringan Kelayakan Calon Karyawan
                                    </h1>
                                    <p class="text-slate-400 text-sm lg:text-lg font-light leading-relaxed max-w-3xl">
                                        Penyaringan otomatis kelayakan pelamar kerja (Layak vs Tidak Layak) berdasarkan data historis menggunakan metode kecerdasan buatan <span class="text-indigo-400 font-semibold">Naive Bayes Classifier</span> yang terintegrasi.
                                    </p>
                                    <div class="flex flex-wrap gap-2 pt-2">
                                        <span class="px-3 py-1.5 bg-slate-900/80 border border-slate-800 text-slate-300 text-xs rounded-full font-mono font-semibold">Laravel 11 (Aplikasi Web)</span>
                                        <span class="px-3 py-1.5 bg-slate-900/80 border border-slate-800 text-slate-300 text-xs rounded-full font-mono font-semibold">FastAPI Python (Mesin AI)</span>
                                        <span class="px-3 py-1.5 bg-slate-900/80 border border-slate-800 text-slate-300 text-xs rounded-full font-mono font-semibold">PostgreSQL (Database)</span>
                                        <span class="px-3 py-1.5 bg-indigo-950/80 border border-indigo-900/40 text-indigo-300 text-xs rounded-full font-mono font-semibold">Metode Naive Bayes</span>
                                    </div>
                                </div>
                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span class="font-medium">Presentasi Sistem Pakar Rekrutmen Karyawan</span>
                                    <span class="font-mono">Tahun 2026</span>
                                </div>
                            </div>

                            <!-- SLIDE 2: LATAR BELAKANG & MASALAH -->
                            <div class="slide w-full h-full p-6 lg:p-14 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">01. Latar Belakang & Masalah</span>
                                    <span class="text-slate-500 text-xs font-mono">Masalah & Tantangan</span>
                                </div>
                                
                                <div class="my-auto grid grid-cols-1 md:grid-cols-2 gap-5 lg:gap-8 z-10 items-stretch">
                                    <!-- Masalah -->
                                    <div class="glass-panel p-5 lg:p-7 rounded-2xl flex flex-col justify-between border border-red-500/10 hover:border-red-500/20 transition duration-300 animate-slide-up">
                                        <div>
                                            <div class="flex items-center space-x-2.5 text-red-400 mb-4">
                                                <div class="p-2 bg-red-950/50 rounded-lg border border-red-800/20">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                                    </svg>
                                                </div>
                                                <h3 class="font-extrabold text-sm lg:text-base tracking-wide uppercase">Masalah Rekrutmen Manual</h3>
                                            </div>
                                            <ul class="text-slate-400 text-xs lg:text-sm space-y-3 list-none leading-relaxed">
                                                <li class="flex items-start"><span class="text-red-500 mr-2">✕</span><div><strong class="text-slate-200">Waktu Proses Lambat:</strong> HRD memerlukan waktu berhari-hari untuk memeriksa berkas lamaran satu per satu secara manual.</div></li>
                                                <li class="flex items-start"><span class="text-red-500 mr-2">✕</span><div><strong class="text-slate-200">Penilaian Subjektif:</strong> Penilaian dokumen seringkali dipengaruhi subjektivitas manusia dan kelelahan staf penilai.</div></li>
                                                <li class="flex items-start"><span class="text-red-500 mr-2">✕</span><div><strong class="text-slate-200">Jumlah Pelamar Terlalu Banyak:</strong> Sulit dan melelahkan menyaring kandidat terbaik di tengah ribuan berkas masuk.</div></li>
                                            </ul>
                                        </div>
                                    </div>

                                    <!-- Solusi -->
                                    <div class="glass-panel p-5 lg:p-7 rounded-2xl flex flex-col justify-between border border-emerald-500/10 hover:border-emerald-500/20 transition duration-300 animate-slide-left">
                                        <div>
                                            <div class="flex items-center space-x-2.5 text-emerald-400 mb-4">
                                                <div class="p-2 bg-emerald-950/50 rounded-lg border border-emerald-800/20">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                                    </svg>
                                                </div>
                                                <h3 class="font-extrabold text-sm lg:text-base tracking-wide uppercase">Solusi Sistem Pakar</h3>
                                            </div>
                                            <ul class="text-slate-400 text-xs lg:text-sm space-y-3 list-none leading-relaxed">
                                                <li class="flex items-start"><span class="text-emerald-500 mr-2">✓</span><div><strong class="text-slate-200">Penyaringan Sangat Cepat:</strong> Menghasilkan keputusan kelayakan pelamar secara otomatis kurang dari 2 detik.</div></li>
                                                <li class="flex items-start"><span class="text-emerald-500 mr-2">✓</span><div><strong class="text-slate-200">Penilaian Adil & Objektif:</strong> Standarisasi keputusan kelayakan murni berdasarkan peluang statistik dari data latih.</div></li>
                                                <li class="flex items-start"><span class="text-emerald-500 mr-2">✓</span><div><strong class="text-slate-200">Penyaringan Massal Sekaligus:</strong> Memungkinkan unggah file CSV/Excel untuk memproses ratusan pelamar sekaligus.</div></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Tujuan & Solusi Projek</span>
                                </div>
                            </div>

                            <!-- SLIDE 3: ARSITEKTUR & ALIRAN DATA -->
                            <div class="slide w-full h-full p-6 lg:p-14 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">02. Arsitektur Aliran Data</span>
                                    <span class="text-slate-500 text-xs font-mono">Struktur Sistem 2-Sisi</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up">
                                    <h3 class="text-center font-extrabold text-sm lg:text-lg mb-6 text-slate-200">Pembagian Kerja 2-Layer Utama</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                        <!-- Layer 1: Laravel -->
                                        <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl p-5 flex flex-col justify-between relative shadow-lg">
                                            <div class="absolute -top-3 left-4 px-3 py-1 bg-indigo-900/90 text-indigo-300 text-[10px] rounded-full font-bold uppercase border border-indigo-700/50">Tampilan Web (Sisi Depan)</div>
                                            <div class="mt-2">
                                                <h4 class="font-extrabold text-xs text-indigo-400 mb-2.5">Laravel (Sistem Web)</h4>
                                                <p class="text-slate-400 text-[11px] lg:text-xs leading-relaxed mb-4">Mengurus navigasi, hak akses pengguna, input data, visualisasi laporan, dan menyimpan data pelamar secara permanen.</p>
                                            </div>
                                        </div>

                                        <!-- API -->
                                        <div class="bg-indigo-950/20 border border-indigo-900/30 rounded-2xl p-5 flex flex-col justify-center items-center text-center shadow-lg">
                                            <div class="text-[10px] font-mono text-indigo-300 mb-3 font-bold uppercase tracking-wider">Jalur Penghubung RESTful API</div>
                                            <div class="flex items-center justify-center space-x-3 text-indigo-400 bg-slate-900/60 px-4 py-2.5 rounded-xl border border-slate-800">
                                                <span class="text-xs font-semibold">Laravel</span>
                                                <svg class="w-4 h-4 animate-pulse text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                                </svg>
                                                <span class="text-xs font-semibold">FastAPI Python</span>
                                            </div>
                                            <p class="text-slate-500 text-[10px] lg:text-[11px] mt-4">Kedua program berjalan secara independen dan bertukar data melalui format standard JSON dengan otentikasi API Key aman.</p>
                                        </div>

                                        <!-- Layer 2: Python FastAPI -->
                                        <div class="bg-slate-900/80 border border-slate-800/80 rounded-2xl p-5 flex flex-col justify-between relative shadow-lg">
                                            <div class="absolute -top-3 left-4 px-3 py-1 bg-emerald-900/90 text-emerald-300 text-[10px] rounded-full font-bold uppercase border border-emerald-700/50">Mesin AI (Sisi Belakang)</div>
                                            <div class="mt-2">
                                                <h4 class="font-extrabold text-xs text-emerald-400 mb-2.5">FastAPI Python</h4>
                                                <p class="text-slate-400 text-[11px] lg:text-xs leading-relaxed mb-4">Mengurus pelatihan ulang mesin AI (Training), diskretisasi data, perhitungan peluang Bayes, dan memberikan hasil prediksi kelayakan.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Pembagian Layer Kerja Arsitektur</span>
                                </div>
                            </div>

                            <!-- SLIDE 4: TEKNOLOGI SISI DEPAN (FRONT-END) -->
                            <div class="slide w-full h-full p-6 lg:p-14 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">03. Teknologi Tampilan Depan</span>
                                    <span class="text-slate-500 text-xs font-mono">Front-End Stack</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up">
                                    <h3 class="text-center font-extrabold text-sm lg:text-lg mb-5 text-slate-200">Teknologi Sisi Depan (Front-End)</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <!-- Blade -->
                                        <div class="glass-panel p-4 rounded-xl border border-slate-800">
                                            <h4 class="font-extrabold text-xs text-indigo-400 mb-2 uppercase">1. Laravel Blade Templates</h4>
                                            <p class="text-slate-400 text-[10px] lg:text-[11px] leading-relaxed">
                                                Mesin template bawaan Laravel untuk membuat tampilan web yang dinamis menggunakan kode HTML sederhana yang digabungkan dengan PHP.
                                            </p>
                                        </div>

                                        <!-- Tailwind -->
                                        <div class="glass-panel p-4 rounded-xl border border-slate-800">
                                            <h4 class="font-extrabold text-xs text-indigo-400 mb-2 uppercase">2. Tailwind CSS Framework</h4>
                                            <p class="text-slate-400 text-[10px] lg:text-[11px] leading-relaxed">
                                                Digunakan untuk merancang tampilan antarmuka yang rapi, modern, responsif (pas di HP maupun komputer/tablet), dan berkelas premium.
                                            </p>
                                        </div>

                                        <!-- Alpine.js -->
                                        <div class="glass-panel p-4 rounded-xl border border-slate-800">
                                            <h4 class="font-extrabold text-xs text-indigo-400 mb-2 uppercase">3. Alpine.js Library</h4>
                                            <p class="text-slate-400 text-[10px] lg:text-[11px] leading-relaxed">
                                                Library JavaScript ringan untuk mengendalikan interaksi dinamis di halaman web seperti dropdown menu, navigasi responsif, dan status aktif.
                                            </p>
                                        </div>

                                        <!-- Vite -->
                                        <div class="glass-panel p-4 rounded-xl border border-slate-800">
                                            <h4 class="font-extrabold text-xs text-indigo-400 mb-2 uppercase">4. Vite Asset Bundler</h4>
                                            <p class="text-slate-400 text-[10px] lg:text-[11px] leading-relaxed">
                                                Alat penyusun aset modern untuk mempercepat proses kompilasi CSS dan JS secara waktu-nyata (*realtime*) selama pengembangan sistem.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Teknologi Web Sisi Depan</span>
                                </div>
                            </div>

                            <!-- SLIDE 5: TEKNOLOGI SISI BELAKANG (BACK-END) -->
                            <div class="slide w-full h-full p-6 lg:p-14 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">04. Teknologi Sistem Belakang</span>
                                    <span class="text-slate-500 text-xs font-mono">Back-End Stack</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up">
                                    <h3 class="text-center font-extrabold text-sm lg:text-lg mb-5 text-slate-200">Teknologi Sisi Belakang (Back-End)</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                        <!-- Laravel Framework -->
                                        <div class="glass-panel p-5 rounded-2xl border border-slate-800">
                                            <h4 class="font-extrabold text-xs text-indigo-400 mb-3 uppercase tracking-wider">1. Laravel 11 & PHP 8</h4>
                                            <p class="text-slate-400 text-[11px] lg:text-xs leading-relaxed">
                                                Menggunakan arsitektur **MVC (Model-View-Controller)** untuk mengorganisasi logika pemrograman. Mengelola jalur masuk (*Routing*), pengolahan data database (*Eloquent ORM*), dan sistem keamanan sesi pengguna.
                                            </p>
                                        </div>

                                        <!-- Python AIService -->
                                        <div class="glass-panel p-5 rounded-2xl border border-slate-800">
                                            <h4 class="font-extrabold text-xs text-indigo-400 mb-3 uppercase tracking-wider">2. PHP PythonAIService Class</h4>
                                            <p class="text-slate-400 text-[11px] lg:text-xs leading-relaxed">
                                                Layanan khusus di Laravel untuk menjembatani komunikasi ke server Python AI. Kelas ini bertugas mengirim request data pelamar ke Python dan menerima respon keputusan kelayakan secara aman.
                                            </p>
                                        </div>

                                        <!-- FastAPI & Python -->
                                        <div class="glass-panel p-5 rounded-2xl border border-slate-800">
                                            <h4 class="font-extrabold text-xs text-indigo-400 mb-3 uppercase tracking-wider">3. FastAPI & Python 3</h4>
                                            <p class="text-slate-400 text-[11px] lg:text-xs leading-relaxed">
                                                Kerangka kerja Python (*fast, lightweight*) untuk membangun API kecerdasan buatan. Menggunakan pustaka sains data seperti **Pandas** dan **Numpy** untuk memproses data latih dan mematangkan probabilitas model Bayes.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Teknologi Web Sisi Belakang</span>
                                </div>
                            </div>

                            <!-- SLIDE 6: SKEMA DATABASE POSTGRESQL -->
                            <div class="slide w-full h-full p-6 lg:p-10 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">05. Skema Database</span>
                                    <span class="text-slate-500 text-xs font-mono">PostgreSQL Database Schema</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up overflow-y-auto max-h-[85%] pr-2 custom-scrollbar">
                                    <h3 class="text-center font-extrabold text-xs lg:text-sm mb-4 text-indigo-300">Struktur Tabel dan Relasi Database</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                        <!-- users -->
                                        <div class="glass-panel p-3.5 rounded-xl border border-slate-800 text-[10px]">
                                            <div class="font-mono text-indigo-300 font-bold border-b border-slate-800 pb-1.5 mb-2 flex items-center justify-between">
                                                <span>1. users</span>
                                                <span class="text-[8px] text-slate-500 uppercase">Otentikasi</span>
                                            </div>
                                            <ul class="space-y-1 text-slate-400 font-mono text-[9px]">
                                                <li>- id (PK, Serial)</li>
                                                <li>- name (Varchar)</li>
                                                <li>- email (Varchar, Unique)</li>
                                                <li>- password (Varchar)</li>
                                                <li>- role (Enum: HRD / Manager)</li>
                                            </ul>
                                            <p class="text-slate-500 text-[9px] mt-3 leading-tight">Menyimpan akun pengguna web dan tingkatan akses otorisasi.</p>
                                        </div>

                                        <!-- criterias -->
                                        <div class="glass-panel p-3.5 rounded-xl border border-slate-800 text-[10px]">
                                            <div class="font-mono text-indigo-300 font-bold border-b border-slate-800 pb-1.5 mb-2 flex items-center justify-between">
                                                <span>2. criterias</span>
                                                <span class="text-[8px] text-slate-500 uppercase">Data Master</span>
                                            </div>
                                            <ul class="space-y-1 text-slate-400 font-mono text-[9px]">
                                                <li>- id (PK, Serial)</li>
                                                <li>- code (Varchar, Unique)</li>
                                                <li>- criteria_name (Varchar)</li>
                                                <li>- weight (Float)</li>
                                            </ul>
                                            <p class="text-slate-500 text-[9px] mt-3 leading-tight">Menyimpan daftar kriteria kompetensi (C01 s.d C12) dan bobotnya.</p>
                                        </div>

                                        <!-- applicants & scores -->
                                        <div class="glass-panel p-3.5 rounded-xl border border-slate-800 text-[10px]">
                                            <div class="font-mono text-indigo-300 font-bold border-b border-slate-800 pb-1.5 mb-2 flex items-center justify-between">
                                                <span>3. applicant_scores</span>
                                                <span class="text-[8px] text-slate-500 uppercase">Relasi Nilai</span>
                                            </div>
                                            <ul class="space-y-1 text-slate-400 font-mono text-[9px]">
                                                <li>- id (PK, Serial)</li>
                                                <li>- applicant_id (FK)</li>
                                                <li>- criteria_id (FK)</li>
                                                <li>- score_value (Varchar)</li>
                                            </ul>
                                            <p class="text-slate-550 text-[9px] mt-3 leading-tight">Menghubungkan data pelamar dengan nilai kriteria (Hubungan Banyak-ke-Banyak).</p>
                                        </div>

                                        <!-- screening_results -->
                                        <div class="glass-panel p-3.5 rounded-xl border border-slate-800 text-[10px]">
                                            <div class="font-mono text-indigo-300 font-bold border-b border-slate-800 pb-1.5 mb-2 flex items-center justify-between">
                                                <span>4. screening_results</span>
                                                <span class="text-[8px] text-slate-500 uppercase">Hasil Final</span>
                                            </div>
                                            <ul class="space-y-1 text-slate-400 font-mono text-[9px]">
                                                <li>- id (PK, Serial)</li>
                                                <li>- applicant_id (FK)</li>
                                                <li>- final_result (Enum)</li>
                                                <li>- probability_score (Float)</li>
                                                <li>- processed_at (Timestamp)</li>
                                            </ul>
                                            <p class="text-slate-500 text-[9px] mt-3 leading-tight">Menyimpan keputusan layak/tidak layak beserta nilai kepastian peluangnya.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-3">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Skema Tabel PostgreSQL Database</span>
                                </div>
                            </div>

                            <!-- SLIDE 7: DAFTAR VARIABEL DATASET -->
                            <div class="slide w-full h-full p-6 lg:p-10 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">06. Variabel Dataset</span>
                                    <span class="text-slate-500 text-xs font-mono">Daftar Variabel & Terjemahan</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up overflow-y-auto max-h-[80%] custom-scrollbar pr-2">
                                    <h3 class="text-center font-extrabold text-xs lg:text-sm mb-3 text-indigo-300">Variabel Penilaian Kelayakan Calon Karyawan</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-[10px] lg:text-xs">
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">gender</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Jenis Kelamin)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">Laki-laki (L) atau Perempuan (P)</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">ssc_percentage</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Nilai SMP)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">Nilai Rapor/Ijazah SMP (0.00 - 100.00)</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">ssc_board</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Tipe SMP)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">Negeri atau Swasta</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">hsc_percentage</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Nilai SMA/SMK)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">Nilai Rapor/Ijazah SMA/SMK (0.00 - 100.00)</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">hsc_board</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Tipe SMA/SMK)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">Negeri atau Swasta</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">hsc_subject</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Jurusan SMA/SMK)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">Jurusan di SMA/SMK (IPA, IPS, Bahasa)</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">degree_percentage</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(IPK S1)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">IPK Kuliah S1 / Sarjana (0.00 - 4.00)</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">undergrad_degree</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Bidang S1)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">Bidang keilmuan S1 (Sains & Teknologi, Ekonomi & Bisnis, dll)</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">work_experience</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Pengalaman Kerja)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">Pernah bekerja sebelumnya (Ya / Tidak)</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">emp_test_percentage</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Nilai Tes Kerja)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">Skor Ujian Masuk Pekerjaan (0.00 - 100.00)</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">specialisation</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Spesialisasi S2)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">Fokus S2 (Pemasaran & Keuangan / Pemasaran & SDM)</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">mba_percent</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(IPK S2 / MBA)</span>
                                            </div>
                                            <span class="text-slate-500 text-[9px] lg:text-[10px]">IPK Kuliah S2 / MBA (0.00 - 4.00)</span>
                                        </div>
                                        <div class="glass-panel p-2.5 rounded-xl flex justify-between items-center">
                                            <div>
                                                <span class="font-mono text-indigo-300 font-bold">status</span>
                                                <span class="text-slate-400 text-[10px] ml-1">(Status Kelayakan)</span>
                                            </div>
                                            <span class="text-slate-405 text-[9px] lg:text-[10px] font-bold">Kelas Target: Layak / Tidak Layak</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Variabel & Istilah Dataset</span>
                                </div>
                            </div>

                            <!-- SLIDE 8: KETENTUAN PENGELOMPOKAN NILAI KATEGORI -->
                            <div class="slide w-full h-full p-6 lg:p-14 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">07. Pengelompokan Variabel Kontinu</span>
                                    <span class="text-slate-500 text-xs font-mono">Diskretisasi Angka</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up">
                                    <h3 class="text-center font-extrabold text-sm lg:text-base mb-2 text-slate-200">Mengapa Nilai Angka Harus Dikelompokkan?</h3>
                                    <p class="text-slate-405 text-xs text-center mb-6 max-w-2xl mx-auto leading-relaxed">
                                        Metode Naive Bayes memerlukan data kategori (bukan angka pecahan). AI Engine secara otomatis mengonversi angka nilai menjadi 3 kategori penilaian berdasarkan batas berikut (Skor Skala 100 vs IPK):
                                    </p>

                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 text-center">
                                        <!-- Rendah -->
                                        <div class="glass-panel p-5 rounded-2xl border border-red-500/20 hover:border-red-500/30 transition duration-300">
                                            <span class="px-2.5 py-1 bg-red-950/60 text-red-400 border border-red-800/30 text-xs rounded-full font-bold uppercase tracking-wider">Kategori: Rendah</span>
                                            <h4 class="text-xl lg:text-2xl font-black text-slate-200 mt-4 mb-2">&lt; 50.00 / IPK &lt; 2.00</h4>
                                            <p class="text-slate-500 text-[10px] lg:text-xs">
                                                Nilai rapor/tes di bawah 50.00 atau nilai IPK di bawah 2.00 dikategorikan sebagai kurang memadai.
                                            </p>
                                        </div>

                                        <!-- Sedang -->
                                        <div class="glass-panel p-5 rounded-2xl border border-amber-500/20 hover:border-amber-500/30 transition duration-300">
                                            <span class="px-2.5 py-1 bg-amber-950/60 text-amber-450 border border-amber-800/30 text-xs rounded-full font-bold uppercase tracking-wider">Kategori: Sedang</span>
                                            <h4 class="text-xl lg:text-2xl font-black text-slate-200 mt-4 mb-2">50.00 - 75.00 / IPK 2.00 - 3.00</h4>
                                            <p class="text-slate-500 text-[10px] lg:text-xs">
                                                Nilai rapor/tes 50.00 - 75.00 atau nilai IPK 2.00 hingga 3.00 dikategorikan sebagai rata-rata/cukup.
                                            </p>
                                        </div>

                                        <!-- Tinggi -->
                                        <div class="glass-panel p-5 rounded-2xl border border-emerald-500/20 hover:border-emerald-500/30 transition duration-300">
                                            <span class="px-2.5 py-1 bg-emerald-950/60 text-emerald-400 border border-emerald-800/30 text-xs rounded-full font-bold uppercase tracking-wider">Kategori: Tinggi</span>
                                            <h4 class="text-xl lg:text-2xl font-black text-slate-200 mt-4 mb-2">&gt; 75.00 / IPK &gt; 3.00</h4>
                                            <p class="text-slate-500 text-[10px] lg:text-xs">
                                                Nilai rapor/tes di atas 75.00 atau nilai IPK di atas 3.00 dikategorikan sebagai sangat baik/unggul.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Ketentuan Pembagian Kategori Nilai</span>
                                </div>
                            </div>

                            <!-- SLIDE 9: KONSEP MATEMATIKA AI -->
                            <div class="slide w-full h-full p-6 lg:p-14 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">08. Teori Perhitungan AI</span>
                                    <span class="text-slate-500 text-xs font-mono">Teori & Konsep Probabilitas</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up">
                                    <h3 class="text-center font-extrabold text-sm lg:text-base mb-5 text-slate-200">Bagaimana Sistem Memprediksi Kelayakan Pelamar?</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                        <div class="glass-panel p-4 rounded-xl border border-slate-800">
                                            <h4 class="font-extrabold text-xs text-indigo-400 mb-2 uppercase">1. Peluang Awal (Prior)</h4>
                                            <div class="bg-slate-950/60 p-2 rounded font-mono text-[10px] text-pink-400 text-center mb-2">
                                                P(Layak) = Jml_Layak / Total_Pelamar
                                            </div>
                                            <p class="text-slate-400 text-[10px] lg:text-[11px] leading-relaxed">
                                                Menghitung rasio dasar kelas "Layak" vs "Tidak Layak" dari total seluruh data historis pelamar.
                                            </p>
                                        </div>

                                        <div class="glass-panel p-4 rounded-xl border border-slate-800">
                                            <h4 class="font-extrabold text-xs text-indigo-400 mb-2 uppercase">2. Peluang Kriteria (Conditional)</h4>
                                            <div class="bg-slate-950/60 p-2 rounded font-mono text-[10px] text-pink-400 text-center mb-2">
                                                P(Kriteria | Kelas) = Jml_Kriteria / Jml_Kelas
                                            </div>
                                            <p class="text-slate-400 text-[10px] lg:text-[11px] leading-relaxed">
                                                Menghitung kecenderungan nilai kriteria tertentu muncul pada kelas Layak atau Tidak Layak.
                                            </p>
                                        </div>

                                        <div class="glass-panel p-4 rounded-xl border border-slate-800">
                                            <h4 class="font-extrabold text-xs text-indigo-400 mb-2 uppercase">3. Koreksi Laplace (Laplace Smoothing)</h4>
                                            <div class="bg-slate-950/60 p-2 rounded font-mono text-[10px] text-pink-400 text-center mb-2">
                                                P_baru = (Jml_Data + 1) / (Total + V)
                                            </div>
                                            <p class="text-slate-400 text-[10px] lg:text-[11px] leading-relaxed">
                                                Menambahkan angka (+1) pada pembilang agar perhitungan peluang tidak bernilai 0 jika ada kriteria baru yang belum pernah terdata.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Dasar Teori Probabilitas Bayes</span>
                                </div>
                            </div>

                            <!-- SLIDE 10: SIMULASI PERHITUNGAN MANUAL -->
                            <div class="slide w-full h-full p-6 lg:p-10 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">09. Simulasi Perhitungan</span>
                                    <span class="text-slate-500 text-xs font-mono">Contoh Studi Kasus Nyata</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up overflow-y-auto max-h-[85%] pr-2 custom-scrollbar">
                                    <div class="grid grid-cols-1 lg:grid-cols-5 gap-3 items-center">
                                        
                                        <!-- Kasus & Prior (2 Kolom) -->
                                        <div class="lg:col-span-2 space-y-2">
                                            <div class="glass-panel p-3.5 rounded-xl border border-slate-800">
                                                <h4 class="text-xs font-bold text-slate-300 mb-1">Studi Kasus Pelamar Baru:</h4>
                                                <ul class="text-[10px] text-slate-400 space-y-1">
                                                    <li>• Jenis Kelamin: <span class="text-indigo-300">Laki-laki (M)</span></li>
                                                    <li>• Pengalaman Kerja: <span class="text-indigo-300">Ya (Yes)</span></li>
                                                </ul>
                                            </div>
                                            <div class="glass-panel p-3.5 rounded-xl border border-slate-800">
                                                <h4 class="text-xs font-bold text-slate-300 mb-1">Statistik Data Sejarah (Total 100 Pelamar):</h4>
                                                <p class="text-[10px] text-slate-400">
                                                    • Status Layak: <span class="text-emerald-400">60 orang</span><br>
                                                    • Status Tidak Layak: <span class="text-red-400">40 orang</span>
                                                </p>
                                                <div class="mt-2 text-[10px] font-mono text-slate-400 bg-slate-950/50 p-1.5 rounded">
                                                    P(Layak) = 60/100 = 0.6<br>
                                                    P(Tdk_Layak) = 40/100 = 0.4
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Rumus conditional (2 Kolom) -->
                                        <div class="lg:col-span-2 space-y-2">
                                            <div class="glass-panel p-3.5 rounded-xl border border-slate-800">
                                                <h4 class="text-xs font-bold text-slate-300 mb-1.5">Peluang Nilai Kriteria (Conditional):</h4>
                                                <div class="space-y-1 text-[9px] font-mono text-slate-400 bg-slate-950/50 p-2 rounded">
                                                    <!-- Layak -->
                                                    <span class="text-emerald-400 font-bold">Pada Kelompok LAYAK:</span><br>
                                                    - P(Pengalaman=Ya | Layak) = 45/60 = 0.75<br>
                                                    - P(Kelamin=Laki | Layak) = 40/60 = 0.67<br>
                                                    <!-- Tidak Layak -->
                                                    <span class="text-red-400 font-bold">Pada Kelompok TIDAK LAYAK:</span><br>
                                                    - P(Pengalaman=Ya | Tdk) = 10/40 = 0.25<br>
                                                    - P(Kelamin=Laki | Tdk) = 30/40 = 0.75
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Hasil Keputusan (1 Kolom) -->
                                        <div class="glass-panel p-4 rounded-xl border border-indigo-900/50 bg-indigo-950/20 text-center lg:col-span-1">
                                            <h4 class="text-xs font-extrabold text-indigo-400 uppercase mb-2">Hasil Prediksi Akhir</h4>
                                            <div class="space-y-2 text-[9px] font-mono">
                                                <div>
                                                    <span class="text-slate-400">Nilai Layak:</span><br>
                                                    <span class="text-slate-200">0.6 * 0.75 * 0.67 = </span><strong class="text-emerald-400">0.301</strong>
                                                </div>
                                                <div>
                                                    <span class="text-slate-400">Nilai Tidak:</span><br>
                                                    <span class="text-slate-200">0.4 * 0.25 * 0.75 = </span><strong class="text-red-400">0.075</strong>
                                                </div>
                                                <div class="border-t border-slate-800 pt-2 text-[10px]">
                                                    <span class="text-slate-300 font-bold">Persentase Layak:</span><br>
                                                    <span class="text-emerald-400 font-extrabold text-sm">80.1%</span>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-3">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Simulasi Langkah Perhitungan</span>
                                </div>
                            </div>

                            <!-- SLIDE 11: ALUR KERJA LENGKAP SISTEM -->
                            <div class="slide w-full h-full p-6 lg:p-12 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">10. Alur Kerja Lengkap</span>
                                    <span class="text-slate-500 text-xs font-mono">System Workflow</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up">
                                    <h3 class="text-center font-extrabold text-sm lg:text-base mb-6 text-slate-200">Langkah Operasional Kerja Sistem Pakar</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-6 gap-3">
                                        <!-- Step 1 -->
                                        <div class="glass-panel p-3.5 rounded-xl border border-slate-800 text-center">
                                            <span class="w-6 h-6 rounded-full bg-indigo-900 text-indigo-300 flex items-center justify-center font-bold text-xs mx-auto mb-2">1</span>
                                            <h4 class="font-extrabold text-[10px] text-slate-200 mb-1">Masuk Akun</h4>
                                            <p class="text-slate-500 text-[9px] leading-snug">HRD masuk melalui halaman masuk (*login*) untuk memverifikasi hak akses.</p>
                                        </div>

                                        <!-- Step 2 -->
                                        <div class="glass-panel p-3.5 rounded-xl border border-slate-800 text-center">
                                            <span class="w-6 h-6 rounded-full bg-indigo-900 text-indigo-300 flex items-center justify-center font-bold text-xs mx-auto mb-2">2</span>
                                            <h4 class="font-extrabold text-[10px] text-slate-200 mb-1">Atur Kriteria</h4>
                                            <p class="text-slate-500 text-[9px] leading-snug">HRD menyesuaikan bobot kriteria kompetensi (C01 - C12) di menu Kriteria.</p>
                                        </div>

                                        <!-- Step 3 -->
                                        <div class="glass-panel p-3.5 rounded-xl border border-slate-800 text-center">
                                            <span class="w-6 h-6 rounded-full bg-indigo-900 text-indigo-300 flex items-center justify-center font-bold text-xs mx-auto mb-2">3</span>
                                            <h4 class="font-extrabold text-[10px] text-slate-200 mb-1">Unggah Dataset</h4>
                                            <p class="text-slate-500 text-[9px] leading-snug">HRD mengunggah berkas dataset (.csv) sebagai dasar pembelajaran awal AI.</p>
                                        </div>

                                        <!-- Step 4 -->
                                        <div class="glass-panel p-3.5 rounded-xl border border-slate-800 text-center">
                                            <span class="w-6 h-6 rounded-full bg-indigo-900 text-indigo-300 flex items-center justify-center font-bold text-xs mx-auto mb-2">4</span>
                                            <h4 class="font-extrabold text-[10px] text-slate-200 mb-1">Latih AI</h4>
                                            <p class="text-slate-500 text-[9px] leading-snug">Menjalankan tombol *Training* agar AI mempelajari pola kelayakan pelamar.</p>
                                        </div>

                                        <!-- Step 5 -->
                                        <div class="glass-panel p-3.5 rounded-xl border border-slate-800 text-center">
                                            <span class="w-6 h-6 rounded-full bg-indigo-900 text-indigo-300 flex items-center justify-center font-bold text-xs mx-auto mb-2">5</span>
                                            <h4 class="font-extrabold text-[10px] text-slate-200 mb-1">Penyaringan</h4>
                                            <p class="text-slate-500 text-[9px] leading-snug">Mengisi nilai data pelamar (manual/massal) untuk dihitung kelayakannya.</p>
                                        </div>

                                        <!-- Step 6 -->
                                        <div class="glass-panel p-3.5 rounded-xl border border-slate-800 text-center">
                                            <span class="w-6 h-6 rounded-full bg-indigo-900 text-indigo-300 flex items-center justify-center font-bold text-xs mx-auto mb-2">6</span>
                                            <h4 class="font-extrabold text-[10px] text-slate-200 mb-1">Unduh Laporan</h4>
                                            <p class="text-slate-500 text-[9px] leading-snug">Melihat hasil klasifikasi final dan mengunduh laporan ke PDF/Excel.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Alur Operasional Kerja Sistem</span>
                                </div>
                            </div>

                            <!-- SLIDE 12: HUBUNGAN DATA & API -->
                            <div class="slide w-full h-full p-6 lg:p-14 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">11. Hubungan Data & API</span>
                                    <span class="text-slate-500 text-xs font-mono">Mekanisme Pengiriman Data</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up">
                                    <h3 class="text-center font-extrabold text-sm lg:text-base mb-6 text-slate-200">Proses Integrasi Data Sisi Web dan Sisi AI</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                                        <div class="glass-panel p-5 rounded-2xl flex flex-col justify-between border border-slate-800">
                                            <div>
                                                <h4 class="font-extrabold text-xs text-indigo-400 mb-2.5 uppercase tracking-wide">1. Pemicuan Pelatihan (Re-Train Model)</h4>
                                                <p class="text-slate-400 text-[11px] lg:text-xs leading-relaxed">
                                                    Laravel mengambil semua data pelamar historis di database dan mengirimkannya ke FastAPI Python melalui jalur <code class="bg-slate-900 px-1 py-0.5 rounded text-pink-400 font-mono text-[9px]">POST /train</code>. 
                                                    FastAPI akan melatih model baru dan menyimpannya ke berkas <code class="text-indigo-300 font-semibold">model.json</code> untuk memperbarui akurasi.
                                                </p>
                                            </div>
                                        </div>

                                        <div class="glass-panel p-5 rounded-2xl flex flex-col justify-between border border-slate-800">
                                            <div>
                                                <h4 class="font-extrabold text-xs text-indigo-400 mb-2.5 uppercase tracking-wide">2. Penyaringan Pelamar (Screening)</h4>
                                                <p class="text-slate-400 text-[11px] lg:text-xs leading-relaxed">
                                                    Laravel mengirim data kriteria pelamar baru ke FastAPI Python via <code class="bg-slate-900 px-1 py-0.5 rounded text-pink-400 font-mono text-[9px]">POST /predict</code>. 
                                                    FastAPI menghitung probabilitas Bayes, menentukan status kelayakan, dan mengembalikan hasil ke Laravel untuk disimpan ke dalam database.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Integrasi Jalur Data API</span>
                                </div>
                            </div>

                            <!-- SLIDE 13: KEUNGGULAN & KESIMPULAN -->
                            <div class="slide w-full h-full p-6 lg:p-14 flex-col justify-between bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 relative text-white">
                                <div class="flex justify-between items-start z-10">
                                    <span class="text-indigo-400 text-xs font-extrabold uppercase tracking-widest">12. Keunggulan & Kesimpulan</span>
                                    <span class="text-slate-500 text-xs font-mono">Ringkasan Akhir Projek</span>
                                </div>

                                <div class="my-auto z-10 w-full animate-slide-up max-w-5xl mx-auto">
                                    <h3 class="text-lg lg:text-xl font-extrabold mb-5 text-center text-slate-200">Manfaat Utama Penerapan Sistem</h3>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                        <div class="bg-slate-900/60 p-5 rounded-2xl border border-slate-800/80 text-center shadow-md">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-950 text-indigo-400 flex items-center justify-center mx-auto mb-4 border border-indigo-900/40">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                            </div>
                                            <h4 class="font-extrabold text-sm text-slate-200 mb-2">Akurasi Tinggi & Cepat</h4>
                                            <p class="text-slate-400 text-[11px] lg:text-xs leading-relaxed">
                                                Sistem diuji dengan pembagian data (80% Pelatihan, 20% Pengujian) untuk menjamin akurasi tinggi dengan kalkulasi kurang dari 2 detik.
                                            </p>
                                        </div>

                                        <div class="bg-slate-900/60 p-5 rounded-2xl border border-slate-800/80 text-center shadow-md">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-950 text-indigo-400 flex items-center justify-center mx-auto mb-4 border border-indigo-900/40">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H17m0 0V4m0 0L20 8"></path></svg>
                                            </div>
                                            <h4 class="font-extrabold text-sm text-slate-200 mb-2">Melatih AI secara Mandiri</h4>
                                            <p class="text-slate-400 text-[11px] lg:text-xs leading-relaxed">
                                                Mesin AI dapat dilatih ulang kapan saja lewat tombol di halaman Admin apabila perusahaan memiliki data pelamar baru.
                                            </p>
                                        </div>

                                        <div class="bg-slate-900/60 p-5 rounded-2xl border border-slate-800/80 text-center shadow-md">
                                            <div class="w-10 h-10 rounded-xl bg-indigo-950 text-indigo-400 flex items-center justify-center mx-auto mb-4 border border-indigo-900/40">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                            </div>
                                            <h4 class="font-extrabold text-sm text-slate-200 mb-2">Laporan & Grafik Lengkap</h4>
                                            <p class="text-slate-400 text-[11px] lg:text-xs leading-relaxed">
                                                Dilengkapi grafik tren pelamar, penyaringan berdasarkan tanggal, status kelayakan, serta cetak laporan ke format PDF/Excel.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex justify-between items-center text-[10px] text-slate-500 z-10 border-t border-slate-900/80 pt-4">
                                    <span>Sistem Pakar Naive Bayes</span>
                                    <span>Kesimpulan Manfaat Sistem</span>
                                </div>
                            </div>

                        </div>

                        <!-- Panel Kontrol Navigasi Bawah -->
                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-slate-900 px-4">
                            <!-- Kiri: Pengaturan putar otomatis -->
                            <div class="flex items-center space-x-3">
                                <button id="btn-play-pause" class="p-2.5 bg-slate-900 hover:bg-slate-855 text-slate-300 rounded-xl hover:text-white transition duration-150 border border-slate-800 shadow-md" title="Putar Otomatis">
                                    <svg id="svg-play" class="w-4 h-4 text-indigo-400" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M8 5v14l11-7z"></path>
                                    </svg>
                                    <svg id="svg-pause" class="w-4 h-4 hidden text-indigo-400" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"></path>
                                    </svg>
                                </button>
                                
                                <div class="flex items-center space-x-2">
                                    <input type="range" id="autoplay-speed" min="3" max="15" value="5" class="w-16 h-1 bg-slate-800 rounded-lg appearance-none cursor-pointer accent-indigo-500" title="Durasi Slide">
                                    <span id="speed-label" class="text-slate-500 text-[10px] font-mono w-8">5dtk</span>
                                </div>
                            </div>

                            <!-- Tengah: Indikator halaman dan tombol navigasi -->
                            <div class="flex items-center space-x-3">
                                <button onclick="prevSlide()" class="p-2.5 bg-slate-900 hover:bg-slate-855 text-slate-300 hover:text-white rounded-xl transition duration-150 border border-slate-800 shadow-md" title="Slide Sebelumnya">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                    </svg>
                                </button>
                                
                                <span id="slide-indicator" class="text-indigo-400 text-xs font-mono font-bold px-3 py-1.5 bg-slate-900 rounded-xl border border-indigo-950">1 / 13</span>
                                
                                <button onclick="nextSlide()" class="p-2.5 bg-slate-900 hover:bg-slate-855 text-slate-300 hover:text-white rounded-xl transition duration-150 border border-slate-800 shadow-md" title="Slide Selanjutnya">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </button>
                            </div>

                            <!-- Kanan: Layar penuh -->
                            <div class="flex items-center space-x-2">
                                <button id="btn-fullscreen" class="p-2.5 bg-slate-900 hover:bg-slate-855 text-slate-300 hover:text-white rounded-xl transition duration-150 border border-slate-800 shadow-md" title="Layar Penuh (F)">
                                    <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Javascript Presentasi -->
    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const menuItems = document.querySelectorAll('.menu-item');
        const progress = document.getElementById('slide-progress');
        const slideIndicator = document.getElementById('slide-indicator');
        const currentSlideTitle = document.getElementById('current-slide-title');
        
        // Autoplay variables
        let autoplayTimer = null;
        let isPlaying = false;
        const playPauseBtn = document.getElementById('btn-play-pause');
        const playSvg = document.getElementById('svg-play');
        const pauseSvg = document.getElementById('svg-pause');
        const speedRange = document.getElementById('autoplay-speed');
        const speedLabel = document.getElementById('speed-label');

        const slideTitles = [
            "Judul & Ringkasan Projek",
            "Latar Belakang & Masalah Rekrutmen",
            "Arsitektur Aliran Data Utama",
            "Teknologi Sisi Depan (Front-End)",
            "Teknologi Sisi Belakang (Back-End)",
            "Skema Struktur Database (PostgreSQL)",
            "Daftar Variabel Dataset (Kriteria)",
            "Pengelompokan Variabel Angka (Diskretisasi)",
            "Konsep & Perhitungan Rumus AI",
            "Simulasi Perhitungan Naive Bayes",
            "Alur Kerja Lengkap Sistem",
            "Hubungan Data & Integrasi API",
            "Kesimpulan & Keunggulan Sistem"
        ];

        function updateSlideUI() {
            // Update active slide
            slides.forEach((slide, index) => {
                if (index === currentSlide) {
                    slide.classList.add('active');
                } else {
                    slide.classList.remove('active');
                }
            });

            // Update sidebar navigasi active item classes
            menuItems.forEach((item, index) => {
                const badge = item.querySelector('span:first-child');
                if (index === currentSlide) {
                    item.className = "menu-item w-full text-left px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-indigo-400 bg-indigo-950/40 border border-indigo-900/50 shadow-md";
                    if (badge) {
                        badge.className = "w-5 h-5 rounded-full bg-indigo-900 text-indigo-300 flex items-center justify-center font-bold text-[9px] shrink-0";
                    }
                } else {
                    item.className = "menu-item w-full text-left px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-155 flex items-center space-x-3 text-slate-400 hover:text-slate-200 hover:bg-slate-800/50 border border-transparent";
                    if (badge) {
                        badge.className = "w-5 h-5 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center font-bold text-[9px] shrink-0";
                    }
                }
            });

            // Update progress bar
            const progressPercent = ((currentSlide + 1) / slides.length) * 100;
            progress.style.width = `${progressPercent}%`;

            // Update indicators
            slideIndicator.textContent = `${currentSlide + 1} / ${slides.length}`;
            currentSlideTitle.textContent = slideTitles[currentSlide];
        }

        function nextSlide() {
            if (currentSlide < slides.length - 1) {
                currentSlide++;
            } else {
                currentSlide = 0; // Kembali ke slide pertama
            }
            updateSlideUI();
            resetAutoplay();
        }

        function prevSlide() {
            if (currentSlide > 0) {
                currentSlide--;
            } else {
                currentSlide = slides.length - 1; // Kembali ke slide terakhir
            }
            updateSlideUI();
            resetAutoplay();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateSlideUI();
            resetAutoplay();
        }

        // Layar penuh
        const player = document.getElementById('presentation-player');
        const fullscreenBtn = document.getElementById('btn-fullscreen');
        const fullscreenTopBtn = document.getElementById('btn-fullscreen-top');

        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                if (player.requestFullscreen) {
                    player.requestFullscreen();
                } else if (player.webkitRequestFullscreen) { /* Safari */
                    player.webkitRequestFullscreen();
                } else if (player.msRequestFullscreen) { /* IE11 */
                    player.msRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        }

        fullscreenBtn.addEventListener('click', toggleFullscreen);
        fullscreenTopBtn.addEventListener('click', toggleFullscreen);

        // Putar Otomatis
        function startAutoplay() {
            isPlaying = true;
            playSvg.classList.add('hidden');
            pauseSvg.classList.remove('hidden');
            
            const speed = parseInt(speedRange.value) * 1000;
            autoplayTimer = setInterval(() => {
                nextSlide();
            }, speed);
        }

        function pauseAutoplay() {
            isPlaying = false;
            playSvg.classList.remove('hidden');
            pauseSvg.classList.add('hidden');
            if (autoplayTimer) {
                clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
        }

        function resetAutoplay() {
            if (isPlaying) {
                pauseAutoplay();
                startAutoplay();
            }
        }

        playPauseBtn.addEventListener('click', () => {
            if (isPlaying) {
                pauseAutoplay();
            } else {
                startAutoplay();
            }
        });

        speedRange.addEventListener('input', (e) => {
            speedLabel.textContent = `${e.target.value}dtk`;
            resetAutoplay();
        });

        // Pintasan Keyboard
        document.addEventListener('keydown', (e) => {
            // Abaikan input form
            if (document.activeElement.tagName === 'INPUT' || document.activeElement.tagName === 'TEXTAREA') {
                return;
            }

            if (e.key === 'ArrowRight' || e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                nextSlide();
            } else if (e.key === 'ArrowLeft' || e.key === 'Backspace') {
                e.preventDefault();
                prevSlide();
            } else if (e.key === 'f' || e.key === 'F') {
                toggleFullscreen();
            } else if (e.key === 'Home') {
                e.preventDefault();
                goToSlide(0);
            } else if (e.key === 'End') {
                e.preventDefault();
                goToSlide(slides.length - 1);
            }
        });

        // Inisialisasi awal
        updateSlideUI();
    </script>
</x-app-layout>
