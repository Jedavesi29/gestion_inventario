<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Web\ClientWebController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\EmpresaController;
use App\Http\Controllers\Web\EgresoWebController;
use App\Http\Controllers\Web\InvoiceWebController;
use App\Http\Controllers\Web\MovementNoteWebController;
use App\Http\Controllers\Web\ProductWebController;
use App\Http\Controllers\Web\ShipmentWebController;
use App\Http\Controllers\Web\UserWebController;
use Illuminate\Support\Facades\Route;

Route::get('/facturas/validar/{hash}', [InvoiceWebController::class, 'validatePublic'])->name('web.invoices.validate');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/', DashboardController::class)->name('web.dashboard');

    Route::prefix('clientes')->name('web.clients.')->group(function (): void {
        Route::get('/', [ClientWebController::class, 'index'])->name('index');
        Route::get('/crear', [ClientWebController::class, 'create'])->name('create');
        Route::post('/', [ClientWebController::class, 'store'])->name('store');
        Route::get('/{client}', [ClientWebController::class, 'show'])->name('show');
        Route::get('/{client}/editar', [ClientWebController::class, 'edit'])->name('edit');
        Route::put('/{client}', [ClientWebController::class, 'update'])->name('update');
        Route::delete('/{client}', [ClientWebController::class, 'destroy'])->name('destroy');
        Route::post('/{clientId}/movimientos', [MovementNoteWebController::class, 'store'])->name('notes.store');
    });

    Route::prefix('inventario')->name('web.products.')->group(function (): void {
        Route::get('/', [ProductWebController::class, 'index'])->name('index');
        Route::get('/crear', [ProductWebController::class, 'create'])->name('create');
        Route::post('/', [ProductWebController::class, 'store'])->name('store');
        Route::get('/{product}/editar', [ProductWebController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductWebController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductWebController::class, 'destroy'])->name('destroy');
        Route::post('/{product}/add-stock', [ProductWebController::class, 'addStock'])->name('addStock');
    });

    Route::prefix('envios')->name('web.shipments.')->group(function (): void {
        Route::get('/', [ShipmentWebController::class, 'index'])->name('index');
        Route::get('/crear', [ShipmentWebController::class, 'create'])->name('create');
        Route::post('/', [ShipmentWebController::class, 'store'])->name('store');
        Route::get('/{shipment}/imprimir', [ShipmentWebController::class, 'print'])->name('print');
        Route::get('/{shipment}', [ShipmentWebController::class, 'show'])->name('show');
        Route::middleware('admin')->delete('/{shipment}', [ShipmentWebController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('facturas')->name('web.invoices.')->group(function (): void {
        Route::get('/', [InvoiceWebController::class, 'index'])->name('index');
        Route::get('/historial', [InvoiceWebController::class, 'history'])->name('history');
        Route::get('/crear', [InvoiceWebController::class, 'create'])->name('create');
        Route::post('/', [InvoiceWebController::class, 'store'])->name('store');
        Route::get('/{invoice}/imprimir', [InvoiceWebController::class, 'print'])->whereNumber('invoice')->name('print');
        Route::get('/{invoice}/pdf', [InvoiceWebController::class, 'pdf'])->whereNumber('invoice')->name('pdf');
        Route::get('/{invoice}', [InvoiceWebController::class, 'show'])->whereNumber('invoice')->name('show');
        Route::patch('/{invoice}/estado-pago', [InvoiceWebController::class, 'updatePaymentStatus'])->whereNumber('invoice')->name('payment-status');
        Route::delete('/{invoice}', [InvoiceWebController::class, 'destroy'])->whereNumber('invoice')->name('destroy');
    });

    Route::prefix('egresos')->name('web.egresos.')->group(function (): void {
        Route::get('/', [EgresoWebController::class, 'index'])->name('index');
        Route::get('/crear', [EgresoWebController::class, 'create'])->name('create');
        Route::post('/', [EgresoWebController::class, 'store'])->name('store');
        Route::get('/{egreso}/editar', [EgresoWebController::class, 'edit'])->name('edit');
        Route::put('/{egreso}', [EgresoWebController::class, 'update'])->name('update');
        Route::get('/{egreso}', [EgresoWebController::class, 'show'])->name('show');
        Route::delete('/{egreso}', [EgresoWebController::class, 'destroy'])->name('destroy');
    });

    Route::middleware('admin')->prefix('configuracion/empresa')->name('web.company.')->group(function (): void {
        Route::get('/', [EmpresaController::class, 'edit'])->name('edit');
        Route::put('/', [EmpresaController::class, 'update'])->name('update');
    });

    Route::middleware('admin')->prefix('usuarios')->name('web.users.')->group(function (): void {
        Route::get('/', [UserWebController::class, 'index'])->name('index');
        Route::get('/crear', [UserWebController::class, 'create'])->name('create');
        Route::post('/', [UserWebController::class, 'store'])->name('store');
        Route::get('/{user}/editar', [UserWebController::class, 'edit'])->name('edit');
        Route::put('/{user}', [UserWebController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserWebController::class, 'destroy'])->name('destroy');
    });
});
