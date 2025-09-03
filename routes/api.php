<?php

use Illuminate\Support\Facades\Route;

// Rutas CRUD para productos (API REST)
Route::apiResource('productos', App\Http\Controllers\ProductoController::class);
