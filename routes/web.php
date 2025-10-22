<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\AlumnosController;


Route::resource('alumnos', AlumnosController::class);

Route::post('/alumnos/store', [AlumnosController::class, 'store'])->name('alumnos.store');

