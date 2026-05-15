<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminRemoteCommandController;
use App\Http\Controllers\AdminSystemSettingController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\FleetController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ChargingStationController;
use App\Http\Controllers\Admin\SearchController;

// ==========================================
// PUBLIC ROUTES
// ==========================================
Route::get('/search', [SearchController::class, 'index'])->name('global.search');
Route::get('/', function () {
    // If the user is already logged in, send them to their specific dashboard
    if (auth()->check()) {
        return auth()->user()->isAdmin() 
            ? redirect()->route('admin.dashboard') 
            : redirect()->route('dashboard');
    }
    
    // If they are not logged in, force them to the login page
    return redirect()->route('login');
})->name('home');
Route::get('/fleet', [FleetController::class, 'index'])->name('fleet.index');
Route::get('/fleet/{vehicle}', [FleetController::class, 'show'])->name('fleet.show');
Route::post('/bookings/calculate-quote', [BookingController::class, 'calculateQuote'])->name('bookings.quote');
Route::post('/bookings/calculate-quote', [BookingController::class, 'calculateQuote'])->name('bookings.quote');
Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
// ==========================================
// GUEST ROUTES (Authentication)
// ==========================================
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

// ==========================================
// AUTHENTICATED USER ROUTES
// ==========================================
Route::middleware('auth')->group(function (): void {
    Route::patch('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
    Route::get('/help-center', [App\Http\Controllers\HelpCenterController::class, 'index'])->name('help-center');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Customer Only Routes
    Route::middleware('role:customer')->group(function (): void {
        Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
        Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    });
});

// ==========================================
// ADMIN ONLY ROUTES
// ==========================================
Route::middleware(['auth', 'role:admin'])->group(function (): void {
    
    // General Dashboard & Reports
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/live-map', [App\Http\Controllers\Admin\LiveMapController::class, 'index'])->name('admin.live-map');
    Route::get('/admin/earnings', [App\Http\Controllers\Admin\EarningsReportController::class, 'index'])->name('admin.earnings');
    Route::get('/admin/earnings/csv', [App\Http\Controllers\Admin\EarningsReportController::class, 'downloadCsv'])->name('admin.earnings.csv');
    Route::get('/admin/customers', [App\Http\Controllers\Admin\CustomerManagementController::class, 'index'])->name('admin.customers');
    Route::post('/admin/customers/invite', [App\Http\Controllers\Admin\CustomerManagementController::class, 'invite'])->name('admin.customers.invite');
    Route::post('/admin/customers/{customer}/toggle-ban', [App\Http\Controllers\Admin\CustomerManagementController::class, 'toggleBan'])->name('admin.customers.toggle-ban');
    Route::delete('/admin/customers/{customer}', [App\Http\Controllers\Admin\CustomerManagementController::class, 'destroy'])->name('admin.customers.destroy');
    
    // Vehicle & System Management
    Route::get('/admin/vehicles/create', [App\Http\Controllers\Admin\VehicleController::class, 'create'])->name('admin.vehicles.create');
    Route::post('/admin/vehicles', [App\Http\Controllers\Admin\VehicleController::class, 'store'])->name('admin.vehicles.store');
    Route::post('/admin/remote-commands', [AdminRemoteCommandController::class, 'store'])->name('admin.remote-commands.store');
    Route::post('/admin/settings/v2g', [AdminSystemSettingController::class, 'updateV2g'])->name('admin.settings.v2g');

    // Maintenance Management
    Route::get('/admin/maintenance', [App\Http\Controllers\Admin\MaintenanceController::class, 'index'])->name('admin.maintenance');
    Route::get('/admin/maintenance/download-log', [App\Http\Controllers\Admin\MaintenanceController::class, 'downloadLog'])->name('admin.maintenance.download-log');
    Route::get('/admin/maintenance/schedule', [App\Http\Controllers\Admin\MaintenanceController::class, 'schedule'])->name('admin.maintenance.schedule');
    Route::post('/admin/maintenance/schedule', [App\Http\Controllers\Admin\MaintenanceController::class, 'storeSchedule'])->name('admin.maintenance.store-schedule');
    Route::get('/admin/maintenance/{vehicle}/manage', [App\Http\Controllers\Admin\MaintenanceController::class, 'manage'])->name('admin.maintenance.manage');
    Route::post('/admin/maintenance/{vehicle}/toggle-status', [App\Http\Controllers\Admin\MaintenanceController::class, 'toggleStatus'])->name('admin.maintenance.toggle-status');

    // Charging Station Management
    Route::get('/admin/charging-stations', [ChargingStationController::class, 'index'])->name('admin.charging-stations');
    Route::get('/admin/charging-stations/create', [ChargingStationController::class, 'create'])->name('admin.charging-stations.create');
    Route::post('/admin/charging-stations', [ChargingStationController::class, 'store'])->name('admin.charging-stations.store'); 
    Route::get('/admin/charging-stations/{station}/edit', [ChargingStationController::class, 'edit'])->name('admin.charging-stations.edit');
    Route::put('/admin/charging-stations/{station}', [ChargingStationController::class, 'update'])->name('admin.charging-stations.update'); 
    Route::delete('/admin/charging-stations/{station}', [ChargingStationController::class, 'destroy'])->name('admin.charging-stations.destroy');

});