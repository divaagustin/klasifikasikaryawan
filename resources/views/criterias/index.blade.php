<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Kriteria Kompetensi & Diskritisasi') }}
        </h2>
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Criteria List (2/3 width) -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Daftar Kriteria Kompetensi</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Terdapat 12 kriteria/fitur penentu yang dilatih berdasarkan dataset Job Placement.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-300">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Kode</th>
                                    <th scope="col" class="px-6 py-3">Nama Kriteria</th>
                                    <th scope="col" class="px-6 py-3 w-1/4">Bobot (Prioritas)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($criterias as $criteria)
                                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-900/50">
                                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">{{ $criteria->code }}</td>
                                        <td class="px-6 py-4 text-gray-700 dark:text-gray-300">
                                            {{ $criteria->criteria_name }}
                                            @if (in_array($criteria->code, ['C02', 'C04', 'C07', 'C10', 'C12']))
                                                <span class="ml-1 text-xs text-indigo-500 font-semibold">(Numerik Kontinu)</span>
                                            @else
                                                <span class="ml-1 text-xs text-emerald-500 font-semibold">(Kategorikal)</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            @if (Auth::user()->role === 'admin_hrd')
                                                <form action="{{ route('criterias.update', $criteria) }}" method="POST" class="flex items-center gap-2">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="weight" step="0.1" value="{{ $criteria->weight }}" class="w-20 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-2 py-1 text-sm text-center">
                                                    <button type="submit" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 text-xs font-semibold">Simpan</button>
                                                </form>
                                            @else
                                                <span class="font-medium text-gray-900 dark:text-white">{{ $criteria->weight }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Discretization Rules (1/3 width) -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Aturan Diskritisasi</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Untuk kriteria bertipe numerik kontinu, AI Engine secara otomatis mengelompokkan nilai angka menjadi kategori berikut:</p>
                    </div>

                    <div class="space-y-4">
                        <div class="p-4 bg-rose-500/10 border border-rose-500/30 rounded-xl">
                            <span class="inline-flex items-center px-2 py-1 text-xs font-semibold text-rose-800 bg-rose-100 dark:bg-rose-900 dark:text-rose-300 rounded-md">Rendah</span>
                            <p class="text-sm text-gray-700 dark:text-gray-300 mt-2 font-medium">Nilai kurang dari 50.0% (&lt; 50)</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Mengindikasikan skor kompetensi awal yang memerlukan evaluasi ketat.</p>
                        </div>
 
                        <div class="p-4 bg-amber-500/10 border border-amber-500/30 rounded-xl">
                            <span class="inline-flex items-center px-2 py-1 text-xs font-semibold text-amber-800 bg-amber-100 dark:bg-amber-900 dark:text-amber-300 rounded-md">Sedang</span>
                            <p class="text-sm text-gray-700 dark:text-gray-300 mt-2 font-medium">Nilai antara 50.0% sampai 75.0% (50 - 75)</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Mengindikasikan performa standar kompetensi pelamar.</p>
                        </div>
 
                        <div class="p-4 bg-emerald-500/10 border border-emerald-500/30 rounded-xl">
                            <span class="inline-flex items-center px-2 py-1 text-xs font-semibold text-emerald-800 bg-emerald-100 dark:bg-emerald-900 dark:text-emerald-300 rounded-md">Tinggi</span>
                            <p class="text-sm text-gray-700 dark:text-gray-300 mt-2 font-medium">Nilai lebih dari 75.0% (&gt; 75)</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Mengindikasikan keunggulan kompetensi di kriteria tersebut.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
