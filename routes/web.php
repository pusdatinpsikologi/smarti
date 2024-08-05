<?php

use Illuminate\Support\Facades\Route;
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

Volt::route('your-test', 'pages.panel.tests-section.your-test')
    ->middleware('auth')
    ->name('your-test');

Volt::route('your-test/{id}', 'pages.panel.tests-section.test-detail')
    ->middleware('auth')
    ->name('test-detail/{id}');

require __DIR__ . '/auth.php';
