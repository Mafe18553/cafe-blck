<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Página principal de Café BLCK CO
Route::get('/', [HomeController::class, 'index'])->name('inicio');
