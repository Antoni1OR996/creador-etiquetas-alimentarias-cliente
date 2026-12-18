<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Panel;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/etiquetes/{label}', [LabelController::class, 'show'])
    ->whereNumber('label')
    ->name('labels.show');

Route::middleware('guest')->group(function () {
    Route::view('/accedir', 'auth.login')->name('login');
    Route::post('/accedir', [LoginController::class, 'authenticate'])->name('login.authenticate');
    Route::view('/registre', 'auth.register')->name('register');
    Route::post('/registre', [RegisterController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/eixir', [LoginController::class, 'logout'])->name('logout');

    Route::prefix('panell')->name('panel.')->group(function () {
        Route::redirect('/', '/panell/etiquetes')->name('index');

        Route::resource('etiquetes', Panel\LabelController::class)
            ->except(['show'])
            ->parameters(['etiquetes' => 'label'])
            ->names('labels');
    });
});

Route::fallback(fn() => abort(404));
