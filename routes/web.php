<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Chart-only JSON payload (range-scoped), separate path so it never collides with /dashboard
    Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chart-data');

    // Punto de venta (terminal POS, separada de la lista de ventas)
    Route::get('/pos', [PosController::class, 'create'])->name('pos');

    // CRUDs de Recursos (acceso para admin y vendedor)
    Route::resource('products', ProductController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('sales', SaleController::class);

    // Recursos restringidos al rol admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('suppliers', SupplierController::class);
        Route::resource('purchases', PurchaseController::class);

        // Configuración de la aplicación (IVA y descuentos por tier)
        Route::get('/settings', [SettingController::class, 'show'])->name('settings.show');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Reportes (con exportación a PDF)
        Route::get('/reports/sales', [ReportController::class, 'index'])->name('reports.sales');
        Route::get('/reports/sales/pdf', [ReportController::class, 'pdf'])->name('reports.sales.pdf');
    });

    // Perfil de usuario (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/ui/toggle-nav', function () {
    $current = session('nav_style', config('ui.nav_style', 'dock'));
    $new = $current === 'dock' ? 'sidebar' : 'dock';
    session(['nav_style' => $new]);
    return back();
})->name('ui.toggle-nav');

require __DIR__.'/auth.php';
