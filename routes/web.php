<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\CashiWebhookController;
use App\Http\Controllers\ProfileController as BaseProfileController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\NotificationController as CustomerNotificationController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\LandingController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');
Route::get('/webhooks/cashi', fn () => response('Cashi webhook endpoint aktif. Gunakan metode POST untuk notifikasi pembayaran.', 200))
    ->name('webhooks.cashi.health');
Route::post('/webhooks/cashi', CashiWebhookController::class)->name('webhooks.cashi');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('customer.dashboard');
    })->name('dashboard');

    Route::get('/profile', [BaseProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [BaseProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [BaseProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware([EnsureRole::class . ':admin'])
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

            Route::resource('customers', CustomerController::class)
                ->except(['create', 'edit', 'show']);

            Route::resource('services', AdminServiceController::class)
                ->except(['create', 'edit', 'show']);

            Route::resource('testimonials', TestimonialController::class)
                ->except(['create', 'edit', 'show']);

            Route::resource('orders', AdminOrderController::class)
                ->only(['index', 'store', 'show', 'update', 'destroy']);
            Route::post('orders/{order}/verify-payment', [AdminOrderController::class, 'verifyPayment'])
                ->name('orders.verify-payment');

            Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
            Route::get('reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');
        });

    Route::middleware([EnsureRole::class . ':pelanggan'])
        ->prefix('app')
        ->name('customer.')
        ->group(function () {
            Route::get('/dashboard', CustomerDashboardController::class)->name('dashboard');
            Route::get('/services', [CustomerOrderController::class, 'services'])->name('services');
            Route::post('/notifications/read-all', [CustomerNotificationController::class, 'readAll'])->name('notifications.read-all');
            Route::post('/notifications/{notification}/read', [CustomerNotificationController::class, 'read'])->name('notifications.read');

            Route::resource('orders', CustomerOrderController::class)
                ->only(['index', 'store', 'show']);
            Route::get('orders/{order}/checkout', [CustomerOrderController::class, 'checkout'])->name('orders.checkout');
            Route::post('orders/{order}/pay', [CustomerOrderController::class, 'pay'])->name('orders.pay');
            Route::get('orders/{order}/receipt', [CustomerOrderController::class, 'receipt'])->name('orders.receipt');
            Route::get('orders/{order}/status', [CustomerOrderController::class, 'status'])->name('orders.status');

            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        });
});

require __DIR__ . '/auth.php';
