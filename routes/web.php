<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/producto', function () {
    return view('producto');
    })->name('producto');

Route::get('categoria', [CategoriaController::class, 'index'])->name('categoria');