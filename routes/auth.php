<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware('guest')->group(function () {
    Volt::route('register', 'pages.auth.register')->name('register');

    Volt::route('login', 'pages.auth.login')->name('login');

    Volt::route('forgot-password', 'pages.auth.forgot-password')->name('password.request');

    Volt::route('reset-password/{token}', 'pages.auth.reset-password')->name('password.reset');

    Volt::route('sent-email', 'pages.auth.sent-email')->name('sent.email');

    Volt::route('register/company/profile', 'pages.auth.register.company.profile')->name('register.company.profile');

    Volt::route('register/company/account', 'pages.auth.register.company.account')->name('register.company.account');

    Volt::route('register/company/invitation', 'pages.auth.register.company.invitation')
        ->name('register.company.invitation')
        ->middleware('invited-user');

    Volt::route('register/personal/profile', 'pages.auth.register.personal.profile')->name('register.personal.profile');

    Volt::route('register/practitioner/profile', 'pages.auth.register.practitioner.profile')->name(
        'register.practitioner.profile'
    );

    Volt::route('register/practitioner/organization', 'pages.auth.register.practitioner.organization')->name(
        'register.practitioner.organization'
    );

    Volt::route('register/verify-email', 'pages.auth.verify-email')->name('register.verify.email');
});

Route::middleware('auth')->group(function () {
    Volt::route('verify-email', 'pages.auth.verify-email')->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Volt::route('confirm-password', 'pages.auth.confirm-password')->name('password.confirm');
});
