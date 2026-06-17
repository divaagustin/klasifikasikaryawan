<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            @if (Auth::user()->role === 'admin_hrd')
                <form action="{{ route('applicants.train') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 8H18.5" />
                        </svg>
                        Latih Ulang Model AI (Naive Bayes)
                    </button>
                </form>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500 text-emerald-600 dark:text-emerald-400 p-4 rounded-lg flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-rose-500/10 border border-rose-500 text-rose-600 dark:text-rose-400 p-4 rounded-lg flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Main Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Applicants -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Pelamar</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalApplicants }}</p>
                    </div>
                    <div class="p-3 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>

                <!-- Total Screened -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Sudah Discreening</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ $totalScreened }}</p>
                    </div>
                    <div class="p-3 bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>

                <!-- Placed (Layak) -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Direkomendasikan (Layak)</p>
                        <p class="text-3xl font-bold text-emerald-600 dark:text-emerald-400 mt-2">{{ $placedCount }} <span class="text-sm text-gray-500 dark:text-gray-400">({{ $placedPercentage }}%)</span></p>
                    </div>
                    <div class="p-3 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </div>
                </div>

                <!-- Not Placed (Tidak Layak) -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tidak Direkomendasikan (Tidak Layak)</p>
                        <p class="text-3xl font-bold text-rose-600 dark:text-rose-400 mt-2">{{ $notPlacedCount }} <span class="text-sm text-gray-500 dark:text-gray-400">({{ $notPlacedPercentage }}%)</span></p>
                    </div>
                    <div class="p-3 bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Model Status and Performance Metrics -->
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Status & Kinerja Model Naive Bayes</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="border-b md:border-b-0 md:border-r border-gray-100 dark:border-gray-700 pb-4 md:pb-0 md:pr-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Status Mesin AI (Python)</p>
                        @if (($modelStatus['status'] ?? 'offline') === 'online')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 mt-2 text-xs font-semibold text-emerald-800 bg-emerald-100 rounded-full dark:bg-emerald-900/30 dark:text-emerald-400">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Online
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 mt-2 text-xs font-semibold text-rose-800 bg-rose-100 rounded-full dark:bg-rose-900/30 dark:text-rose-400">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span> Offline
                            </span>
                        @endif
                    </div>
                    <div class="border-b md:border-b-0 md:border-r border-gray-100 dark:border-gray-700 pb-4 md:pb-0 md:pr-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Akurasi Pengujian (Uji)</p>
                        <p class="text-2xl font-bold mt-2 text-indigo-600 dark:text-indigo-400">
                            {{ isset($modelStatus['metrics']['test_accuracy']) ? ($modelStatus['metrics']['test_accuracy'] * 100) . '%' : 'N/A' }}
                        </p>
                    </div>
                    <div class="border-b md:border-b-0 md:border-r border-gray-100 dark:border-gray-700 pb-4 md:pb-0 md:pr-6">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Akurasi Pelatihan (Latih)</p>
                        <p class="text-2xl font-bold mt-2 text-gray-900 dark:text-white">
                            {{ isset($modelStatus['metrics']['train_accuracy']) ? ($modelStatus['metrics']['train_accuracy'] * 100) . '%' : 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Sampel Data</p>
                        <p class="text-2xl font-bold mt-2 text-gray-900 dark:text-white">
                            {{ $modelStatus['metrics']['total_samples'] ?? 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Visual Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Placed Ratio and Specialisation -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 space-y-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Rasio Kelulusan & Distribusi Karyawan</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="h-64 flex flex-col items-center justify-center">
                            <canvas id="ratioChart"></canvas>
                        </div>
                        <div class="h-64 flex flex-col items-center justify-center">
                            <canvas id="specialisationChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Gender and Work Experience -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 space-y-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Profil Pelamar (Gender & Pengalaman Kerja)</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="h-64 flex flex-col items-center justify-center">
                            <canvas id="genderChart"></canvas>
                        </div>
                        <div class="h-64 flex flex-col items-center justify-center">
                            <canvas id="workExpChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Average Technical Scores -->
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Rata-Rata Skor / Nilai Kriteria Utama</h3>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-900/30 rounded-xl">
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider font-semibold">Nilai Rata-rata SMP</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-gray-200 mt-2">{{ $avgScores['ssc'] }}</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-900/30 rounded-xl">
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider font-semibold">Nilai Rata-rata SMA/SMK</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-gray-200 mt-2">{{ $avgScores['hsc'] }}</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-900/30 rounded-xl">
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider font-semibold">IPK Rata-rata S1</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-gray-200 mt-2">{{ $avgScores['degree'] }}</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-900/30 rounded-xl">
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider font-semibold">Tes Kesiapan Kerja</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-gray-200 mt-2">{{ $avgScores['emp'] }}</p>
                    </div>
                    <div class="text-center p-4 bg-gray-50 dark:bg-gray-900/30 rounded-xl">
                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider font-semibold">IPK Rata-rata S2 / MBA</p>
                        <p class="text-2xl font-bold text-gray-800 dark:text-gray-200 mt-2">{{ $avgScores['mba'] }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Inject Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ratio Chart (Placed vs Not Placed)
            new Chart(document.getElementById('ratioChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Layak', 'Tidak Layak'],
                    datasets: [{
                        data: [{{ $placedCount }}, {{ $notPlacedCount }}],
                        backgroundColor: ['#10b981', '#f43f5e'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        title: { display: true, text: 'Rekomendasi Penempatan' }
                    }
                }
            });
 
            // Specialisation Chart
            new Chart(document.getElementById('specialisationChart'), {
                type: 'pie',
                data: {
                    labels: ['Pemasaran & Keuangan', 'Pemasaran & SDM'],
                    datasets: [{
                        data: [{{ $specialisationDist['Mkt_Fin'] }}, {{ $specialisationDist['Mkt_HR'] }}],
                        backgroundColor: ['#6366f1', '#a855f7'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        title: { display: true, text: 'Distribusi Spesialisasi' }
                    }
                }
            });

            // Gender Distribution
            new Chart(document.getElementById('genderChart'), {
                type: 'bar',
                data: {
                    labels: ['Laki-Laki', 'Perempuan'],
                    datasets: [{
                        label: 'Jumlah Pelamar',
                        data: [{{ $genderDist['Male'] }}, {{ $genderDist['Female'] }}],
                        backgroundColor: ['#3b82f6', '#ec4899'],
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        title: { display: true, text: 'Distribusi Gender' }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });

            // Work Experience Chart
            new Chart(document.getElementById('workExpChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Berpengalaman', 'Tidak Berpengalaman'],
                    datasets: [{
                        data: [{{ $workExpDist['Yes'] }}, {{ $workExpDist['No'] }}],
                        backgroundColor: ['#059669', '#cbd5e1'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' },
                        title: { display: true, text: 'Pengalaman Kerja' }
                    }
                }
            });
        });
    </script>
</x-app-layout>
