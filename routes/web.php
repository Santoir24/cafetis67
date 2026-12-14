<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pppp', function () {
    return view('master');
});

Route::get('/ordenarProductos', 
    [ProductoController::class, 'getProductos']);
