<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('simulation_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simulation_id')->constrained()->onDelete('cascade');
            $table->decimal('avg_waiting_time', 10, 4)->nullable();
            $table->decimal('avg_time_in_system', 10, 4)->nullable();
            $table->decimal('avg_service_time', 10, 4)->nullable();
            $table->decimal('average_nq', 10, 4)->nullable();
            $table->decimal('server_utilization', 10, 4)->nullable();
            $table->decimal('idle_percentage', 10, 4)->nullable();
            $table->integer('total_customers')->nullable();
            $table->integer('customers_waiting')->nullable();
            $table->integer('customers_direct')->nullable();
            $table->decimal('total_simulation_time', 10, 2)->nullable();
            $table->decimal('max_waiting_time', 10, 2)->nullable();
            $table->decimal('min_waiting_time', 10, 2)->nullable();
            $table->json('model_metrics')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulation_stats');
    }
};
