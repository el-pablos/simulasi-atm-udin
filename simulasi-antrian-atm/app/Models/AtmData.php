<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class AtmData extends Model
{
    protected $table = 'atm_data';

    protected $fillable = [
        'atm_name',
        'transaction_date',
        'no_of_withdrawals',
        'no_of_xyz_card_withdrawals',
        'no_of_other_card_withdrawals',
        'total_amount_withdrawn',
        'amount_withdrawn_xyz_card',
        'amount_withdrawn_other_card',
        'weekday',
        'festival_religion',
        'working_day',
        'holiday_sequence',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'total_amount_withdrawn' => 'decimal:2',
        'amount_withdrawn_xyz_card' => 'decimal:2',
        'amount_withdrawn_other_card' => 'decimal:2',
    ];

    /**
     * Scope a query to only include working days.
     */
    public function scopeWorkingDays(Builder $query): Builder
    {
        return $query->where('working_day', 'W');
    }

    /**
     * Scope a query to only include holidays.
     */
    public function scopeHolidays(Builder $query): Builder
    {
        return $query->where('working_day', 'H');
    }

    /**
     * Scope a query by ATM name.
     */
    public function scopeByAtm(Builder $query, string $atmName): Builder
    {
        return $query->where('atm_name', $atmName);
    }

    /**
     * Scope a query by date range.
     */
    public function scopeDateRange(Builder $query, $startDate, $endDate): Builder
    {
        return $query->whereBetween('transaction_date', [$startDate, $endDate]);
    }

    /**
     * Get estimated arrival rate (customers per hour) based on withdrawals.
     */
    public function getEstimatedArrivalRate(): float
    {
        // Assuming 10-hour operation day and 3 minutes per transaction average
        $hoursPerDay = 10;
        return $this->no_of_withdrawals / $hoursPerDay;
    }
}
