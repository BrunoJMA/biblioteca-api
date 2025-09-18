<?php

use App\Http\Controllers\LibroController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

//localhost:<port>/api/libros
Route::apiResource('libros', LibroController::class);
Route::apiResource('usuarios', UsuarioController::class);