<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::view('/', 'landing-page');

Volt::route('dashboard', 'pages.panel.dashboard')
    ->middleware(['auth', 'verified', 'onboard'])
    ->name('dashboard');

Volt::route('profile', 'pages.panel.profile')
    ->middleware(['auth'])
    ->name('profile');

Volt::route('onboard', 'pages.onboard.content')
    ->middleware('auth')
    ->name('onboard');

Volt::route('profile-filling', 'pages.onboard.profile-filling')
    ->middleware('auth')
    ->name('profile-filling');

require __DIR__ . '/auth.php';
