<?php

namespace App\Services;

use App\Models\Simulation;
use App\Models\SimulationEvent;
use App\Models\SimulationStat;
use Illuminate\Support\Facades\DB;

/**
 * Service untuk mengelola simulasi antrian ATM.
 */
class SimulationService
{
    public function __construct(
        protected QueueService $queueService
    ) {}

    /**
     * Buat simulasi baru.
     */
    public function createSimulation(int $userId, string $name, array $parameters = []): Simulation
    {
        $defaultParams = Simulation::defaultParameters();
        $params = array_merge($defaultParams, $parameters);

        return Simulation::create([
            'user_id' => $userId,
            'name' => $name,
            'status' => Simulation::STATUS_PENDING,
            'parameters' => $params,
            'total_customers' => $params['total_customers'],
            'processed_customers' => 0,
            'progress' => 0,
        ]);
    }

    /**
     * Jalankan simulasi.
     */
    public function runSimulation(Simulation $simulation): Simulation
    {
        DB::beginTransaction();

        try {
            // Update status ke running
            $simulation->update([
                'status' => Simulation::STATUS_RUNNING,
                'started_at' => now(),
            ]);

            // Jalankan simulasi antrian
            $events = $this->queueService->runSimulation($simulation->parameters);

            // Simpan events ke database
            foreach ($events as $event) {
                SimulationEvent::create([
                    'simulation_id' => $simulation->id,
                    ...$event,
                ]);
            }

            // Hitung statistik
            $simpleStats = $this->queueService->calculateSimpleAverageStats($events);
            $timeWeighted = $this->queueService->calculateTimeWeightedAverage($events);

            // Simpan statistik
            SimulationStat::create([
                'simulation_id' => $simulation->id,
                'avg_waiting_time' => $simpleStats['avg_waiting_time'],
                'avg_time_in_system' => $simpleStats['avg_time_in_system'],
                'avg_service_time' => $simpleStats['avg_service_time'],
                'average_nq' => $timeWeighted['average_nq'],
                'server_utilization' => $simpleStats['server_utilization'],
                'idle_percentage' => $simpleStats['idle_percentage'],
                'total_customers' => $simpleStats['total_customers'],
                'customers_waiting' => $simpleStats['customers_waiting'],
                'customers_direct' => $simpleStats['customers_direct'],
                'total_simulation_time' => $simpleStats['total_simulation_time'],
                'max_waiting_time' => $simpleStats['max_waiting_time'],
                'min_waiting_time' => $simpleStats['min_waiting_time'],
            ]);

            // Update status ke completed
            $simulation->update([
                'status' => Simulation::STATUS_COMPLETED,
                'processed_customers' => count($events),
                'progress' => 100,
                'completed_at' => now(),
            ]);

            DB::commit();

            return $simulation->fresh(['events', 'stats']);

        } catch (\Exception $e) {
            DB::rollBack();

            $simulation->update([
                'status' => Simulation::STATUS_FAILED,
            ]);

            throw $e;
        }
    }

    /**
     * Dapatkan data simulasi untuk chart.
     */
    public function getChartData(Simulation $simulation): array
    {
        $events = $simulation->events()->orderBy('customer_no')->get();

        return [
            'customers' => $events->pluck('customer_no')->toArray(),
            'waiting_times' => $events->pluck('waiting_time')->toArray(),
            'time_in_system' => $events->pluck('time_in_system')->toArray(),
            'service_times' => $events->pluck('service_time')->toArray(),
            'arrival_times' => $events->pluck('arrival_time')->toArray(),
            'service_end_times' => $events->pluck('service_end')->toArray(),
        ];
    }

    /**
     * Dapatkan data NQ timeline untuk chart.
     */
    public function getNQTimelineData(Simulation $simulation): array
    {
        $events = $simulation->events()->orderBy('customer_no')->get()->toArray();
        $timeWeighted = $this->queueService->calculateTimeWeightedAverage($events);

        return [
            'times' => array_column($timeWeighted['details'], 'waktu'),
            'nq_values' => array_column($timeWeighted['details'], 'nq'),
            'average_nq' => $timeWeighted['average_nq'],
        ];
    }

    /**
     * Jalankan simulasi skenario what-if.
     */
    public function runScenario(Simulation $baseSimulation, array $modifiedParams): array
    {
        $params = array_merge($baseSimulation->parameters, $modifiedParams);
        
        // Jalankan simulasi dengan parameter baru
        $events = $this->queueService->runSimulation($params);
        $simpleStats = $this->queueService->calculateSimpleAverageStats($events);
        $timeWeighted = $this->queueService->calculateTimeWeightedAverage($events);

        return [
            'parameters' => $params,
            'events' => $events,
            'stats' => array_merge($simpleStats, [
                'average_nq' => $timeWeighted['average_nq'],
            ]),
            'comparison' => $this->compareStats($baseSimulation->stats, $simpleStats),
        ];
    }

    /**
     * Bandingkan statistik dua simulasi.
     */
    protected function compareStats(?SimulationStat $baseStats, array $newStats): array
    {
        if (!$baseStats) {
            return [];
        }

        return [
            'avg_waiting_time_change' => $newStats['avg_waiting_time'] - $baseStats->avg_waiting_time,
            'avg_waiting_time_pct' => $baseStats->avg_waiting_time > 0 
                ? (($newStats['avg_waiting_time'] - $baseStats->avg_waiting_time) / $baseStats->avg_waiting_time) * 100 
                : 0,
            'server_utilization_change' => $newStats['server_utilization'] - $baseStats->server_utilization,
            'customers_waiting_change' => $newStats['customers_waiting'] - $baseStats->customers_waiting,
        ];
    }

    /**
     * Export simulasi ke CSV.
     */
    public function exportToCsv(Simulation $simulation): string
    {
        $events = $simulation->events()->orderBy('customer_no')->get();
        
        $csv = "No_Pelanggan,Waktu_Kedatangan,Waktu_Mulai_Pelayanan,Waktu_Pelayanan,Waktu_Selesai_Pelayanan,Waktu_Tunggu,Waktu_Dalam_Sistem,Waktu_Idle_Server\n";
        
        foreach ($events as $event) {
            $csv .= implode(',', [
                $event->customer_no,
                $event->arrival_time,
                $event->service_start,
                $event->service_time,
                $event->service_end,
                $event->waiting_time,
                $event->time_in_system,
                $event->server_idle,
            ]) . "\n";
        }

        return $csv;
    }
}
