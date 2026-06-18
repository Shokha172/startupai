<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// For hackathon MVP, we mock the auth middleware
Route::prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/future', [DashboardController::class, 'generateFuture'])->name('dashboard.future');
    Route::post('/roadmap', [DashboardController::class, 'generateRoadmap'])->name('dashboard.roadmap');
});

// Admin Panel Routes
Route::prefix('admin')->group(function () {
    Route::get('/', function() { return "Admin Dashboard"; })->name('admin.dashboard');
    Route::get('/users', function() { return "Manage Users"; })->name('admin.users');
    Route::get('/analytics', function() { return "AI Analytics"; })->name('admin.analytics');
    Route::get('/reports', function() { return "PDF Reports"; })->name('admin.reports');
});
