<?php

use App\Http\Controllers\Auth\RecuperacionController;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\Auth\SesionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest:cliente')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [SesionController::class, 'store'])->name('login.store');
    Route::view('/registro', 'auth.registro')->name('registro');
    Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');

    Route::view('/recuperar-contrasena', 'auth.recuperar')->name('password.request');
    Route::post('/recuperar-contrasena', [RecuperacionController::class, 'enviar'])
        ->name('password.email');
    Route::get('/restablecer-contrasena/{token}', fn (string $token) => response()->view('auth.restablecer', ['token' => $token])
        ->withHeaders(['Cache-Control' => 'no-store', 'Referrer-Policy' => 'no-referrer']))
        ->name('password.reset');
    Route::post('/restablecer-contrasena', [RecuperacionController::class, 'actualizar'])
        ->name('password.update');
});

Route::middleware('auth:cliente')->group(function () {
    Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');
    Route::get('/perfil', [PerfilController::class, 'show'])->name('perfil');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::put('/perfil/contrasena', [PerfilController::class, 'password'])->name('perfil.password');
});
