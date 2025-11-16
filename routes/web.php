<?php

use Illuminate\Support\Facades\Route;

Route::controller(\App\Http\Controllers\CaptchaController::class)->group(function () {
    Route::get('/','index')->name('captcha');
    Route::get('create','create')->name('captcha.create');
    Route::post('store','store')->name('captcha.store');
});

