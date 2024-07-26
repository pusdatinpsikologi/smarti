<?php

use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::middleware("guest")->group(function () {
    Volt::route("register", "pages.auth.register")->name("register");

    Volt::route("login", "pages.auth.login")->name("login");

    Volt::route("forgot-password", "pages.auth.forgot-password")->name(
        "password.request"
    );

    Volt::route("reset-password/{token}", "pages.auth.reset-password")->name(
        "password.reset"
    );

    Volt::route("sent-email", "pages.auth.sent-email")->name(
        "sent.email"
    );

    Volt::route("register/company/user-profile", "pages.auth.register.company.user-profile")->name(
        "register.company.user.profile"
    );

    Volt::route("register/company/company-profile", "pages.auth.register.company.company-profile")->name(
        "register.company.company.profile"
    );

    Volt::route("register/company/verify-email", "pages.auth.register.company.verify-email")->name(
        "register.company.verify.email"
    );

    Volt::route("invite/company/user-profile", "pages.auth.register.company.invite.user-profile")->name(
        "invite.company.user.profile"
    );

    Volt::route("invite/company/verify-email", "pages.auth.register.company.invite.verify-email")->name(
        "invite.company.verify.email"
    );

    Volt::route("register/personal/user-profile", "pages.auth.register.personal.user-profile")->name(
        "register.personal.user.profile"
    );

    Volt::route("register/personal/verify-email", "pages.auth.register.personal.verify-email")->name(
        "register.personal.verify.email"
    );
});

Route::middleware("auth")->group(function () {
    Volt::route("verify-email", "pages.auth.register.company.verify-email")->name(
        "verification.notice"
    );

    Route::get("verify-email/{id}/{hash}", VerifyEmailController::class)
        ->middleware(["signed", "throttle:6,1"])
        ->name("verification.verify");

    Volt::route("confirm-password", "pages.auth.confirm-password")->name(
        "password.confirm"
    );
});
