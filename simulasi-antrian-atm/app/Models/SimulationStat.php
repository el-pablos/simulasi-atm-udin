<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimulationStat extends Model
{
    protected $fillable = [
        'simulation_id',
        'avg_waiting_time',
        'avg_time_in_system',
        'avg_service_time',
        'average_nq',
        'server_utilization',
        'idle_percentage',
        'total_customers',
        'customers_waiting',
        'customers_direct',
        'total_simulation_time',
        'max_waiting_time',
        'min_waiting_time',
        'model_metrics',
    ];

    protected $casts = [
        'model_metrics' => 'array',
        'avg_waiting_time' => 'decimal:4',
        'avg_time_in_system' => 'decimal:4',
        'avg_service_time' => 'decimal:4',
        'average_nq' => 'decimal:4',
        'server_utilization' => 'decimal:4',
        'idle_percentage' => 'decimal:4',
    ];

    /**
     * Get the simulation that owns the stats.
     */
    public function simulation(): BelongsTo
    {
        return $this->belongsTo(Simulation::class);
    }

    /**
     * Get performance grade based on metrics.
     */
    public function getPerformanceGrade(): string
    {
        if ($this->avg_waiting_time <= 2 && $this->server_utilization >= 30) {
            return 'Excellent';
        } elseif ($this->avg_waiting_time <= 5 && $this->server_utilization >= 20) {
            return 'Good';
        } elseif ($this->avg_waiting_time <= 10) {
            return 'Average';
        }
        return 'Needs Improvement';
    }
}
