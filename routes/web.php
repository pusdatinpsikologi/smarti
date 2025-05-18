<?php

use App\Http\Controllers\CarrerInterestReportController;
use App\Http\Controllers\IntelligenceReportController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Livewire\Volt\Volt;

Route::post('/api/payment-callback', [PaymentController::class, 'callme'])->name('payments.callback');

Route::get('/iq-result/{id}', [IntelligenceReportController::class, 'generateIQReports'])
    ->middleware('expired-test-result-for-guest')
    ->name('iq-result');

Route::get('/career-interest-result/{id}', [CarrerInterestReportController::class, 'generateCareerInterestReports'])
    ->middleware('expired-test-result-for-guest')
    ->name('career-interest-result');

Volt::route('/', 'pages.auth.login')->name('login')->middleware('logged-in-user');

Route::middleware('test-participants')->group(function () {
    Volt::route('guest/register', 'pages.guest.register')->name('guest-register');

    Volt::route('guest/my-test/{id}/detail', 'pages.guest.my-test.detail')->name('guest/my-test/{id}/detail');

    Volt::route('guest/my-test/{id}/preparation', 'pages.guest.my-test.preparation')->name(
        'guest/my-test/{id}/preparation'
    );

    Volt::route('guest/my-test/{id}/preface/{order}', 'pages.panel.test-section.dynamic-preface')->name(
        'guest/my-test/{id}/preface/{order}'
    );

    Volt::route('guest/my-test/{id}/subtest/{subtestId}/instructions', 'pages.guest.my-test.instructions')->name(
        'guest/my-test/{id}/subtest/{subtestId}/instructions'
    );

    Volt::route('guest/my-test/{id}/subtest/{subtestId}', 'pages.guest.my-test.subtest')->name(
        'guest/my-test/{id}/subtest/{subtestId}'
    );

    Volt::route('guest/my-test/{id}/results', 'pages.guest.my-test.results')->name('guest/my-test/{id}/results');

    Volt::route('guest/my-test/{id}/live-results', 'pages.guest.my-test.live-results')->name(
        'guest/my-test/{id}/live-results'
    );

    Volt::route('guest/my-test/{id}/dynamic-live-results', 'pages.panel.test-section.dynamic-live-results')->name(
        'guest/my-test/{id}/dynamic-live-results'
    );

    Volt::route('guest/my-test/{id}/feedback', 'pages.guest.my-test.feedback')->name('guest/my-test/{id}/feedback');
});

Route::get('/private/{folder}/{filename}', function ($folder, $filename) {
    $file_path = Storage::disk('private')->path($folder . '/' . $filename);
    return response()->file($file_path);
});

Route::get('/private/{folder}/{subfolder}/{filename}', function ($folder, $subfolder, $filename) {
    $file_path = Storage::disk('private')->path($folder . '/' . $subfolder . '/' . $filename);
    return response()->file($file_path);
});

Route::get('/private/{folder}/{subfolder}/{section}/{filename}', function ($folder, $subfolder, $section, $filename) {
    $file_path = Storage::disk('private')->path($folder . '/' . $subfolder . '/' . $section . '/' . $filename);
    return response()->file($file_path);
});

Route::get('/download/own-document/{filename}', function ($filename) {
    $filePath = storage_path("app/private/own-documents/{$filename}");

    if (!file_exists($filePath)) {
        abort(404);
    }
    return Response::download($filePath);
})->name('secure.download.own-document');

Route::get('/download/invoices/{filename}', function ($filename) {
    $filePath = storage_path("app/private/invoices/{$filename}");

    if (!file_exists($filePath)) {
        abort(404);
    }
    return Response::download($filePath);
})->name('secure.download.invoices');


Route::get('/download/shared-document/{filename}', function ($filename) {
    $filePath = storage_path("app/private/shared-documents/{$filename}");

    if (!file_exists($filePath)) {
        abort(404);
    }
    return Response::download($filePath);
})->name('secure.download.shared-document');

Route::middleware(['auth', 'language'])->group(function () {
    Volt::route('dashboard', 'pages.panel.dashboard')
        ->middleware(['verified', 'onboard'])
        ->name('dashboard');

    Volt::route('profile', 'pages.panel.profile.index')->name('profile');
    Volt::route('profile/edit', 'pages.panel.profile.edit')->name('profile/edit');

    Volt::route('onboard', 'pages.onboard.content')->middleware('user-dashboard')->name('onboard');

    Volt::route('profile-filling', 'pages.onboard.profile-filling')->name('profile-filling');

    Route::middleware('permission:view-digital-psychotest')->group(function () {
        Volt::route('digital-psychotest', 'pages.panel.digital-psychotest.index')->name('digital-psychotest');

        Volt::route('digital-psychotest/{id}/detail', 'pages.panel.digital-psychotest.detail')->name(
            'digital-psychotest/{id}/detail'
        );

        Volt::route('digital-psychotest/package/{id}/detail', 'pages.panel.digital-psychotest.package.detail')->name(
            'digital-psychotest/package/{id}/detail'
        );

        Volt::route('digital-psychotest/{id}/detail/confirmation', 'pages.panel.digital-psychotest.confirmation')->name(
            'digital-psychotest/{id}/detail/confirmation'
        );

        Volt::route('digital-psychotest/{id}/detail/payment', 'pages.panel.digital-psychotest.payment')->name(
            'digital-psychotest/{id}/detail/payment'
        );

        Volt::route('digital-psychotest/{id}/detail/manual-payment', 'pages.panel.digital-psychotest.manual-payment')->name(
            'digital-psychotest/{id}/detail/manual-payment'
        );

        Volt::route(
            'digital-psychotest/package/{id}/detail/payment',
            'pages.panel.digital-psychotest.package.payment'
        )->name('digital-psychotest/package/{id}/detail/payment');

        Volt::route(
            'digital-psychotest/package/{id}/detail/manual-payment',
            'pages.panel.digital-psychotest.package.manual-payment'
        )->name('digital-psychotest/package/{id}/detail/manual-payment');

        Volt::route(
            'digital-psychotest/package/{id}/detail/confirmation',
            'pages.panel.digital-psychotest.package.confirmation'
        )->name('digital-psychotest/package/{id}/detail/confirmation');

        Volt::route(
            'digital-psychotest/package/{id}/detail/payment',
            'pages.panel.digital-psychotest.package.payment'
        )->name('digital-psychotest/package/{id}/detail/payment');

        Volt::route('digital-psychotest/{id}/detail/status', 'pages.panel.digital-psychotest.status')->name(
            'digital-psychotest/{id}/detail/status'
        );

        Volt::route(
            'digital-psychotest/package/{id}/detail/status',
            'pages.panel.digital-psychotest.package.status'
        )->name('digital-psychotest/package/{id}/detail/status');
    });

    Route::middleware('permission:view-my-test')->group(function () {
        Volt::route('my-test', 'pages.panel.test-section.my-test')
            ->name('my-test')
            ->middleware('expired-test-for-participant');

        Volt::route('my-test/{id}/detail', 'pages.panel.test-section.detail')->name('my-test/{id}/detail');

        Volt::route('my-test/{id}/preparation', 'pages.panel.test-section.preparation')
            ->name('my-test/{id}/preparation')
            ->middleware('subtest-on-progress');

        Volt::route('my-test/{id}/preface/{order}', 'pages.panel.test-section.dynamic-preface')->name('my-test/{id}/preface/{order}');

        Volt::route('my-test/{id}/subtest/{subtestId}/instructions', 'pages.panel.test-section.instructions')->name(
            'my-test/{id}/subtest/{subtestId}/instructions'
        );

        Volt::route('my-test/{id}/subtest/{subtestId}', 'pages.panel.test-section.subtest')
            ->name('my-test/{id}/subtest/{subtestId}')
            ->middleware('subtest-status');

        Volt::route('my-test/{id}/results', 'pages.panel.test-section.results')->name('my-test/{id}/results');
        Volt::route('my-test/{id}/live-results', 'pages.panel.test-section.live-results')->name(
            'my-test/{id}/live-results'
        );

        Volt::route('my-test/{id}/dynamic-live-results', 'pages.panel.test-section.dynamic-live-results')->name(
            'my-test/{id}/dynamic-live-results'
        );

        Volt::route('my-test/{id}/feedback', 'pages.panel.test-section.feedback')->name('my-test/{id}/feedback');
    });

    Volt::route('monitoring/{id}/test/{testId}/feedback-readonly', 'pages.panel.test-section.feedback-readonly')->name(
        'monitoring/{id}/test/{testId}/feedback-readonly'
    ); // untuk admin UI.

    Volt::route('payments', 'pages.panel.payments.index')
        ->middleware(['permission:view-payments', 'test-payment'])
        ->name('payments');

    Route::middleware('permission:view-vouchers')->group(function () {
        Volt::route('vouchers', 'pages.panel.vouchers.index')->name('vouchers')->middleware('permission:view-vouchers');

        Volt::route('vouchers/{id}/detail', 'pages.panel.vouchers.detail')
            ->name('vouchers/{id}/detail')
            ->middleware('voucher-status');
    });

    Volt::route('favorites', 'pages.panel.test-section.favorites')
        ->name('favorites')
        ->middleware('permission:view-favorite-tests');

    Route::middleware('permission:view-monitoring-test')->group(function () {
        Volt::route('monitoring', 'pages.panel.monitoring.index')
            ->name('monitoring')
            ->middleware('permission:view-monitoring-test');

        Volt::route('monitoring/{id}/detail', 'pages.panel.monitoring.detail')
            ->name('monitoring/{id}/detail')
            ->middleware(['permission:view-monitoring-test', 'expired-test-for-admin']);

        Volt::route('monitoring/{id}/detail/{testId}/results', 'pages.panel.monitoring.test-results')
            ->name('monitoring/{id}/detail/{testId}/results')
            ->middleware('permission:view-monitoring-test');
    });

    Route::middleware('permission:view-invoices')->group(function () {
        Volt::route('invoices', 'pages.panel.invoices.index')->name('invoices')->middleware('permission:view-invoices');

        Volt::route('invoices/create', 'pages.panel.invoices.create')
            ->name('invoices/create')
            ->middleware('permission:view-invoices');

        Volt::route('invoices/{id}/detail', 'pages.panel.invoices.detail')
            ->name('invoices/{id}/detail')
            ->middleware('permission:view-invoices');
    });

    Route::middleware('permission:view-question-bank')->group(function () {
        Volt::route('question-bank', 'pages.panel.management.question-bank.index')
            ->name('question-bank')
            ->middleware('permission:view-question-bank');

        Volt::route('question/{type}/create', 'pages.panel.management.question-bank.create')
            ->name('question/{type}/create')
            ->middleware('permission:view-question-bank');

        Volt::route('question/{id}/update/multiple-choice', 'pages.panel.management.question-bank.multiple-choice')
            ->name('question/{id}/update/multiple-choice')
            ->middleware('permission:view-question-bank');

        Volt::route('question/{id}/update/essay', 'pages.panel.management.question-bank.essay')
            ->name('question/{id}/update/essay')
            ->middleware('permission:view-question-bank');

        Volt::route(
            'question/{id}/update/multiple-choice-reading',
            'pages.panel.management.question-bank.multiple-choice-reading'
        )
            ->name('question/{id}/update/multiple-choice-reading')
            ->middleware('permission:view-question-bank');

        Volt::route('question/{id}/update/most-least', 'pages.panel.management.question-bank.most-least')
            ->name('question/{id}/update/most-least')
            ->middleware('permission:view-question-bank');

        Volt::route('question/{id}/update/likert-scale', 'pages.panel.management.question-bank.likert-scale')
            ->name('question/{id}/update/likert-scale')
            ->middleware('permission:view-question-bank');

        Volt::route('question/{id}/update/multipick', 'pages.panel.management.question-bank.multipick')
            ->name('question/{id}/update/multipick')
            ->middleware('permission:view-question-bank');

        Volt::route('question/{type}/create', 'pages.panel.management.question-bank.create')
            ->name('question/{type}/create')
            ->middleware('permission:view-question-bank');

        Volt::route('question/{id}/detail', 'pages.panel.management.question-bank.detail')
            ->name('question/{id}/detail')
            ->middleware('permission:view-question-bank');

        Volt::route('measuring-instrument/create', 'pages.panel.management.measuring-instrument.create')
            ->name('measuring-instrument/create')
            ->middleware('permission:view-question-bank');

        Volt::route('measuring-instrument/{id}/detail', 'pages.panel.management.measuring-instrument.detail')
            ->name('measuring-instrument/{id}/detail')
            ->middleware('permission:view-question-bank');

        Volt::route('measuring-instrument/{id}/edit', 'pages.panel.management.measuring-instrument.edit')
            ->name('measuring-instrument/{id}/edit');
    });

    Route::middleware('permission:view-access')->group(function () {
        Volt::route('access', 'pages.panel.management.access.index')->name('access')->middleware('B2B Admin');

        Volt::route(
            'access/psychology-ui/{id}/add-staff',
            'pages.panel.management.access.psychology-ui.add-staff'
        )->name('access/psychology-ui/{id}/add-staff');

        Volt::route('access/company/add', 'pages.panel.management.access.company.add')->name('access/company/add');

        Volt::route('access/company/{id}/add-staff', 'pages.panel.management.access.company.add-staff')->name(
            'access/company/{id}/add-staff'
        );

        Volt::route('access/company/{id}/staff/{staff_id}/edit', 'pages.panel.management.access.company.edit-staff')->name(
            'access/company/{id}/staff/{staff_id}/edit'
        );

        Volt::route('access/company/{id}/staff-list', 'pages.panel.management.access.company.staff-list')->name(
            'access/company/{id}/staff-list'
        );

        Volt::route('access/company/{id}/staff/{staff_id}/list-test', 'pages.panel.management.access.company.staff-test')->name(
            'access/company/{id}/staff/{staff_id}/list-test'
        );
    });

    Route::middleware('permission:view-projects')->group(function () {
        Volt::route('projects', 'pages.panel.management.projects.index')->name('projects');

        Volt::route('projects/add', 'pages.panel.management.projects.add')->name('projects/add');
        Volt::route('projects/{id}/edit', 'pages.panel.management.projects.edit')->name('projects/{id}/edit');
        Volt::route('projects/{id}/detail', 'pages.panel.management.projects.detail')->name('projects/{id}/detail');
    });

    Route::middleware('permission:view-tests')->group(function () {
        Volt::route('tests', 'pages.panel.management.tests.index')->name('tests');

        Volt::route('tests/add', 'pages.panel.management.tests.add')->name('tests/add');

        Volt::route('tests/components/add', 'pages.panel.management.tests.components.add')->name(
            'tests/components/add'
        );

        Volt::route('tests/components/{id}/edit', 'pages.panel.management.tests.components.edit')->name(
            'tests/components/{id}/edit'
        );

        Volt::route('tests/norms/add', 'pages.panel.management.norms.add')->name('tests/norms/add');
        Volt::route('tests/norms/{id}/edit', 'pages.panel.management.norms.edit')->name('tests/norms/{id}/edit');

        Volt::route('tests/{id}/detail', 'pages.panel.management.tests.detail')->name('tests/{id}/detail');
    });

    Route::middleware('permission:view-livechat')->group(function () {
        Volt::route('livechat', 'pages.panel.management.livechat')->name('livechat');
    });
});

require __DIR__ . '/auth.php';
