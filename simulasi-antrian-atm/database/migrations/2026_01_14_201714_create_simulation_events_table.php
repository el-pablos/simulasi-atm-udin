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
        Schema::create('simulation_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('simulation_id')->constrained()->onDelete('cascade');
            $table->integer('customer_no');
            $table->decimal('arrival_time', 10, 2);
            $table->decimal('service_start', 10, 2);
            $table->decimal('service_time', 10, 2);
            $table->decimal('service_end', 10, 2);
            $table->decimal('waiting_time', 10, 2);
            $table->decimal('time_in_system', 10, 2);
            $table->decimal('server_idle', 10, 2)->default(0);
            $table->integer('queue_length')->default(0);
            $table->timestamps();
            
            $table->index(['simulation_id', 'customer_no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulation_events');
    }
};
