<?php

namespace App\Services;

/**
 * Service untuk menghitung metrik sistem antrian (queue).
 * Berdasarkan teori antrian single-server M/G/1.
 */
class QueueService
{
    /**
     * Generate waktu antar kedatangan menggunakan distribusi eksponensial.
     * Formula: X = -λ × ln(1 - U) dimana U ~ Uniform(0,1)
     * 
     * @param float $meanInterarrival Rata-rata waktu antar kedatangan (dalam menit)
     * @return float Waktu antar kedatangan
     */
    public function generateInterarrivalTime(float $meanInterarrival): float
    {
        $u = mt_rand() / mt_getrandmax();
        return -$meanInterarrival * log(1.0 - $u);
    }

    /**
     * Generate waktu pelayanan menggunakan distribusi uniform.
     * Formula: X = a + (b - a) × U dimana U ~ Uniform(0,1)
     * 
     * @param float $min Waktu pelayanan minimum (dalam menit)
     * @param float $max Waktu pelayanan maksimum (dalam menit)
     * @return float Waktu pelayanan
     */
    public function generateServiceTime(float $min, float $max): float
    {
        $u = mt_rand() / mt_getrandmax();
        return $min + ($max - $min) * $u;
    }

    /**
     * Jalankan simulasi antrian single-server untuk n pelanggan.
     * 
     * @param array $params Parameter simulasi
     * @return array Data simulasi per pelanggan
     */
    public function runSimulation(array $params): array
    {
        $totalCustomers = $params['total_customers'] ?? 50;
        $startMinute = ($params['start_hour'] ?? 8) * 60; // Konversi jam ke menit
        $meanInterarrival = $params['mean_interarrival'] ?? 15;
        $serviceMin = $params['service_min'] ?? 2;
        $serviceMax = $params['service_max'] ?? 6;

        $events = [];
        $previousArrival = $startMinute;
        $previousServiceEnd = 0;

        for ($i = 1; $i <= $totalCustomers; $i++) {
            // Generate waktu kedatangan
            if ($i === 1) {
                $arrivalTime = $startMinute;
            } else {
                $interarrival = $this->generateInterarrivalTime($meanInterarrival);
                $arrivalTime = $previousArrival + $interarrival;
            }

            // Generate waktu pelayanan
            $serviceTime = $this->generateServiceTime($serviceMin, $serviceMax);

            // Hitung waktu mulai pelayanan (max antara kedatangan dan selesai pelanggan sebelumnya)
            if ($i === 1) {
                $serviceStart = $arrivalTime;
            } else {
                $serviceStart = max($arrivalTime, $previousServiceEnd);
            }

            // Hitung metrik
            $serviceEnd = $serviceStart + $serviceTime;
            $waitingTime = $serviceStart - $arrivalTime;
            $timeInSystem = $serviceEnd - $arrivalTime;
            $serverIdle = ($i === 1) ? 0 : max(0, $arrivalTime - $previousServiceEnd);

            $events[] = [
                'customer_no' => $i,
                'arrival_time' => round($arrivalTime, 2),
                'service_start' => round($serviceStart, 2),
                'service_time' => round($serviceTime, 2),
                'service_end' => round($serviceEnd, 2),
                'waiting_time' => round($waitingTime, 2),
                'time_in_system' => round($timeInSystem, 2),
                'server_idle' => round($serverIdle, 2),
                'queue_length' => 0, // Akan dihitung terpisah jika diperlukan
            ];

            $previousArrival = $arrivalTime;
            $previousServiceEnd = $serviceEnd;
        }

        return $events;
    }

    /**
     * Hitung Simple-Average Statistics dari event simulasi.
     * 
     * @param array $events Array event simulasi
     * @return array Statistik rata-rata sederhana
     */
    public function calculateSimpleAverageStats(array $events): array
    {
        $n = count($events);
        if ($n === 0) {
            return [];
        }

        $totalWaitingTime = 0;
        $totalTimeInSystem = 0;
        $totalServiceTime = 0;
        $totalServerIdle = 0;
        $customersWaiting = 0;
        $maxWaitingTime = 0;
        $minWaitingTime = PHP_FLOAT_MAX;

        foreach ($events as $event) {
            $totalWaitingTime += $event['waiting_time'];
            $totalTimeInSystem += $event['time_in_system'];
            $totalServiceTime += $event['service_time'];
            $totalServerIdle += $event['server_idle'];
            
            if ($event['waiting_time'] > 0) {
                $customersWaiting++;
            }
            
            $maxWaitingTime = max($maxWaitingTime, $event['waiting_time']);
            $minWaitingTime = min($minWaitingTime, $event['waiting_time']);
        }

        $firstEvent = reset($events);
        $lastEvent = end($events);
        $totalSimulationTime = $lastEvent['service_end'] - $firstEvent['arrival_time'];

        // Utilisasi server = (total waktu pelayanan / total waktu simulasi) × 100%
        $serverUtilization = ($totalSimulationTime > 0) 
            ? ($totalServiceTime / $totalSimulationTime) * 100 
            : 0;

        return [
            'avg_waiting_time' => round($totalWaitingTime / $n, 4),
            'avg_time_in_system' => round($totalTimeInSystem / $n, 4),
            'avg_service_time' => round($totalServiceTime / $n, 4),
            'total_customers' => $n,
            'customers_waiting' => $customersWaiting,
            'customers_direct' => $n - $customersWaiting,
            'total_simulation_time' => round($totalSimulationTime, 2),
            'server_utilization' => round($serverUtilization, 4),
            'idle_percentage' => round(100 - $serverUtilization, 4),
            'max_waiting_time' => round($maxWaitingTime, 2),
            'min_waiting_time' => round($minWaitingTime, 2),
            'total_waiting_time' => round($totalWaitingTime, 2),
            'total_service_time' => round($totalServiceTime, 2),
            'total_server_idle' => round($totalServerIdle, 2),
        ];
    }

    /**
     * Hitung Time-Weighted Average untuk Average NQ (Number in Queue).
     * Formula: Average NQ = Σ(Ti × NQi) / T
     * 
     * @param array $events Array event simulasi
     * @return array Detail perhitungan time-weighted
     */
    public function calculateTimeWeightedAverage(array $events): array
    {
        if (empty($events)) {
            return ['average_nq' => 0, 'details' => []];
        }

        // Buat timeline events (arrival dan service start)
        $timeline = [];
        foreach ($events as $event) {
            $timeline[] = [
                'time' => $event['arrival_time'],
                'type' => 'arrival',
                'customer_no' => $event['customer_no'],
            ];
            $timeline[] = [
                'time' => $event['service_start'],
                'type' => 'service_start',
                'customer_no' => $event['customer_no'],
            ];
        }

        // Sort by time
        usort($timeline, fn($a, $b) => $a['time'] <=> $b['time']);

        // Calculate NQ at each point
        $details = [];
        $currentNQ = 0;
        $previousTime = null;
        $totalContribution = 0;

        foreach ($timeline as $point) {
            if ($previousTime !== null) {
                $duration = $point['time'] - $previousTime;
                $contribution = $duration * $currentNQ;
                $totalContribution += $contribution;
                
                $details[] = [
                    'waktu' => round($point['time'], 2),
                    'nq' => $currentNQ,
                    'durasi' => round($duration, 2),
                    'kontribusi' => round($contribution, 2),
                ];
            }

            // Update NQ
            if ($point['type'] === 'arrival') {
                $currentNQ++;
            } elseif ($point['type'] === 'service_start') {
                $currentNQ = max(0, $currentNQ - 1);
            }

            $previousTime = $point['time'];
        }

        $firstEvent = reset($events);
        $lastEvent = end($events);
        $totalTime = $lastEvent['service_end'] - $firstEvent['arrival_time'];

        $averageNQ = ($totalTime > 0) ? $totalContribution / $totalTime : 0;

        return [
            'average_nq' => round($averageNQ, 4),
            'total_contribution' => round($totalContribution, 2),
            'total_time' => round($totalTime, 2),
            'details' => $details,
        ];
    }

    /**
     * Klasifikasi pelanggan berdasarkan waktu tunggu.
     * 
     * @param array $events Array event simulasi
     * @return array Hasil klasifikasi
     */
    public function classifyCustomers(array $events): array
    {
        $classifications = [];
        
        foreach ($events as $event) {
            $classifications[] = [
                'customer_no' => $event['customer_no'],
                'waiting_time' => $event['waiting_time'],
                'classification' => $event['waiting_time'] > 0 ? 'Harus Menunggu' : 'Langsung Dilayani',
                'classification_code' => $event['waiting_time'] > 0 ? 1 : 0,
            ];
        }

        return $classifications;
    }
}
