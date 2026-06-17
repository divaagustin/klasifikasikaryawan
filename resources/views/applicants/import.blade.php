<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Impor Massal Calon Karyawan (CSV)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('error'))
                <div class="bg-rose-500/10 border border-rose-500 text-rose-600 dark:text-rose-400 p-4 rounded-lg flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6 space-y-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Panduan Impor Data CSV</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Anda dapat mengimpor banyak data calon karyawan sekaligus menggunakan file CSV. Ikuti format di bawah ini agar proses pengimporan berjalan lancar.</p>
                </div>

                <!-- Format Table Info -->
                <div class="p-4 bg-gray-50 dark:bg-gray-950/40 rounded-xl space-y-3">
                    <h4 class="text-xs font-bold text-gray-600 dark:text-gray-400 uppercase">Struktur Kolom CSV & Delimiter</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400">File CSV harus dipisahkan oleh tanda **titik koma (`;`)** dengan baris pertama sebagai header berisi kolom-kolom berikut:</p>
                    <code class="block bg-gray-200 dark:bg-gray-900 text-indigo-600 dark:text-indigo-400 p-3 rounded-lg text-xs break-all leading-relaxed select-all">
                        gender;ssc_percentage;ssc_board;hsc_percentage;hsc_board;hsc_subject;degree_percentage;undergrad_degree;work_experience;emp_test_percentage;specialisation;mba_percent;status
                    </code>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-gray-500 dark:text-gray-400 mt-2">
                        <ul class="list-disc list-inside space-y-1">
                            <li><strong>gender</strong> (Jenis Kelamin): L (Laki-laki) / P (Perempuan)</li>
                            <li><strong>ssc_percentage</strong> (Nilai SMP): 0.0 - 100.0</li>
                            <li><strong>ssc_board</strong> (Tipe Sekolah SMP): Negeri / Swasta</li>
                            <li><strong>hsc_percentage</strong> (Nilai SMA/SMK): 0.0 - 100.0</li>
                            <li><strong>hsc_board</strong> (Tipe Sekolah SMA/SMK): Negeri / Swasta</li>
                            <li><strong>hsc_subject</strong> (Jurusan SMA/SMK): IPA / IPS / Bahasa</li>
                        </ul>
                        <ul class="list-disc list-inside space-y-1">
                            <li><strong>degree_percentage</strong> (IPK Kuliah S1): 0.00 - 4.00</li>
                            <li><strong>undergrad_degree</strong> (Bidang Studi S1): Sains & Teknologi / Ekonomi & Bisnis / Lainnya</li>
                            <li><strong>work_experience</strong> (Pengalaman Kerja): Ya / Tidak</li>
                            <li><strong>emp_test_percentage</strong> (Nilai Tes Kerja): 0.0 - 100.0</li>
                            <li><strong>specialisation</strong> (Spesialisasi S2): Pemasaran & Keuangan / Pemasaran & SDM</li>
                            <li><strong>mba_percent</strong> (IPK S2 / MBA): 0.00 - 4.00</li>
                            <li><strong>status</strong> (Status Kelayakan): Layak / Tidak Layak [Opsional]</li>
                        </ul>
                    </div>
                </div>

                <!-- Form Upload -->
                <form action="{{ route('applicants.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div>
                        <label for="csv_file" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Pilih Berkas CSV</label>
                        <input type="file" name="csv_file" id="csv_file" required accept=".csv" class="mt-2 block w-full text-sm text-gray-500 dark:text-gray-400
                            file:mr-4 file:py-2.5 file:px-4
                            file:rounded-lg file:border-0
                            file:text-sm file:font-semibold
                            file:bg-indigo-50 file:text-indigo-600
                            hover:file:bg-indigo-100
                            dark:file:bg-indigo-950/40 dark:file:text-indigo-400
                            border border-gray-300 dark:border-gray-700 rounded-lg p-2 bg-gray-50 dark:bg-gray-900 cursor-pointer">
                        @error('csv_file') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-700">
                        <span class="text-xs text-gray-500 dark:text-gray-400">Pastikan ukuran file di bawah 5MB.</span>
                        <div class="flex gap-3">
                            <a href="{{ route('applicants.index') }}" class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-semibold py-2 px-5 rounded-lg text-sm transition duration-150">
                                Batal
                            </a>
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-5 rounded-lg text-sm shadow-md hover:shadow-lg transition duration-150">
                                Mulai Impor Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
