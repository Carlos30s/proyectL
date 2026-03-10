<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactoController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/contacto', function () {
    return view('contacto');
});


Route::get('/contacto', function () {
    return view('contacto');
});

Route::post('/contacto', [ContactoController::class, 'store']);