<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\AlumnosController;


Route::get('/alumnos/index', [AlumnosController::class, 'index'])->name('alumnos.index');