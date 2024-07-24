<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'landing-page');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'onboard'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::view('onboard', 'onboard',)->middleware('auth')->name('onboard');
Volt::route('profile-filling', 'pages.profile-filling')->middleware('auth')->name('profile-filling');

require __DIR__ . '/auth.php';
