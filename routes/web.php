<?php

use App\Http\Controllers\LabelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Panel;
use Illuminate\Support\Facades\Route;

//Pública
Route::get('/', HomeController::class)->name('home');

Route::get('/etiquetes/{label}', [LabelController::class, 'show'])
    ->whereNumber('label')
    ->name('labels.show');

//Login y registro
Route::view('/accedir', 'auth.login')->name('login');

Route::view('/registre', 'auth.register')->name('register');

//Panel privado
Route::prefix('panell')->name('panel.')->group(function () {
    Route::redirect('/', 'panell/etiquetes')->name('index');

    Route::get('/etiquetes', [Panel\LabelController::class, 'index'])->name('labels.index');
});
