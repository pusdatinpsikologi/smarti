<?php

use App\Http\Controllers\ImportController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'pages.auth.login');

Route::get('/import', [ImportController::class, 'import'])->name('import');

Volt::route('user-import', 'pages.panel.user-import')->name('user-import');

Route::middleware('test-participants')->group(function () {
    Volt::route('guest/register', 'pages.guest.register')->name(
        'guest-register'
    );

    Volt::route(
        'guest/my-test/{id}/detail',
        'pages.guest.my-test.detail'
    )->name('guest/my-test/{id}/detail');

    Volt::route(
        'guest/my-test/{id}/preparation',
        'pages.guest.my-test.preparation'
    )->name('guest/my-test/{id}/preparation');

    Volt::route(
        'guest/my-test/{id}/subtest/{subtestId}/instructions',
        'pages.guest.my-test.instructions'
    )->name('guest/my-test/{id}/subtest/{subtestId}/instructions');

    Volt::route(
        'guest/my-test/{id}/subtest/{subtestId}',
        'pages.guest.my-test.subtest'
    )->name('guest/my-test/{id}/subtest/{subtestId}');
});

Route::middleware('auth')->group(function () {
    Volt::route('dashboard', 'pages.panel.dashboard')
        ->middleware(['verified', 'onboard'])
        ->name('dashboard');

    Volt::route('profile', 'pages.panel.profile')->name('profile');

    Volt::route('onboard', 'pages.onboard.content')->name('onboard');

    Volt::route('profile-filling', 'pages.onboard.profile-filling')->name(
        'profile-filling'
    );

    Volt::route(
        'digital-psychotest',
        'pages.panel.digital-psychotest.index'
    )->name('digital-psychotest');

    Volt::route(
        'digital-psychotest/{id}/detail',
        'pages.panel.digital-psychotest.detail'
    )->name('digital-psychotest/{id}/detail');

    Volt::route(
        'digital-psychotest/{id}/detail/confirmation',
        'pages.panel.digital-psychotest.confirmation'
    )->name('digital-psychotest/{id}/detail/confirmation');

    Volt::route(
        'digital-psychotest/{id}/detail/payment',
        'pages.panel.digital-psychotest.payment'
    )->name('digital-psychotest/{id}/detail/payment');

    Volt::route(
        'digital-psychotest/{id}/detail/status',
        'pages.panel.digital-psychotest.status'
    )->name('digital-psychotest/{id}/detail/status');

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

    Volt::route('vouchers', 'pages.panel.vouchers.index')
        ->name('vouchers')
        ->middleware('permission:view-vouchers');

    Volt::route('vouchers/{id}/detail', 'pages.panel.vouchers.detail')
        ->name('vouchers/{id}/detail')
        ->middleware('permission:view-vouchers');

    Volt::route(
        'vouchers/{id}/distribution',
        'pages.panel.vouchers.distribution'
    )->name('vouchers/{id}/distribution');

    Volt::route('favorites', 'pages.panel.test-section.favorites')->name(
        'favorites'
    );

    Volt::route('monitoring', 'pages.panel.monitoring.index')->name(
        'monitoring'
    );
    Volt::route('monitoring/detail', 'pages.panel.monitoring.detail')->name(
        'monitoring/detail'
    );

    Volt::route('invoices', 'pages.panel.invoices.index')->name('invoices');
    Volt::route('invoices/create', 'pages.panel.invoices.create')->name(
        'invoices/create'
    );

    Volt::route(
        'question-bank',
        'pages.panel.management.question-bank.index'
    )->name('question-bank');

    Volt::route('access', 'pages.panel.management.access.index')->name(
        'access'
    );

    Volt::route(
        'access/psychology-ui/{id}/add-staff',
        'pages.panel.management.access.psychology-ui.add-staff'
    )->name('access/psychology-ui/{id}/add-staff');

    Volt::route(
        'access/company/add',
        'pages.panel.management.access.company.add'
    )->name('access/company/add');

    Volt::route(
        'access/company/{id}/add-staff',
        'pages.panel.management.access.company.add-staff'
    )->name('access/company{id}/add-staff');

    Volt::route(
        'access/company/{id}/staff-list',
        'pages.panel.management.access.company.staff-list'
    )->name('access/company/{id}/staff-list');

    Volt::route('projects', 'pages.panel.management.projects.index')->name(
        'projects'
    );

    Volt::route('projects/add', 'pages.panel.management.projects.add')->name(
        'projects/add'
    );

    Volt::route(
        'projects/{id}/detail',
        'pages.panel.management.projects.detail'
    )->name('projects/{id}/detail');

    Volt::route('tests', 'pages.panel.management.tests.index')->name('tests');
});

require __DIR__ . '/auth.php';
