<?php

use App\Http\Controllers\CatalogoController;
use Illuminate\Support\Facades\Route;

Route::get('/menu', [CatalogoController::class, 'index'])->name('catalogo.index');
