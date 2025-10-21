<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\AlumnosController;

Route::get('/', [AlumnosController::class, 'index']);
Route::resource('alumnos', AlumnosController::class);


// Route::get('/alumnos/crear', [AlumnosController::class, 'crear'])´->name('alumnos.crear');