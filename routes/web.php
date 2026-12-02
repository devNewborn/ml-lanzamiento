<?php

use App\Http\Controllers\LanzamientoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LanzamientoController::class, 'index'])->name('start');
Route::get('/estado', [LanzamientoController::class, 'state'])->name('state');
