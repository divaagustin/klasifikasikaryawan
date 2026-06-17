<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Tambah Calon Karyawan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-100 dark:border-gray-700 p-6">
                
                <form action="{{ route('applicants.store') }}" method="POST" class="space-y-8">
                    @csrf

                    <!-- Section 1: Profil Pelamar -->
                    <div class="space-y-4">
                        <h3 class="text-md font-bold uppercase tracking-wider text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-2">Profil Calon Karyawan</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                                <input type="text" name="name" id="name" required class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                @error('name') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">Alamat Email</label>
                                <input type="email" name="email" id="email" class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                @error('email') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">No. Telepon / WhatsApp</label>
                                <input type="text" name="phone" id="phone" class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                @error('phone') <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Nilai Kriteria Screening -->
                    <div class="space-y-4">
                        <h3 class="text-md font-bold uppercase tracking-wider text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-2">Kriteria Kompetensi Penyaringan</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            @foreach ($criterias as $criteria)
                                <div>
                                    <label for="criteria_{{ $criteria->id }}" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        {{ $criteria->criteria_name }} ({{ $criteria->code }})
                                    </label>
                                    
                                    @if ($criteria->code === 'C01')
                                        <!-- Gender -->
                                        <select name="scores[{{ $criteria->id }}]" id="criteria_{{ $criteria->id }}" required class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                            <option value="">-- Pilih Gender --</option>
                                            <option value="L">Laki-Laki (L)</option>
                                            <option value="P">Perempuan (P)</option>
                                        </select>

                                    @elseif ($criteria->code === 'C03' || $criteria->code === 'C05')
                                        <!-- SSC Board, HSC Board -->
                                        <select name="scores[{{ $criteria->id }}]" id="criteria_{{ $criteria->id }}" required class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                            <option value="">-- Pilih Tipe Sekolah --</option>
                                            <option value="Negeri">Negeri</option>
                                            <option value="Swasta">Swasta</option>
                                        </select>

                                    @elseif ($criteria->code === 'C06')
                                        <!-- HSC Subject -->
                                        <select name="scores[{{ $criteria->id }}]" id="criteria_{{ $criteria->id }}" required class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                            <option value="">-- Pilih Jurusan SMA/SMK --</option>
                                            <option value="IPA">Sains / IPA</option>
                                            <option value="IPS">Komersial / IPS</option>
                                            <option value="Bahasa">Bahasa & Seni</option>
                                        </select>

                                    @elseif ($criteria->code === 'C08')
                                        <!-- Undergrad Degree Type -->
                                        <select name="scores[{{ $criteria->id }}]" id="criteria_{{ $criteria->id }}" required class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                            <option value="">-- Pilih Bidang Studi S1 --</option>
                                            <option value="Sains & Teknologi">Sains & Teknologi</option>
                                            <option value="Ekonomi & Bisnis">Ekonomi & Bisnis</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>

                                    @elseif ($criteria->code === 'C09')
                                        <!-- Work Experience -->
                                        <select name="scores[{{ $criteria->id }}]" id="criteria_{{ $criteria->id }}" required class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                            <option value="">-- Pilih Status Pengalaman --</option>
                                            <option value="Ya">Ya</option>
                                            <option value="Tidak">Tidak</option>
                                        </select>

                                    @elseif ($criteria->code === 'C11')
                                        <!-- Specialisation -->
                                        <select name="scores[{{ $criteria->id }}]" id="criteria_{{ $criteria->id }}" required class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                            <option value="">-- Pilih Spesialisasi S2 --</option>
                                            <option value="Pemasaran & Keuangan">Pemasaran & Keuangan</option>
                                            <option value="Pemasaran & SDM">Pemasaran & SDM</option>
                                        </select>

                                    @elseif (in_array($criteria->code, ['C07', 'C12']))
                                        <!-- IPK S1 dan IPK S2 (C07, C12) -->
                                        <input type="number" name="scores[{{ $criteria->id }}]" id="criteria_{{ $criteria->id }}" required min="0.00" max="4.00" step="0.01" placeholder="Rentang IPK 0.00 - 4.00" class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">

                                    @else
                                        <!-- Nilai skala 100 (C02, C04, C10) -->
                                        <input type="number" name="scores[{{ $criteria->id }}]" id="criteria_{{ $criteria->id }}" required min="0" max="100" step="0.01" placeholder="Rentang Nilai 0.00 - 100.00" class="mt-2 w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-white px-3 py-2 text-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200">
                                    @endif

                                    @error("scores.{$criteria->id}") <span class="text-rose-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <!-- Trigger Screening Option -->
                    <div class="flex items-center gap-2 p-4 bg-indigo-50 dark:bg-indigo-950/40 rounded-xl border border-indigo-100 dark:border-indigo-900/50">
                        <input type="checkbox" name="trigger_screening" id="trigger_screening" value="1" checked class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 h-5 w-5">
                        <label for="trigger_screening" class="text-sm font-semibold text-gray-800 dark:text-gray-200 select-none cursor-pointer">
                            Lakukan proses penyaringan (klasifikasi Naive Bayes) langsung setelah menyimpan data.
                        </label>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-4 justify-end">
                        <a href="{{ route('applicants.index') }}" class="bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 font-semibold py-2.5 px-6 rounded-lg text-sm transition-all duration-200">
                            Batal
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-lg text-sm shadow-md hover:shadow-lg transition-all duration-200">
                            Simpan Pelamar
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
