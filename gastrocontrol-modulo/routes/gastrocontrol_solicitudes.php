<?php

use App\Http\Controllers\Admin\FacturaSarController;
use App\Http\Controllers\Admin\SolicitudAdminController;
use Illuminate\Support\Facades\Route;

// Ajusta el middleware al guard/permisos de empleados que ya use GastroControl.
Route::middleware(['web', 'auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/solicitudes', [SolicitudAdminController::class, 'index'])->name('solicitudes.index');
    Route::get('/solicitudes/{solicitud}', [SolicitudAdminController::class, 'show'])->whereNumber('solicitud')->name('solicitudes.show');
    Route::post('/solicitudes/{solicitud}/aprobar', [SolicitudAdminController::class, 'aprobar'])->whereNumber('solicitud')->name('solicitudes.aprobar');
    Route::post('/solicitudes/{solicitud}/rechazar', [SolicitudAdminController::class, 'rechazar'])->whereNumber('solicitud')->name('solicitudes.rechazar');
    Route::post('/solicitudes/{solicitud}/factura', [FacturaSarController::class, 'emitir'])->whereNumber('solicitud')->name('facturas.emitir');
    Route::get('/facturas/{factura}', [FacturaSarController::class, 'show'])->whereNumber('factura')->name('facturas.show');
});
