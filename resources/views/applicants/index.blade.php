<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center flex-wrap gap-4">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Daftar Calon Karyawan') }}
            </h2>
            <div class="flex items-center gap-2 flex-wrap">
                @if (Auth::user()->role === 'admin_hrd')
                    <a href="{{ route('applicants.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 text-sm flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Pelamar
                    </a>
                    <a href="{{ route('applicants.import') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 text-sm flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        Impor CSV
                    </a>
                    <form action="{{ route('applicants.bulk-screen') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 text-sm flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            Screening Massal
                        </button>
                    </form>
                    <form action="{{ route('applicants.delete-all') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus SEMUA data calon karyawan? Tindakan ini tidak dapat dibatalkan.');">
                        @csrf
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white font-semibold py-2 px-4 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 text-sm flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus Semua Pelamar
                        </button>
                    </form>
                @endif
                <a href="{{ route('applicants.export') }}" class="bg-gray-100 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 text-gray-700 hover:bg-gray-200 font-semibold py-2 px-4 rounded-lg text-sm flex items-center gap-1.5 transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Ekspor CSV
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-emerald-500/10 border border-emerald-500 text-emerald-600 dark:text-emerald-400 p-4 rounded-lg flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('info'))
                <div class="bg-blue-500/10 border border-blue-500 text-blue-600 dark:text-blue-400 p-4 rounded-lg flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <!-- Search & Filters -->
            <div class="bg-white dark:bg-gray-800 shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6">
                <form method="GET" action="{{ route('applicants.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Search input -->
                    <div>
                        <label for="search" class="block text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">Cari Pelamar</label>
                        <input type="text" name="search" id="search" value="{{ $search }}" placeholder="Nama / No. Registrasi..." class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label for="status" class="block text-xs font-semibold text-gray-500 uppercase dark:text-gray-400">Status Klasifikasi</label>
                        <select name="status" id="status" class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                            <option value="">Semua Status</option>
                            <option value="Layak" {{ $status === 'Layak' ? 'selected' : '' }}>Layak (Direkomendasikan)</option>
                            <option value="Tidak Layak" {{ $status === 'Tidak Layak' ? 'selected' : '' }}>Tidak Layak</option>
                            <option value="unscreened" {{ $status === 'unscreened' ? 'selected' : '' }}>Belum Discreening</option>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-end gap-2">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-sm w-full md:w-auto h-10 flex items-center justify-center gap-1 transition duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('applicants.index') }}" class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 font-semibold py-2 px-4 rounded-lg text-sm w-full md:w-auto h-10 flex items-center justify-center transition duration-150">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Applicants Table -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-300">
                            <tr>
                                <th scope="col" class="px-6 py-3">No. Registrasi</th>
                                <th scope="col" class="px-6 py-3">Nama</th>
                                <th scope="col" class="px-6 py-3">Email</th>
                                <th scope="col" class="px-6 py-3">Telepon</th>
                                <th scope="col" class="px-6 py-3 text-center">Hasil Klasifikasi</th>
                                <th scope="col" class="px-6 py-3 text-center">Probabilitas</th>
                                <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($applicants as $app)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-900/50">
                                    <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">{{ $app->registration_number }}</td>
                                    <td class="px-6 py-4 text-gray-700 dark:text-gray-300">{{ $app->name }}</td>
                                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400 text-xs">{{ $app->email ?? '-' }}</td>
                                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400 text-xs">{{ $app->phone ?? '-' }}</td>
                                    <td class="px-6 py-4 text-center">
                                        @if ($app->screeningResult)
                                            @if ($app->screeningResult->final_result === 'Layak')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                                                    Layak
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800 dark:bg-rose-950 dark:text-rose-300">
                                                    Tidak Layak
                                                </span>
                                            @endif
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-400">
                                                Belum Discreening
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center font-semibold text-gray-900 dark:text-white text-xs">
                                        {{ $app->screeningResult ? round($app->screeningResult->probability_score * 100, 1) . '%' : '-' }}
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-3">
                                            <a href="{{ route('applicants.show', $app) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 font-medium">
                                                Detail
                                            </a>
                                            
                                            @if (Auth::user()->role === 'admin_hrd')
                                                @if (!$app->screeningResult)
                                                    <a href="{{ route('applicants.screening', $app) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 font-semibold">
                                                        Screening
                                                    </a>
                                                @endif

                                                <form action="{{ route('applicants.destroy', $app) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pelamar ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-rose-600 hover:text-rose-900 dark:text-rose-400 dark:hover:text-rose-300 font-medium">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400 font-medium">
                                        Tidak ada data calon karyawan ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination links -->
                <div class="p-6 border-t border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800">
                    {{ $applicants->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
