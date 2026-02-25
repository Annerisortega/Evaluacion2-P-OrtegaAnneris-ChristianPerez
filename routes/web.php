<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductoController;

use App\Http\Controllers\CategoriaController;

Route::resource('productos', ProductoController::class);

Route::resource('categorias', CategoriaController::class);




