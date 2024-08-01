<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Models\User;

new #[Layout('layouts.authentication')] class extends Component {
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login()
    {
        $this->validate();

        $user = User::where('email', $this->form->email)->first();
        if ($user && Hash::check($this->form->password, $user->password)) {
            $userData = [
                'created_at' => $user->created_at,
                'verification_code' => (int) $user->verification_code,
            ];
            session()->put('user-data', $user);
        }
        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(
            default: route('dashboard', absolute: false),
            navigate: true,
        );
    }
}; ?>

<div>
    <div class="mx-auto my-28 flex w-[400px] flex-col gap-12">
        <h1 class="text-3xl font-bold">Login</h1>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="login" class="flex flex-col gap-4">
            <!-- Email Address -->
            <div>
                <x-forms.input-label
                    for="email"
                    :value="__('Email')"
                    class="font-semibold"
                />
                <x-forms.text-input
                    wire:model="form.email"
                    placeholder="nama@email.com"
                    id="email"
                    class="mt-1 block w-full"
                    type="email"
                    name="email"
                    required
                    autofocus
                    autocomplete="username"
                />
                <x-input-error
                    :messages="$errors->get('form.email')"
                    class="mt-2"
                />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-forms.input-label
                    for="password"
                    :value="__('Password')"
                    class="font-semibold"
                />

                <x-forms.text-input-toggle-password
                    wire:model="form.password"
                    id="hs_toggle_password"
                    identifier="hs_toggle_password"
                    class="mt-1 block w-full"
                    type="password"
                    placeholder="Password"
                    name="password"
                    required
                    autocomplete="current-password"
                />

                <div class="float-right mt-2">
                    <a
                        href="/forgot-password"
                        class="text-sm font-medium text-blue-ui"
                        wire:navigate
                    >
                        Lupa Password
                    </a>
                </div>

                <x-input-error
                    :messages="$errors->get('form.password')"
                    class="mt-2"
                />
            </div>

            <!-- Remember Me -->
            {{--
                <div class="mt-4 block">
                <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox"
                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-900 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                </label>
                </div>
            --}}

            <div class="mt-4 flex flex-col gap-4">
                {{--
                    @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
                    href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Forgot your password?') }}
                    </a>
                    @endif
                --}}

                <div>
                    <x-primary-button
                        class="w-full px-4 py-[14px] text-sm text-white"
                    >
                        {{ __('Login') }}
                    </x-primary-button>
                    <div class="pt-2">
                        <p class="text-center">atau Login dengan</p>
                    </div>
                </div>
                <x-primary-button
                    class="w-full border-preline-gray bg-white px-4 py-[14px] text-sm text-preline-dark hover:bg-gray-100"
                >
                    <div class="flex justify-center gap-2">
                        <div>
                            <x-icon-google />
                        </div>
                        {{ __('Sign in with Google') }}
                        <div class="flex items-center justify-center">
                            <x-icon-chevron-right />
                        </div>
                    </div>
                </x-primary-button>
            </div>
        </form>
    </div>
    <div class="fixed bottom-8 flex">
        <div>
            <span>
                Belum punya akun?
                <a
                    href="/register"
                    wire:navigate
                    class="font-bold text-blue-600"
                >
                    Daftar
                </a>
            </span>
        </div>
        <div class="fixed bottom-5 right-10">
            <livewire:components.need-help-button />
        </div>
    </div>
</div>
