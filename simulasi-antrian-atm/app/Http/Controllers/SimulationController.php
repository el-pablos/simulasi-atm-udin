<?php

namespace App\Http\Controllers;

use App\Models\Simulation;
use App\Services\SimulationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class SimulationController extends Controller
{
    public function __construct(
        protected SimulationService $simulationService
    ) {}

    /**
     * Tampilkan daftar simulasi.
     */
    public function index()
    {
        $simulations = Simulation::where('user_id', Auth::id())
            ->with('stats')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('simulation.index', compact('simulations'));
    }

    /**
     * Form konfigurasi simulasi baru.
     */
    public function create()
    {
        $defaultParams = Simulation::defaultParameters();
        return view('simulation.create', compact('defaultParams'));
    }

    /**
     * Simpan dan jalankan simulasi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'total_customers' => 'required|integer|min:10|max:500',
            'start_hour' => 'required|integer|min:0|max:23',
            'end_hour' => 'required|integer|min:1|max:24|gt:start_hour',
            'mean_interarrival' => 'required|numeric|min:1|max:60',
            'service_min' => 'required|numeric|min:0.5|max:30',
            'service_max' => 'required|numeric|min:1|max:60|gt:service_min',
        ]);

        $simulation = $this->simulationService->createSimulation(
            Auth::id(),
            $validated['name'],
            $validated
        );

        // Jalankan simulasi
        $this->simulationService->runSimulation($simulation);

        return redirect()->route('simulation.show', $simulation)
            ->with('success', 'Simulasi berhasil dijalankan!');
    }

    /**
     * Tampilkan detail simulasi.
     */
    public function show(Simulation $simulation)
    {
        $this->authorize('view', $simulation);

        $simulation->load(['events', 'stats']);
        
        $chartData = $this->simulationService->getChartData($simulation);
        $nqData = $this->simulationService->getNQTimelineData($simulation);

        return view('simulation.show', compact('simulation', 'chartData', 'nqData'));
    }

    /**
     * Jalankan ulang simulasi.
     */
    public function rerun(Simulation $simulation)
    {
        $this->authorize('update', $simulation);

        // Hapus data lama
        $simulation->events()->delete();
        $simulation->stats()->delete();

        // Jalankan ulang
        $this->simulationService->runSimulation($simulation);

        return redirect()->route('simulation.show', $simulation)
            ->with('success', 'Simulasi berhasil dijalankan ulang!');
    }

    /**
     * Hapus simulasi.
     */
    public function destroy(Simulation $simulation)
    {
        $this->authorize('delete', $simulation);

        $simulation->delete();

        return redirect()->route('simulation.index')
            ->with('success', 'Simulasi berhasil dihapus!');
    }

    /**
     * Export simulasi ke CSV.
     */
    public function export(Simulation $simulation)
    {
        $this->authorize('view', $simulation);

        $csv = $this->simulationService->exportToCsv($simulation);
        $filename = 'simulasi_' . $simulation->id . '_' . date('Ymd_His') . '.csv';

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Form skenario what-if.
     */
    public function scenario(Simulation $simulation)
    {
        $this->authorize('view', $simulation);

        return view('simulation.scenario', compact('simulation'));
    }

    /**
     * Jalankan skenario what-if.
     */
    public function runScenario(Request $request, Simulation $simulation)
    {
        $this->authorize('view', $simulation);

        $validated = $request->validate([
            'total_customers' => 'nullable|integer|min:10|max:500',
            'mean_interarrival' => 'nullable|numeric|min:1|max:60',
            'service_min' => 'nullable|numeric|min:0.5|max:30',
            'service_max' => 'nullable|numeric|min:1|max:60',
            'num_servers' => 'nullable|integer|min:1|max:10',
        ]);

        $result = $this->simulationService->runScenario($simulation, array_filter($validated));

        return view('simulation.scenario-result', compact('simulation', 'result'));
    }

    /**
     * API: Get chart data for simulation.
     */
    public function chartData(Simulation $simulation)
    {
        return response()->json([
            'chart' => $this->simulationService->getChartData($simulation),
            'nq' => $this->simulationService->getNQTimelineData($simulation),
        ]);
    }
}
