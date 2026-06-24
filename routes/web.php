<?php

use App\Http\Controllers\BuildingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\MeterReadingController;
use App\Http\Controllers\OccupancyController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalContractController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\ServiceFeeController;
use App\Http\Controllers\TelegramController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UtilityRateController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('dashboard'));

Route::get('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['km', 'en', 'zh'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('locale.switch');

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Property Management
    Route::resource('buildings', BuildingController::class);
    Route::resource('room-types', RoomTypeController::class)->except(['show']);
    Route::resource('rooms', RoomController::class);

    // Tenant & Contract Management
    Route::resource('tenants', TenantController::class);
    Route::resource('contracts', RentalContractController::class);

    // Occupancy / Room Assignment
    Route::get('/occupancy', [OccupancyController::class, 'index'])->name('occupancy.index');
    Route::post('/occupancy/check-in', [OccupancyController::class, 'checkIn'])->name('occupancy.check-in');
    Route::post('/occupancy/{assignment}/check-out', [OccupancyController::class, 'checkOut'])->name('occupancy.check-out');
    Route::post('/occupancy/{assignment}/transfer', [OccupancyController::class, 'transfer'])->name('occupancy.transfer');

    // Utility & Billing
    Route::resource('utility-rates', UtilityRateController::class);
    Route::resource('meter-readings', MeterReadingController::class);
    Route::resource('service-fees', ServiceFeeController::class);
    Route::resource('invoices', InvoiceController::class);
    Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
    Route::resource('payments', PaymentController::class);

    // Maintenance
    Route::resource('maintenance', MaintenanceRequestController::class);

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/monthly-income', [ReportController::class, 'monthlyIncome'])->name('reports.monthly-income');
    Route::get('/reports/unpaid-invoices', [ReportController::class, 'unpaidInvoices'])->name('reports.unpaid-invoices');
    Route::get('/reports/utility-usage', [ReportController::class, 'utilityUsage'])->name('reports.utility-usage');
    Route::get('/reports/room-status', [ReportController::class, 'roomStatus'])->name('reports.room-status');
    Route::get('/reports/tenants', [ReportController::class, 'tenantReport'])->name('reports.tenants');
    Route::get('/reports/payments', [ReportController::class, 'paymentReport'])->name('reports.payments');

    // Users & Roles
    Route::resource('users', UserController::class);

    // Telegram Bot admin
    Route::get('/telegram', [TelegramController::class, 'index'])->name('telegram.index');
    Route::post('/telegram/set-webhook', [TelegramController::class, 'setWebhook'])->name('telegram.set-webhook');
    Route::post('/telegram/delete-webhook', [TelegramController::class, 'deleteWebhook'])->name('telegram.delete-webhook');
    Route::post('/telegram/send-test', [TelegramController::class, 'sendTest'])->name('telegram.send-test');
});

// Telegram webhook — outside auth; CSRF exempted via bootstrap/app.php
Route::post('/telegram/webhook', [TelegramController::class, 'webhook'])
    ->name('telegram.webhook');

require __DIR__ . '/auth.php';
