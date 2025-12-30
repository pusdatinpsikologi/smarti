<?php

use App\Http\Middleware\CheckB2BAdmin;
use App\Http\Middleware\CheckExpiredTestForAdmin;
use App\Http\Middleware\CheckExpiredTestForParticipant;
use App\Http\Middleware\CheckIfUserLoggedIn;
use App\Http\Middleware\CheckInvitedUser;
use App\Http\Middleware\CheckParticipantVoucherStatus;
use App\Http\Middleware\CheckSubtestIdOnProgress;
use App\Http\Middleware\CheckSubtestStatus;
use App\Http\Middleware\CheckTestParticipants;
use App\Http\Middleware\CheckTestPayment;
use App\Http\Middleware\CheckTestResult;
use App\Http\Middleware\CheckUserDashboard;
use App\Http\Middleware\CheckUserOnboard;
use App\Http\Middleware\LanguageMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__ . '/../routes/web.php', commands: __DIR__ . '/../routes/console.php', health: '/status')
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'language' => LanguageMiddleware::class,
            'onboard' => CheckUserOnboard::class,
            'user-dashboard' => CheckUserDashboard::class,
            'test-participants' => CheckTestParticipants::class,
            'invited-user' => CheckInvitedUser::class,
            'permission' => PermissionMiddleware::class,
            'B2B Admin' => CheckB2BAdmin::class,
            'logged-in-user' => CheckIfUserLoggedIn::class,
            'subtest-status' => CheckSubtestStatus::class,
            'subtest-on-progress' => CheckSubtestIdOnProgress::class,
            'voucher-status' => CheckParticipantVoucherStatus::class,
            'expired-test-for-participant' => CheckExpiredTestForParticipant::class,
            'expired-test-for-admin' => CheckExpiredTestForAdmin::class,
            'test-payment' => CheckTestPayment::class,
            'expired-test-result-for-guest' => CheckTestResult::class
        ]);
        $middleware->validateCsrfTokens(
            except: ['/api/payment-callback', 'https://online.psikologi.ui.ac.id/api/payment-callback']
        );
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR |
                Request::HEADER_X_FORWARDED_HOST |
                Request::HEADER_X_FORWARDED_PORT |
                Request::HEADER_X_FORWARDED_PROTO
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {})
    ->create();
