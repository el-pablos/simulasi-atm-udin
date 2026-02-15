<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $simulation->name }}
            </h2>
            <a href="{{ route('simulation.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 text-sm">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Status & Actions Bar -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-4 mb-6">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                            @if($simulation->status === 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                            @elseif($simulation->status === 'running') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                            @elseif($simulation->status === 'failed') bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                            @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300
                            @endif">
                            @if($simulation->status === 'running')
                                <svg class="w-4 h-4 mr-1.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            @endif
                            Status: {{ ucfirst($simulation->status) }}
                        </span>
                        <span class="text-sm text-gray-500 dark:text-gray-400">
                            Dibuat: {{ $simulation->created_at->format('d M Y H:i') }}
                        </span>
                        @if($simulation->user)
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                Oleh: {{ $simulation->user->name }}
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-3">
                        @if($simulation->status === 'completed')
                            <a href="{{ route('simulation.export', $simulation) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                Export CSV
                            </a>
                            @if(auth()->user()->canManageSimulations())
                                <a href="{{ route('simulation.scenario', $simulation) }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Skenario
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            <!-- Parameters & Stats -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Parameters -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Parameter Simulasi</h3>
                    <dl class="grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Jumlah Nasabah</dt>
                            <dd class="text-xl font-bold text-gray-900 dark:text-white">{{ $simulation->parameters['num_customers'] ?? 50 }}</dd>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Mean Interarrival (λ)</dt>
                            <dd class="text-xl font-bold text-gray-900 dark:text-white">{{ $simulation->parameters['mean_interarrival'] ?? 15 }} <span class="text-sm font-normal">menit</span></dd>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Service Time Min</dt>
                            <dd class="text-xl font-bold text-gray-900 dark:text-white">{{ $simulation->parameters['service_time_min'] ?? 2 }} <span class="text-sm font-normal">menit</span></dd>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            <dt class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wide">Service Time Max</dt>
                            <dd class="text-xl font-bold text-gray-900 dark:text-white">{{ $simulation->parameters['service_time_max'] ?? 6 }} <span class="text-sm font-normal">menit</span></dd>
                        </div>
                    </dl>
                </div>

                <!-- Statistics -->
                @if($simulation->stats)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Statistik Hasil</h3>
                    <dl class="grid grid-cols-2 gap-4">
                        <div class="bg-teal-50 dark:bg-teal-900/30 rounded-lg p-3">
                            <dt class="text-xs text-teal-600 dark:text-teal-400 uppercase tracking-wide">Avg Waiting Time (Wq)</dt>
                            <dd class="text-xl font-bold text-teal-700 dark:text-teal-300">{{ number_format($simulation->stats->avg_waiting_time, 2) }} <span class="text-sm font-normal">menit</span></dd>
                        </div>
                        <div class="bg-blue-50 dark:bg-blue-900/30 rounded-lg p-3">
                            <dt class="text-xs text-blue-600 dark:text-blue-400 uppercase tracking-wide">Avg Time in System (Ws)</dt>
                            <dd class="text-xl font-bold text-blue-700 dark:text-blue-300">{{ number_format($simulation->stats->avg_time_in_system, 2) }} <span class="text-sm font-normal">menit</span></dd>
                        </div>
                        <div class="bg-purple-50 dark:bg-purple-900/30 rounded-lg p-3">
                            <dt class="text-xs text-purple-600 dark:text-purple-400 uppercase tracking-wide">Avg Queue Length (NQ)</dt>
                            <dd class="text-xl font-bold text-purple-700 dark:text-purple-300">{{ number_format($simulation->stats->avg_queue_length, 2) }}</dd>
                        </div>
                        <div class="bg-orange-50 dark:bg-orange-900/30 rounded-lg p-3">
                            <dt class="text-xs text-orange-600 dark:text-orange-400 uppercase tracking-wide">Server Utilization (ρ)</dt>
                            <dd class="text-xl font-bold text-orange-700 dark:text-orange-300">{{ number_format($simulation->stats->utilization * 100, 1) }}%</dd>
                        </div>
                    </dl>
                    
                    @if($simulation->stats->getPerformanceGrade())
                        <div class="mt-4 p-3 rounded-lg
                            @if(str_starts_with($simulation->stats->getPerformanceGrade(), 'Sangat Baik')) bg-green-100 dark:bg-green-900/30
                            @elseif(str_starts_with($simulation->stats->getPerformanceGrade(), 'Baik')) bg-blue-100 dark:bg-blue-900/30
                            @elseif(str_starts_with($simulation->stats->getPerformanceGrade(), 'Cukup')) bg-yellow-100 dark:bg-yellow-900/30
                            @else bg-red-100 dark:bg-red-900/30
                            @endif">
                            <span class="text-sm font-medium">Grade: {{ $simulation->stats->getPerformanceGrade() }}</span>
                        </div>
                    @endif
                </div>
                @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Statistik Hasil</h3>
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <p class="mt-2 text-gray-500 dark:text-gray-400">Statistik belum tersedia</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Events Table -->
            @if($simulation->events && $simulation->events->count() > 0)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Event Simulasi</h3>
                    <span class="text-sm text-gray-500 dark:text-gray-400">Total: {{ $simulation->events->count() }} events</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">No</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Arrival Time</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Service Start</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Service End</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Waiting Time</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Time in System</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($simulation->events->take(50) as $event)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $event->customer_no }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ number_format($event->arrival_time, 2) }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ number_format($event->service_start_time, 2) }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ number_format($event->service_end_time, 2) }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm 
                                        @if($event->waiting_time > 5) text-red-600 dark:text-red-400
                                        @elseif($event->waiting_time > 2) text-yellow-600 dark:text-yellow-400
                                        @else text-green-600 dark:text-green-400
                                        @endif">
                                        {{ number_format($event->waiting_time, 2) }} min
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                        {{ number_format($event->time_in_system, 2) }} min
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if($event->hadToWait())
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                                Menunggu
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                Langsung
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($simulation->events->count() > 50)
                    <div class="mt-4 text-center text-sm text-gray-500 dark:text-gray-400">
                        Menampilkan 50 dari {{ $simulation->events->count() }} events. <a href="{{ route('simulation.export', $simulation) }}" class="text-teal-600 dark:text-teal-400 hover:underline">Export CSV</a> untuk melihat semua data.
                    </div>
                @endif
            </div>
            @endif

            <!-- Description -->
            @if($simulation->description)
            <div class="mt-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Deskripsi</h3>
                <p class="text-gray-600 dark:text-gray-400">{{ $simulation->description }}</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
