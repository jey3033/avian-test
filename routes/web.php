<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/api/dashboard', [App\Http\Controllers\DashboardController::class, 'index']);
Route::get('/api/dashboard/machine/{id}', [App\Http\Controllers\DashboardController::class, 'getMachineData']);
Route::get('/api/production-orders', [App\Http\Controllers\DashboardController::class, 'getProductionOrders']);
Route::post('/api/production-results', [App\Http\Controllers\DashboardController::class, 'endProductionOrder']);
