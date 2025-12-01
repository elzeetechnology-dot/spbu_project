<?php 
// routes/api.php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// --- NAMESPACE DEFINITIONS ---
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\PasswordResetLinkController;
use App\Http\Controllers\Api\NewPasswordController;
use App\Http\Controllers\Api\TankController;
use App\Http\Controllers\Api\TankDeliveryController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\AdjustmentController;

/*
|--------------------------------------------------------------------------
| Public Routes (Akses Tanpa Token) 🔓
|--------------------------------------------------------------------------
*/

// 1. Autentikasi Login
Route::post('/login', [AuthController::class, 'login'])->name('login');

// 2. Forgot & Reset Password
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
    ->middleware('guest')
    ->name('password.email');

Route::post('/reset-password', [NewPasswordController::class, 'store'])
    ->middleware('guest')
    ->name('password.update');

/*
|--------------------------------------------------------------------------
| Protected Routes (Akses Dengan Sanctum Token) 🔒
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    
    // --- AUTH & USER INFO ---
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // --- DASHBOARD & REPORTS (Middlewares Applied) ---
    
    // Dashboard Utama (Akses universal untuk user aktif)
    Route::get('/dashboard', [PageController::class, 'dashboard'])
        ->middleware('role:administrator,supervisor,operator');
    
    // Data Real-time untuk Grafik Trend Penjualan/Keuntungan
    Route::get('/dashboard/sales-trend', [DashboardController::class, 'salesTrend'])
        ->middleware('role:administrator,supervisor,operator'); 
    
    // Absensi
    Route::get('/absensi', [PageController::class, 'absensi'])
        ->middleware('role:administrator,operator');

    // Report Keuntungan (Khusus Admin)
    Route::get('/report-keuntungan', [PageController::class, 'reportKeuntungan'])
        ->middleware('role:administrator');

    // Manajemen User
    Route::get('/manajemen-user', [PageController::class, 'manajemenUser'])
        ->middleware('role:administrator,supervisor');
    
    // --- INVENTORY, TANK & DELIVERY ---
    
    // List Tanks
    Route::get('/tanks', [TankController::class, 'index'])
        ->middleware('role:administrator,supervisor,operator');

    // Update Stok Tank (Manual/Koreksi)
    Route::put('/tanks/{tank}/stock', [TankController::class, 'updateStock'])
        ->middleware('role:administrator,supervisor,operator'); // Perlu otorisasi stok

    // Simpan transaksi tank masuk/keluar (Delivery)
    Route::post('/tank-delivery', [TankDeliveryController::class, 'store'])
        ->middleware('role:administrator,supervisor,operator');

    // List Semua Deliveries
    Route::get('/deliveries', [TankDeliveryController::class, 'index']) 
        ->middleware('role:administrator,supervisor,operator');

    // Monitor (Asumsi ini adalah endpoint real-time tank monitoring)
    Route::get('/monitors', [TankDeliveryController::class, 'monitors'])
        ->middleware('role:administrator,supervisor,operator');

    // --- TRANSACTIONS ---
    Route::post('/transactions', [TransactionController::class, 'store'])
        ->middleware('role:administrator,supervisor,operator');

    Route::get('/transactions/report', [TransactionController::class, 'report'])
        ->middleware('role:administrator,supervisor,operator');

    // --- ADJUSTMENT (Laporan Penyesuaian Barang) ---
    // Endpoint ini harus dijaga oleh otorisasi Sanctum dan Role
    Route::get('/adjustments/{noRef}', [AdjustmentController::class, 'getDetail'])
        ->middleware('role:administrator,supervisor'); // Asumsi hanya Admin/Supervisor yang bisa akses laporan ini
    
});