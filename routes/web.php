<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExceptionController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ScenarioController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (Tailored for Admin, Operator, Customer)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipments & Tracking (Accessible to all roles, tenant-isolated for Customer)
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');

    // Exceptions
    Route::get('/exceptions', [ExceptionController::class, 'index'])->name('exceptions.index');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    // Logistics Ops (Admin & Operator only)
    Route::middleware('role:admin,operator')->group(function () {
        Route::get('/carriers', [CarrierController::class, 'index'])->name('carriers.index');
        Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
    });

    // Governance & Administration (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/scenarios', [ScenarioController::class, 'index'])->name('scenarios.index');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});
