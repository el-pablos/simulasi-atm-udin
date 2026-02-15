<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Skenario Simulasi') }}: {{ $simulation->name }}
            </h2>
            <a href="{{ route('simulation.show', $simulation) }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 text-sm">
                ← Kembali ke Detail
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Current Parameters -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Parameter Saat Ini</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                        <dt class="text-xs text-gray-500 dark:text-gray-400">Jumlah Nasabah</dt>
                        <dd class="text-lg font-bold text-gray-900 dark:text-white">{{ $simulation->parameters['num_customers'] ?? 50 }}</dd>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                        <dt class="text-xs text-gray-500 dark:text-gray-400">Mean Interarrival</dt>
                        <dd class="text-lg font-bold text-gray-900 dark:text-white">{{ $simulation->parameters['mean_interarrival'] ?? 15 }} min</dd>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                        <dt class="text-xs text-gray-500 dark:text-gray-400">Service Min</dt>
                        <dd class="text-lg font-bold text-gray-900 dark:text-white">{{ $simulation->parameters['service_time_min'] ?? 2 }} min</dd>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                        <dt class="text-xs text-gray-500 dark:text-gray-400">Service Max</dt>
                        <dd class="text-lg font-bold text-gray-900 dark:text-white">{{ $simulation->parameters['service_time_max'] ?? 6 }} min</dd>
                    </div>
                </div>
            </div>

            <!-- Scenario Form -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Jalankan Skenario Baru</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm mb-6">
                    Ubah parameter untuk melihat bagaimana perubahan mempengaruhi hasil simulasi. Hasil akan disimpan sebagai simulasi baru.
                </p>

                <form action="{{ route('simulation.runScenario', $simulation) }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Jumlah Nasabah -->
                        <div>
                            <label for="num_customers" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jumlah Nasabah
                            </label>
                            <input type="number" name="num_customers" id="num_customers" 
                                value="{{ old('num_customers', $simulation->parameters['num_customers'] ?? 50) }}" 
                                min="1" max="1000"
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-teal-500 focus:ring-teal-500">
                            @error('num_customers')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Mean Interarrival -->
                        <div>
                            <label for="mean_interarrival" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Rata-rata Waktu Antar Kedatangan (λ)
                            </label>
                            <div class="relative">
                                <input type="number" name="mean_interarrival" id="mean_interarrival" 
                                    value="{{ old('mean_interarrival', $simulation->parameters['mean_interarrival'] ?? 15) }}" 
                                    min="1" max="60" step="0.1"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-teal-500 focus:ring-teal-500 pr-16">
                                <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 text-sm">menit</span>
                            </div>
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
                                <input type="number" name="service_time_min" id="service_time_min" 
                                    value="{{ old('service_time_min', $simulation->parameters['service_time_min'] ?? 2) }}" 
                                    min="0.5" max="30" step="0.5"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-teal-500 focus:ring-teal-500 pr-16">
                                <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 text-sm">menit</span>
                            </div>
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
                                <input type="number" name="service_time_max" id="service_time_max" 
                                    value="{{ old('service_time_max', $simulation->parameters['service_time_max'] ?? 6) }}" 
                                    min="1" max="60" step="0.5"
                                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-teal-500 focus:ring-teal-500 pr-16">
                                <span class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400 text-sm">menit</span>
                            </div>
                            @error('service_time_max')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Scenario Presets -->
                    <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-3">Preset Skenario</h4>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" onclick="applyPreset('peak')" class="px-3 py-1.5 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 text-sm rounded-lg hover:bg-red-200 dark:hover:bg-red-900/50 transition">
                                🔥 Jam Sibuk
                            </button>
                            <button type="button" onclick="applyPreset('normal')" class="px-3 py-1.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-sm rounded-lg hover:bg-blue-200 dark:hover:bg-blue-900/50 transition">
                                ⚡ Normal
                            </button>
                            <button type="button" onclick="applyPreset('slow')" class="px-3 py-1.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 text-sm rounded-lg hover:bg-green-200 dark:hover:bg-green-900/50 transition">
                                🌙 Jam Sepi
                            </button>
                            <button type="button" onclick="applyPreset('stress')" class="px-3 py-1.5 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 text-sm rounded-lg hover:bg-purple-200 dark:hover:bg-purple-900/50 transition">
                                🧪 Stress Test
                            </button>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="mt-8 flex justify-end space-x-4">
                        <a href="{{ route('simulation.show', $simulation) }}" class="px-6 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Jalankan Skenario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function applyPreset(type) {
            const presets = {
                'peak': { num_customers: 100, mean_interarrival: 5, service_time_min: 2, service_time_max: 8 },
                'normal': { num_customers: 50, mean_interarrival: 15, service_time_min: 2, service_time_max: 6 },
                'slow': { num_customers: 30, mean_interarrival: 30, service_time_min: 1, service_time_max: 4 },
                'stress': { num_customers: 200, mean_interarrival: 3, service_time_min: 3, service_time_max: 10 }
            };
            
            const preset = presets[type];
            if (preset) {
                document.getElementById('num_customers').value = preset.num_customers;
                document.getElementById('mean_interarrival').value = preset.mean_interarrival;
                document.getElementById('service_time_min').value = preset.service_time_min;
                document.getElementById('service_time_max').value = preset.service_time_max;
            }
        }
    </script>
</x-app-layout>
