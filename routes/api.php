<?php

use App\Modules\Clientes\Controllers\ClientController;
use App\Modules\Envios\Controllers\ShipmentController;
use App\Modules\Inventario\Controllers\ProductController;
use App\Modules\Notas\Controllers\MovementNoteController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->prefix('v1')->group(function (): void {
    Route::apiResource('clients', ClientController::class);
    Route::get('clients/{clientId}/movement-notes', [MovementNoteController::class, 'index']);
    Route::post('clients/{clientId}/movement-notes', [MovementNoteController::class, 'store']);

    Route::apiResource('products', ProductController::class);

    Route::get('shipments', [ShipmentController::class, 'index']);
    Route::post('shipments', [ShipmentController::class, 'store']);
    Route::get('shipments/{id}', [ShipmentController::class, 'show']);
});
