<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'pages.auth.login');

Route::middleware('auth')->group(function () {
    Volt::route('dashboard', 'pages.panel.dashboard')
        ->middleware(['verified', 'onboard'])
        ->name('dashboard');

    Volt::route('profile', 'pages.panel.profile')->name('profile');

    Volt::route('onboard', 'pages.onboard.content')->name('onboard');

    Volt::route('profile-filling', 'pages.onboard.profile-filling')->name(
        'profile-filling'
    );

    Volt::route('available-tests', 'pages.panel.available-test.index')->name(
        'available-tests'
    );

    Volt::route(
        'available-test/{id}/detail',
        'pages.panel.available-test.detail'
    )->name('available-test/{id}/detail');

    Volt::route(
        'available-test/{id}/detail/payment',
        'pages.panel.available-test.payment'
    )->name('available-test/{id}/detail/payment');

    Volt::route('my-test', 'pages.panel.test-section.my-test')->name('my-test');

    Volt::route('my-test/{id}/detail', 'pages.panel.test-section.detail')->name(
        'my-test/{id}/detail'
    );

    Volt::route(
        'my-test/{id}/preparation',
        'pages.panel.test-section.preparation'
    )->name('my-test/{id}/preparation');

    Volt::route(
        'my-test/{id}/subtest/{subtestId}/instructions',
        'pages.panel.test-section.instructions'
    )->name('my-test/{id}/subtest/{subtestId}/instructions');

    Volt::route(
        'my-test/{id}/subtest/{subtestId}',
        'pages.panel.test-section.subtest'
    )->name('my-test/{id}/subtest/{subtestId}');

    Volt::route(
        'my-test/{id}/results',
        'pages.panel.test-section.results'
    )->name('my-test/{id}/results');
});

require __DIR__ . '/auth.php';
