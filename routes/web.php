<?php

use App\Http\Controllers\LanzamientoController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;


Route::get('/', [LanzamientoController::class, 'index'])->name('start');
Route::get('/estado', [LanzamientoController::class, 'state'])->name('state');

Route::prefix('menu')->name('menu.')->controller(ProductoController::class)->group(function () {
    Route::get('/', 'index')->name('list');
    Route::get('/categoria/{categoria:slug}', 'listByCategory')->name('categoria');
    Route::get('/{producto:slug}', 'show')->where('producto', '[a-z0-9-]+')->name('producto');
});
