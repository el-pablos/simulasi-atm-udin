<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Simulation extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_RUNNING = 'running';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'name',
        'status',
        'parameters',
        'total_customers',
        'processed_customers',
        'progress',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'parameters' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'progress' => 'decimal:2',
    ];

    /**
     * Get the user that owns the simulation.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the events for the simulation.
     */
    public function events(): HasMany
    {
        return $this->hasMany(SimulationEvent::class);
    }

    /**
     * Get the stats for the simulation.
     */
    public function stats(): HasOne
    {
        return $this->hasOne(SimulationStat::class);
    }

    /**
     * Check if simulation is running.
     */
    public function isRunning(): bool
    {
        return $this->status === self::STATUS_RUNNING;
    }

    /**
     * Check if simulation is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Get default simulation parameters.
     */
    public static function defaultParameters(): array
    {
        return [
            'total_customers' => 50,
            'start_hour' => 8,
            'end_hour' => 16,
            'num_servers' => 1,
            'arrival_distribution' => 'exponential',
            'mean_interarrival' => 15,
            'service_distribution' => 'uniform',
            'service_min' => 2,
            'service_max' => 6,
        ];
    }
}
