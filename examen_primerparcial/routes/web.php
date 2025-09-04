<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;

Route::get('/', fn() => redirect()->route('estudiantes.index'));

Route::resource('estudiantes', EstudianteController::class)
    ->only(['index','create','store']);
