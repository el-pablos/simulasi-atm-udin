<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimulationController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Landing Page (Public)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Dashboard & Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Simulasi - hanya admin & operator (HARUS DIDEFINISIKAN LEBIH DULU dari route dengan parameter)
    Route::middleware('role:admin,operator')->group(function () {
        Route::get('/simulation/create', [SimulationController::class, 'create'])->name('simulation.create');
        Route::post('/simulation', [SimulationController::class, 'store'])->name('simulation.store');
        Route::post('/simulation/{simulation}/rerun', [SimulationController::class, 'rerun'])->name('simulation.rerun');
        Route::delete('/simulation/{simulation}', [SimulationController::class, 'destroy'])->name('simulation.destroy');
        
        // Skenario what-if
        Route::get('/simulation/{simulation}/scenario', [SimulationController::class, 'scenario'])->name('simulation.scenario');
        Route::post('/simulation/{simulation}/scenario', [SimulationController::class, 'runScenario'])->name('simulation.runScenario');
    });

    // Simulasi - semua role bisa lihat (route dengan parameter harus setelah route spesifik)
    Route::get('/simulation', [SimulationController::class, 'index'])->name('simulation.index');
    Route::get('/simulation/{simulation}', [SimulationController::class, 'show'])->name('simulation.show');
    Route::get('/simulation/{simulation}/export', [SimulationController::class, 'export'])->name('simulation.export');
    Route::get('/api/simulation/{simulation}/chart', [SimulationController::class, 'chartData'])->name('simulation.chart');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
});

require __DIR__.'/auth.php';
