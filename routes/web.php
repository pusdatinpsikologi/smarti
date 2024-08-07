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

Volt::route('my-test', 'pages.panel.test-section.my-test')
    ->middleware('auth')
    ->name('my-test');

Volt::route('my-test/{id}/detail', 'pages.panel.test-section.detail')
    ->middleware('auth')
    ->name('my-test/{id}/detail');

Volt::route('my-test/{id}/preparation', 'pages.panel.test-section.preparation')
    ->middleware('auth')
    ->name('my-test/{id}/preparation');

Volt::route(
    'my-test/{id}/subtest/{subtestId}/instructions',
    'pages.panel.test-section.instructions'
)
    ->middleware('auth')
    ->name('my-test/{id}/subtest/{subtestId}/instructions');

Volt::route(
    'my-test/{id}/subtest/{subtestId}',
    'pages.panel.test-section.subtest'
)
    ->middleware('auth')
    ->name('my-test/{id}/subtest/{subtestId}');

Volt::route(
    'my-test/{id}/subtest/{subtestId}/results',
    'pages.panel.test-section.results'
)
    ->middleware('auth')
    ->name('my-test/{id}/subtest/{subtestId}/results');

require __DIR__ . '/auth.php';
