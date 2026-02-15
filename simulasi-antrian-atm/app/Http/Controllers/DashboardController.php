<?php

namespace App\Http\Controllers;

use App\Models\AtmData;
use App\Models\Simulation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard utama.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Statistik umum
        $stats = [
            'total_simulations' => Simulation::where('user_id', $user->id)->count(),
            'completed_simulations' => Simulation::where('user_id', $user->id)
                ->where('status', Simulation::STATUS_COMPLETED)->count(),
            'total_atm_data' => AtmData::count(),
            'unique_atms' => AtmData::distinct('atm_name')->count(),
        ];

        // Simulasi terbaru user
        $recentSimulations = Simulation::where('user_id', $user->id)
            ->with('stats')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        // Data ATM agregat untuk chart
        $atmSummary = AtmData::select('atm_name', 
                DB::raw('AVG(no_of_withdrawals) as avg_withdrawals'),
                DB::raw('SUM(no_of_withdrawals) as total_withdrawals'),
                DB::raw('COUNT(*) as days_count'))
            ->groupBy('atm_name')
            ->get();

        // Trend harian (7 hari terakhir dari data)
        $dailyTrend = AtmData::select(
                'transaction_date',
                DB::raw('SUM(no_of_withdrawals) as total_withdrawals'))
            ->groupBy('transaction_date')
            ->orderByDesc('transaction_date')
            ->limit(30)
            ->get()
            ->reverse()
            ->values();

        return view('dashboard', compact('stats', 'recentSimulations', 'atmSummary', 'dailyTrend'));
    }
}
