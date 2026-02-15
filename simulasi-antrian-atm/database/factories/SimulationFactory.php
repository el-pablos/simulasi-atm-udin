<?php

namespace Database\Factories;

use App\Models\Simulation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Simulation>
 */
class SimulationFactory extends Factory
{
    protected $model = Simulation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->sentence(3),
            'status' => Simulation::STATUS_COMPLETED,
            'parameters' => [
                'total_customers' => fake()->numberBetween(30, 100),
                'start_hour' => 8,
                'end_hour' => 17,
                'mean_interarrival' => fake()->numberBetween(5, 20),
                'service_min' => 2,
                'service_max' => 6,
            ],
            'total_customers' => fake()->numberBetween(30, 100),
            'processed_customers' => fake()->numberBetween(30, 100),
            'progress' => 100.00,
            'started_at' => now()->subHour(),
            'completed_at' => now(),
        ];
    }

    /**
     * Indicate that the simulation is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Simulation::STATUS_PENDING,
            'progress' => 0,
            'processed_customers' => 0,
            'started_at' => null,
            'completed_at' => null,
        ]);
    }

    /**
     * Indicate that the simulation is running.
     */
    public function running(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Simulation::STATUS_RUNNING,
            'progress' => fake()->randomFloat(2, 10, 90),
            'started_at' => now()->subMinutes(5),
            'completed_at' => null,
        ]);
    }

    /**
     * Indicate that the simulation failed.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Simulation::STATUS_FAILED,
            'progress' => fake()->randomFloat(2, 10, 50),
            'started_at' => now()->subHour(),
            'completed_at' => now(),
        ]);
    }
}
