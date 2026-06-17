<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Screening Kelayakan Pelamar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 space-y-6">
                <!-- Header -->
                <div class="flex items-center gap-4 justify-between border-b border-gray-100 dark:border-gray-700 pb-4">
                    <div>
                        <span class="text-xs font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">Langkah Evaluasi Klasifikasi</span>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mt-1">Evaluasi Pelamar: {{ $applicant->name }}</h3>
                    </div>
                    <span class="text-xs font-medium bg-gray-100 text-gray-700 dark:bg-gray-900 dark:text-gray-300 px-3 py-1 rounded-full">{{ $applicant->registration_number }}</span>
                </div>

                <!-- Explanation -->
                <div class="p-4 bg-indigo-50 dark:bg-indigo-950/40 rounded-xl border border-indigo-100 dark:border-indigo-900/50 flex gap-4 items-start">
                    <div class="p-2 bg-indigo-500 text-white rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-gray-800 dark:text-gray-200">Bagaimana Cara Kerja Naive Bayes?</h4>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1 leading-relaxed">
                            Ketika Anda menekan tombol "Jalankan Klasifikasi Bayes", sistem akan mengirimkan 12 data kompetensi pelamar ini ke Mesin AI Python. 
                            Mesin AI akan melakukan pengelompokan nilai angka (Nilai SMP, Nilai SMA, Nilai Kuliah/S1, dll.) ke kategori (Rendah, Sedang, Tinggi) dan menghitung 
                            probabilitas kelayakan **"Layak"** vs **"Tidak Layak"** menggunakan rumus Naive Bayes yang telah dilatih. Hasil peluang tertinggi 
                            akan disimpan sebagai keputusan kelayakan akhir.
                        </p>
                    </div>
                </div>

                <!-- Applicant Data Grid -->
                <div>
                    <h4 class="text-sm font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-4">Profil & 12 Nilai Kriteria</h4>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6 bg-gray-50 dark:bg-gray-950/30 p-6 rounded-xl border border-gray-100 dark:border-gray-800">
                        <div>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Nama Pelamar</span>
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200 mt-1">{{ $applicant->name }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Email</span>
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200 mt-1">{{ $applicant->email ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="text-xs text-gray-500 dark:text-gray-400">No. Telepon</span>
                            <p class="text-sm font-medium text-gray-800 dark:text-gray-200 mt-1">{{ $applicant->phone ?? '-' }}</p>
                        </div>

                        <!-- 12 criteria scores -->
                        @foreach ($applicant->scores as $score)
                            <div class="border-t border-gray-200/50 dark:border-gray-800/50 pt-3">
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $score->criteria->criteria_name }} ({{ $score->criteria->code }})</span>
                                <p class="text-sm font-bold text-gray-800 dark:text-gray-200 mt-1">
                                    {{ $score->score_value }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Action buttons -->
                <div class="flex justify-end gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                    <a href="{{ route('applicants.index') }}" class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-semibold py-2.5 px-6 rounded-lg text-sm transition-all duration-200">
                        Batal
                    </a>
                    <form action="{{ route('applicants.screening.store', $applicant) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-lg text-sm shadow-md hover:shadow-lg transition-all duration-200 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            Jalankan Klasifikasi Bayes
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
