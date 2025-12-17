<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GtvResidenciaController;

// Página principal
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// CRUD de Residencias (Web)
Route::resource('residencias', GtvResidenciaController::class);

