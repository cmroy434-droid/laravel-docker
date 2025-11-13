<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\SettingController;
use App\Models\Client;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;

// Include authentication routes
require __DIR__.'/auth.php';

// Home page - redirect or show dashboard
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    // If not authenticated, redirect to login
    return redirect('/login');
})->name('home');

Route::middleware(['auth','audit'])->group(function() {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('clients', ClientController::class);
    Route::get('clients/{client}', [ClientController::class, 'show'])->name('clients.show');

    Route::resource('leads', LeadController::class)->except(['show']);
    Route::get('leads/kanban', [LeadController::class, 'kanban'])->name('leads.kanban');
    Route::post('leads/{lead}/move', [LeadController::class, 'move'])->name('leads.move');

    Route::resource('activities', ActivityController::class)->only(['store','destroy']);

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    Route::post('import', [ImportExportController::class, 'import'])->name('import');
    Route::get('export', [ImportExportController::class, 'export'])->name('export');
});

// Data exposure testing: simulated insecure endpoint (toggle-controlled)
Route::get('/insecure/clients', function() {
    abort_unless(optional(Setting::first())->simulate_insecure_endpoint, 404);
    return Client::limit(10)->get();
});
