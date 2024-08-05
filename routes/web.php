<?php

use Livewire\Volt\Volt;

Volt::route('/', 'pages.auth.login');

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

Volt::route('your-test', 'pages.panel.your-test')
    ->middleware('auth')
    ->name('test');

require __DIR__ . '/auth.php';
