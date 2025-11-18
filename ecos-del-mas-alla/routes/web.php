<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParanormalController;

/*
|--------------------------------------------------------------------------
| Rutas de la Aplicación Paranormal
|--------------------------------------------------------------------------
*/

Route::get('/', [ParanormalController::class, 'index'])->name('home');
Route::get('/banda', [ParanormalController::class, 'banda'])->name('banda');
Route::get('/galeria', [ParanormalController::class, 'galeria'])->name('galeria');
