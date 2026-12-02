<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingEventController;
use App\Http\Controllers\ExceptionController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\CurrencyConverterController;
use Illuminate\Support\Facades\Route;

// Public Homepage & Public Resi Tracking (Without Login)
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('home');

Route::get('/track', [PublicTrackingController::class, 'index'])->name('public.track');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipments
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])->name('shipments.show');
    Route::get('/shipments/{shipment}/edit', [ShipmentController::class, 'edit'])->name('shipments.edit');
    Route::put('/shipments/{shipment}', [ShipmentController::class, 'update'])->name('shipments.update');
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])->name('shipments.destroy');

    // Tracking
    Route::post('/shipments/{shipment}/tracking', [TrackingEventController::class, 'store'])->name('tracking.store');

    // Exceptions
    Route::get('/exceptions', [ExceptionController::class, 'index'])->name('exceptions.index');
    Route::post('/shipments/{shipment}/exceptions', [ExceptionController::class, 'store'])->name('exceptions.store');
    Route::patch('/exceptions/{exception}', [ExceptionController::class, 'update'])->name('exceptions.update');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');

    // Export Reports (Operator & Admin)
    Route::get('/reports/export', [ReportExportController::class, 'exportCsv'])->name('reports.export');

    // Currency Converter & Regional Weather Ping Tool (Accessible to all authenticated users)
    Route::get('/currency', [CurrencyConverterController::class, 'index'])->name('currency.index');
    Route::get('/currency/weather-ping', [CurrencyConverterController::class, 'weatherPing'])->name('currency.weather-ping');

    // Master Data & User Administration (Admin Only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/users', [UserManagementController::class, 'index'])->name('admin.users.index');
        Route::post('/admin/users', [UserManagementController::class, 'store'])->name('admin.users.store');
        Route::patch('/admin/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('admin.users.update-role');
        Route::delete('/admin/users/{user}', [UserManagementController::class, 'destroy'])->name('admin.users.destroy');

        Route::get('/admin/carriers', [MasterDataController::class, 'carriersIndex'])->name('admin.carriers');
        Route::post('/admin/carriers', [MasterDataController::class, 'carrierStore'])->name('admin.carriers.store');
        Route::get('/admin/locations', [MasterDataController::class, 'locationsIndex'])->name('admin.locations');
        Route::post('/admin/locations', [MasterDataController::class, 'locationStore'])->name('admin.locations.store');
        Route::get('/admin/audit-logs', [MasterDataController::class, 'auditLogsIndex'])->name('admin.audit-logs');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
