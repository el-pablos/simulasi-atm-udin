<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimulationEvent extends Model
{
    protected $fillable = [
        'simulation_id',
        'customer_no',
        'arrival_time',
        'service_start',
        'service_time',
        'service_end',
        'waiting_time',
        'time_in_system',
        'server_idle',
        'queue_length',
    ];

    protected $casts = [
        'arrival_time' => 'decimal:2',
        'service_start' => 'decimal:2',
        'service_time' => 'decimal:2',
        'service_end' => 'decimal:2',
        'waiting_time' => 'decimal:2',
        'time_in_system' => 'decimal:2',
        'server_idle' => 'decimal:2',
    ];

    /**
     * Get the simulation that owns the event.
     */
    public function simulation(): BelongsTo
    {
        return $this->belongsTo(Simulation::class);
    }

    /**
     * Check if customer had to wait.
     */
    public function hadToWait(): bool
    {
        return $this->waiting_time > 0;
    }

    /**
     * Get arrival time in HH:MM format.
     */
    public function getArrivalTimeFormatted(): string
    {
        $hours = intval($this->arrival_time / 60);
        $minutes = intval($this->arrival_time % 60);
        return sprintf('%02d:%02d', $hours, $minutes);
    }

    /**
     * Get service end time in HH:MM format.
     */
    public function getServiceEndFormatted(): string
    {
        $hours = intval($this->service_end / 60);
        $minutes = intval($this->service_end % 60);
        return sprintf('%02d:%02d', $hours, $minutes);
    }
}
