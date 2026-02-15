<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Buat Simulasi Baru') }}
            </h2>
            <a href="{{ route('simulation.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 text-sm">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl">
                <form action="{{ route('simulation.store') }}" method="POST" class="p-6">
                    @csrf
                    
                    <!-- Nama Simulasi -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Nama Simulasi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-teal-500 focus:ring-teal-500"
                            placeholder="Contoh: Simulasi ATM Cabang Jakarta - Peak Hours">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" id="description" rows="3"
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-teal-500 focus:ring-teal-500"
                            placeholder="Deskripsi opsional tentang simulasi ini...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-200 dark:border-gray-700 my-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mt-6 mb-4">Parameter Simulasi</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Jumlah Nasabah -->
                        <div>
                            <label for="num_customers" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jumlah Nasabah
                            </label>
                            <input type="number" name="num_customers" id="num_customers" value="{{ old('num_customers', 50) }}" min="1" max="1000"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Jumlah nasabah yang akan disimulasikan (1-1000)</p>
                            @error('num_customers')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mean Interarrival Time (Lambda) -->
                        <div>
                            <label for="mean_interarrival" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Rata-rata Waktu Antar Kedatangan (λ)
                            </label>
                            <div class="relative">
                                <input type="number" name="mean_interarrival" id="mean_interarrival" value="{{ old('mean_interarrival', 15) }}" min="1" max="60" step="0.1"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-teal-500 focus:ring-teal-500 pr-16">
                                <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 text-sm">menit</span>
                            </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Distribusi eksponensial (1-60 menit)</p>
                            @error('mean_interarrival')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Min Service Time -->
                        <div>
                            <label for="service_time_min" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Waktu Pelayanan Minimum
                            </label>
                            <div class="relative">
                                <input type="number" name="service_time_min" id="service_time_min" value="{{ old('service_time_min', 2) }}" min="0.5" max="30" step="0.5"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-teal-500 focus:ring-teal-500 pr-16">
                                <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 text-sm">menit</span>
                            </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Batas bawah distribusi uniform</p>
                            @error('service_time_min')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Max Service Time -->
                        <div>
                            <label for="service_time_max" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Waktu Pelayanan Maksimum
                            </label>
                            <div class="relative">
                                <input type="number" name="service_time_max" id="service_time_max" value="{{ old('service_time_max', 6) }}" min="1" max="60" step="0.5"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-teal-500 focus:ring-teal-500 pr-16">
                                <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 text-sm">menit</span>
                            </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Batas atas distribusi uniform</p>
                            @error('service_time_max')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Info Box -->
                    <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/30 rounded-lg border border-blue-200 dark:border-blue-800">
                        <div class="flex">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-3 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div class="text-sm text-blue-700 dark:text-blue-300">
                                <p class="font-medium mb-1">Model M/G/1 Queueing Theory</p>
                                <ul class="list-disc list-inside space-y-1 text-blue-600 dark:text-blue-400">
                                    <li>Kedatangan: Distribusi Eksponensial dengan parameter λ</li>
                                    <li>Pelayanan: Distribusi Uniform [min, max]</li>
                                    <li>Server: Single server (1 mesin ATM)</li>
                                    <li>Antrian: FIFO (First In First Out)</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8 flex justify-end space-x-4">
                        <a href="{{ route('simulation.index') }}" class="px-6 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-2 bg-teal-600 hover:bg-teal-700 text-white font-medium rounded-lg transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Jalankan Simulasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
