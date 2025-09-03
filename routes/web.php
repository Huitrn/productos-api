<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

// Rutas CRUD para productos
Route::resource('productos', App\Http\Controllers\ProductoController::class);
