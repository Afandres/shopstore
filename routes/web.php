<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('welcome');
});

// Seguridad de sanctum validacion de autenticacion de usuario
Route::middleware(['auth:sanctum',config('jetstream.auth_session'),'verified',])->group(function () { 

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::controller(CategoryController::class)->group(function () {

        Route::get('/category/index', 'index')->name('category.index'); 

    });



});
