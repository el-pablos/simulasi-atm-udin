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
        Schema::create('atm_data', function (Blueprint $table) {
            $table->id();
            $table->string('atm_name');
            $table->date('transaction_date');
            $table->integer('no_of_withdrawals')->default(0);
            $table->integer('no_of_xyz_card_withdrawals')->default(0);
            $table->integer('no_of_other_card_withdrawals')->default(0);
            $table->decimal('total_amount_withdrawn', 15, 2)->default(0);
            $table->decimal('amount_withdrawn_xyz_card', 15, 2)->default(0);
            $table->decimal('amount_withdrawn_other_card', 15, 2)->default(0);
            $table->string('weekday')->nullable();
            $table->string('festival_religion')->nullable();
            $table->string('working_day')->nullable();
            $table->string('holiday_sequence')->nullable();
            $table->timestamps();
            
            $table->index(['atm_name', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atm_data');
    }
};
