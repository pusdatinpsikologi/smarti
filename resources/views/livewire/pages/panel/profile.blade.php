<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

use function Livewire\Volt\{layout, state, rules, mount};

layout('layouts.app');

state([
    'name' => '',
    'email' => '',
    'current_password' => '',
]);

rules([
    'name' => ['required', 'string', 'max:255'],
    'email' => [
        'required',
        'string',
        'lowercase',
        'email',
        'max:255',
        Rule::unique(User::class)->ignore(auth()->user()->id),
    ],
]);

mount(function () {
    $this->name = auth()->user()->name;
    $this->email = auth()->user()->email;
});

$updateProfileInformation = function () {
    $user = auth()->user();

    $validated = $this->validate();

    $user->fill($validated);

    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    $user->save();

    $this->dispatch('profile-updated', name: $user->name);
};

$sendVerification = function () {
    $user = auth()->user();

    if ($user->hasVerifiedEmail()) {
        $this->redirectIntended(default: route('dashboard', absolute: false));

        return;
    }

    $user->sendEmailVerificationNotification();

    Session::flash('status', 'verification-link-sent');
};

?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Profile</h2>
    <div class="mx-auto flex flex-col gap-[60px]">
        <div class="px-8">
            <header>
                <div class="mb-2">
                    <h2
                        class="text-lg font-medium text-gray-900 dark:text-gray-100"
                    >
                        {{ __('Akun Anda') }}
                    </h2>
                </div>
                <livewire:components.divider />
            </header>

            <form wire:submit="updateProfileInformation" class="mt-6 space-y-6">
                <div class="flex flex-col gap-1">
                    <x-forms.input-label
                        for="name"
                        :value="__('Nama Lengkap')"
                        class="font-semibold"
                    />
                    <x-forms.text-input
                        wire:model="name"
                        id="name"
                        name="name"
                        type="text"
                        class="mt-1 block w-full"
                        required
                        autofocus
                        autocomplete="name"
                    />
                    <x-input-error
                        class="mt-2"
                        :messages="$errors->get('name')"
                    />
                </div>

                <div class="flex gap-5">
                    <div class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label
                            for="email"
                            :value="__('Email')"
                            class="font-semibold"
                        />

                        <x-forms.text-input
                            wire:model="email"
                            id="email"
                            name="email"
                            type="email"
                            class="mt-1 block w-full"
                            required
                            autocomplete="username"
                        />
                        <x-input-error
                            class="mt-2"
                            :messages="$errors->get('email')"
                        />

                        @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                            <div>
                                <p
                                    class="mt-2 text-sm text-gray-800 dark:text-gray-200"
                                >
                                    {{ __('Your email address is unverified.') }}

                                    <button
                                        wire:click.prevent="sendVerification"
                                        class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:text-gray-400 dark:hover:text-gray-100 dark:focus:ring-offset-gray-800"
                                    >
                                        {{ __('Click here to re-send the verification email.') }}
                                    </button>
                                </p>

                                @if (session('status') === 'verification-link-sent')
                                    <p
                                        class="mt-2 text-sm font-medium text-green-600 dark:text-green-400"
                                    >
                                        {{ __('A new verification link has been sent to your email address.') }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label
                            for="email"
                            :value="__('Password')"
                            class="font-semibold"
                        />
                        <x-forms.text-input
                            wire:model="current_password"
                            id="update_password_current_password"
                            name="current_password"
                            type="password"
                            class="mt-1 block w-full"
                            autocomplete="current-password"
                        />
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
