<?php

use App\Http\Controllers\LabelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Panel;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;

//Pública
Route::get('/', HomeController::class)->name('home');

Route::get('/etiquetes/{label}', [LabelController::class, 'show'])
    ->whereNumber('label')
    ->name('labels.show');

//Login y registro
Route::view('/accedir', 'auth.login')->name('login');
Route::post('/accedir', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('/eixir', [LoginController::class, 'logout'])->name('logout');

Route::view('/registre', 'auth.register')->name('register');

//Panel privado
Route::prefix('panell')->name('panel.')->group(function () {
    Route::redirect('/', 'panell/etiquetes')->name('index');

    Route::resource('etiquetes', Panel\LabelController::class)
        ->except(['show'])
        ->parameters(['etiquetes' => 'label'])
        ->names('labels');
});

Route::post('/registre', [RegisterController::class, 'store'])->name('register.store');
