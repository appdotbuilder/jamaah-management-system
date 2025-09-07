<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JamaahController;
use App\Http\Controllers\FinancialTransactionController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/health-check', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
    ]);
})->name('health-check');

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Jamaah Management
    Route::resource('jamaah', JamaahController::class);
    
    // Financial Transactions
    Route::resource('financial-transactions', FinancialTransactionController::class);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
