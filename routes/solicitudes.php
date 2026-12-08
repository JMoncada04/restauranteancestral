<?php

use App\Http\Controllers\CarritoController;
use App\Http\Controllers\SolicitudController;
use Illuminate\Support\Facades\Route;

Route::prefix('carrito')->name('carrito.')->group(function () {
    Route::get('/', [CarritoController::class, 'index'])->name('index');
    Route::post('/', [CarritoController::class, 'agregar'])->name('agregar');
    Route::patch('/{platillo}', [CarritoController::class, 'actualizar'])->whereNumber('platillo')->name('actualizar');
    Route::delete('/{platillo}', [CarritoController::class, 'quitar'])->whereNumber('platillo')->name('quitar');
    Route::delete('/', [CarritoController::class, 'vaciar'])->name('vaciar');
});

Route::middleware('auth:cliente')->prefix('pedidos')->name('pedidos.')->group(function () {
    Route::get('/', [SolicitudController::class, 'index'])->name('index');
    Route::post('/', [SolicitudController::class, 'store'])->middleware('throttle:10,1')->name('store');
    Route::get('/{solicitud}', [SolicitudController::class, 'show'])->whereNumber('solicitud')->name('show');
    Route::patch('/{solicitud}/cancelar', [SolicitudController::class, 'cancelar'])->whereNumber('solicitud')->name('cancelar');
});
