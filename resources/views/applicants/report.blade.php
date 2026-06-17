<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center print:hidden">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Laporan Penyaringan Kelayakan') }}
            </h2>
            <div class="flex items-center gap-2">
                <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 text-sm flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-5a2 2 0 00-2-2H5a2 2 0 00-2 2v5a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Laporan / Simpan PDF
                </button>
                <a href="{{ route('applicants.export') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 text-sm flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Unduh Format Excel (CSV)
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8 print:py-0 print:px-0">
            
            <!-- Printable Header (Visible only on print) -->
            <div class="hidden print:block text-center space-y-2 mb-8">
                <h1 class="text-2xl font-bold text-gray-950 uppercase">Laporan Hasil Penyaringan Kelayakan Calon Karyawan</h1>
                <p class="text-sm text-gray-600">Metode Naive Bayes Classifier - Sistem Pakar Penyaringan</p>
                <p class="text-xs text-gray-400">Dicetak pada: {{ now()->format('d F Y, H:i') }}</p>
                <hr class="border-gray-800 my-4">
            </div>

            <!-- Report Summary -->
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 print:border-none print:shadow-none print:p-0">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 print:text-base print:mb-4">Ringkasan Statistik Rekomendasi</h3>
                <div class="grid grid-cols-3 gap-6 text-center print:gap-4">
                    <div class="p-4 bg-gray-50 dark:bg-gray-900/30 rounded-xl print:bg-white print:border print:border-gray-300">
                        <p class="text-xs font-semibold text-gray-500 uppercase">Total Pelamar</p>
                        <p class="text-2xl font-bold text-gray-950 dark:text-white mt-1">{{ count($applicants) }}</p>
                    </div>
                    <div class="p-4 bg-emerald-50 dark:bg-emerald-950/20 rounded-xl print:bg-white print:border print:border-emerald-300">
                        <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 uppercase">Layak</p>
                        <p class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">
                            {{ $placedCount }}
                            @if(count($applicants) > 0)
                                <span class="text-xs text-gray-500">({{ round(($placedCount / count($applicants)) * 100, 1) }}%)</span>
                            @endif
                        </p>
                    </div>
                    <div class="p-4 bg-rose-50 dark:bg-rose-950/20 rounded-xl print:bg-white print:border print:border-rose-300">
                        <p class="text-xs font-semibold text-rose-600 dark:text-rose-400 uppercase">Tidak Layak</p>
                        <p class="text-2xl font-bold text-rose-600 dark:text-rose-400 mt-1">
                            {{ $notPlacedCount }}
                            @if(count($applicants) > 0)
                                <span class="text-xs text-gray-500">({{ round(($notPlacedCount / count($applicants)) * 100, 1) }}%)</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Full Report Table -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 print:border-none print:shadow-none print:rounded-none">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left text-gray-500 dark:text-gray-400 print:text-black">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-300 print:bg-white print:border-b print:border-gray-400 print:text-black">
                            <tr>
                                <th scope="col" class="px-4 py-3">No. Reg</th>
                                <th scope="col" class="px-4 py-3">Nama</th>
                                <th scope="col" class="px-4 py-3 text-center">Gender</th>
                                <th scope="col" class="px-4 py-3 text-center">Nilai SMP</th>
                                <th scope="col" class="px-4 py-3 text-center">Nilai SMA/SMK</th>
                                <th scope="col" class="px-4 py-3 text-center">IPK S1</th>
                                <th scope="col" class="px-4 py-3 text-center">Nilai Tes Kerja</th>
                                <th scope="col" class="px-4 py-3 text-center">IPK S2</th>
                                <th scope="col" class="px-4 py-3 text-center">Status</th>
                                <th scope="col" class="px-4 py-3 text-right">Probabilitas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($applicants as $app)
                                @php
                                    $scores = $app->scores->pluck('score_value', 'criteria.code')->toArray();
                                @endphp
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-900/50 print:bg-white print:text-black print:border-b print:border-gray-200">
                                    <td class="px-4 py-3 font-semibold text-gray-900 dark:text-white print:text-black">{{ $app->registration_number }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-200 print:text-black">{{ $app->name }}</td>
                                    <td class="px-4 py-3 text-center">{{ $scores['C01'] ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center">{{ $scores['C02'] ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center">{{ $scores['C04'] ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center">{{ $scores['C07'] ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center">{{ $scores['C10'] ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center">{{ $scores['C12'] ?? '-' }}</td>
                                    <td class="px-4 py-3 text-center font-semibold">
                                        @if ($app->screeningResult)
                                            @if ($app->screeningResult->final_result === 'Layak')
                                                <span class="text-emerald-600 print:text-emerald-700">Layak</span>
                                            @else
                                                <span class="text-rose-600 print:text-rose-700">Tidak Layak</span>
                                            @endif
                                        @else
                                            <span class="text-gray-400">Belum Discreening</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold">
                                        {{ $app->screeningResult ? round($app->screeningResult->probability_score * 100, 1) . '%' : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-10 text-center text-gray-500 dark:text-gray-400">
                                        Tidak ada data pelamar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
