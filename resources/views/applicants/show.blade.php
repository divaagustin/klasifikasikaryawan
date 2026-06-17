<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Detail Calon Karyawan') }}
            </h2>
            <a href="{{ route('applicants.index') }}" class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-semibold py-2 px-4 rounded-lg text-sm transition-all duration-200">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Candidate profile & Screening result (1/3 width) -->
                <div class="space-y-6">
                    <!-- Profile Card -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 space-y-4">
                        <div class="text-center pb-4 border-b border-gray-100 dark:border-gray-700">
                            <div class="w-20 h-20 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 rounded-full flex items-center justify-center mx-auto text-2xl font-bold">
                                {{ substr($applicant->name, 10, 2) ?: Str::upper(substr($applicant->name, 0, 2)) }}
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white mt-3">{{ $applicant->name }}</h3>
                            <span class="text-xs text-gray-500 dark:text-gray-400 font-medium">{{ $applicant->registration_number }}</span>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Email</span>
                                <p class="text-gray-700 dark:text-gray-300 font-medium mt-0.5">{{ $applicant->email ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">No. Telepon</span>
                                <p class="text-gray-700 dark:text-gray-300 font-medium mt-0.5">{{ $applicant->phone ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Dibuat Pada</span>
                                <p class="text-gray-700 dark:text-gray-300 font-medium mt-0.5">{{ $applicant->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Screening Result Card -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6">
                        <h4 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-4">Hasil Penyaringan</h4>
                        
                        @if ($applicant->screeningResult)
                            <div class="space-y-4 text-center">
                                @if ($applicant->screeningResult->final_result === 'Layak')
                                    <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-600 dark:text-emerald-400 rounded-xl">
                                        <span class="text-xs font-semibold uppercase tracking-wider">Keputusan Akhir</span>
                                        <p class="text-2xl font-bold mt-2">Layak</p>
                                    </div>
                                @else
                                    <div class="p-4 bg-rose-500/10 border border-rose-500/30 text-rose-600 dark:text-rose-400 rounded-xl">
                                        <span class="text-xs font-semibold uppercase tracking-wider">Keputusan Akhir</span>
                                        <p class="text-2xl font-bold mt-2">Tidak Layak</p>
                                    </div>
                                @endif

                                <div class="p-3 bg-gray-50 dark:bg-gray-950/30 rounded-xl">
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Probabilitas Keputusan</span>
                                    <p class="text-xl font-bold text-gray-900 dark:text-white mt-1">{{ round($applicant->screeningResult->probability_score * 100, 1) }}%</p>
                                </div>
                                <span class="text-xs text-gray-500 dark:text-gray-400 block">Dievaluasi: {{ $applicant->screeningResult->processed_at ? $applicant->screeningResult->processed_at->format('d M Y, H:i') : '-' }}</span>
                            </div>
                        @else
                            <div class="text-center py-4 space-y-4">
                                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">Pelamar ini belum melalui proses penyaringan Naive Bayes.</p>
                                @if (Auth::user()->role === 'admin_hrd')
                                    <a href="{{ route('applicants.screening', $applicant) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-xs shadow-sm hover:shadow-md transition-all duration-200 w-full inline-block">
                                        Jalankan Screening
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Criteria & Scores Table (2/3 width) -->
                <div class="md:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Rincian Skor Kriteria Kompetensi</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Daftar nilai kompetensi pelamar berdasarkan 12 kriteria penilaian.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-300">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Kode</th>
                                    <th scope="col" class="px-6 py-3">Nama Kriteria</th>
                                    <th scope="col" class="px-6 py-3 text-right">Nilai / Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($applicant->scores as $score)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-900/50">
                                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">{{ $score->criteria->code }}</td>
                                        <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $score->criteria->criteria_name }}</td>
                                        <td class="px-6 py-4 text-right font-bold text-gray-950 dark:text-white">
                                            {{ $score->score_value }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
