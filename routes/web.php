<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'landing-page');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'onboard'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::view('onboard', 'onboard')->name('onboard');

require __DIR__.'/auth.php';
