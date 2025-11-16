<?php

use Illuminate\Support\Facades\Route;

Route::controller(\App\Http\Controllers\CaptchaController::class)->middleware('auth')->group(function () {
    Route::get('/','index')->name('captcha');
    Route::get('create','create')->name('captcha.create');
    Route::post('store','store')->name('captcha.store');
});


Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
