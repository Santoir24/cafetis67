<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pppp', function () {
    return view('master');
});

Route::get('/ppppp/{id}', [ProductoController::class, 'editar'])
    ->name('editar');

Route::put('/actualizar/{id}', [ProductoController::class, 'actualizar'])
    ->name('actualizar');