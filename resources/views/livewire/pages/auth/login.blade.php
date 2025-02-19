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

        Session::regenerate(true);

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-1 flex-col">
    <div class="flex flex-1 flex-col items-center justify-center">
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="login" class="flex w-[400px] flex-col gap-4">
            <h1 class="mb-5 font-quicksand text-3xl font-bold">Login</h1>

            <div>
                <x-forms.input-label for="email" :value="__('Email')" class="font-semibold" />
                <x-forms.text-input
                    wire:model.live="form.email"
                    id="email"
                    class="mt-1 block w-full"
                    name="email"
                    autocomplete="off"
                />
                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                    @error('form.email')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <div class="mt-4">
                <x-forms.input-label for="password" :value="__('Password')" class="font-semibold" />

                <div class="relative">
                    <input
                        wire:model.live="form.password"
                        id="input-with-password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                    />
                    <button type="button" class="absolute end-0 top-0 rounded-e-md p-3.5" id="button-with-password">
                        <svg
                            class="size-3.5 flex-shrink-0 text-gray-400 dark:text-neutral-600"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                            <path
                                class="hs-password-active:hidden"
                                d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
                            ></path>
                            <path
                                class="hs-password-active:hidden"
                                d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
                            ></path>
                            <line class="hs-password-active:hidden" x1="2" x2="22" y1="2" y2="22"></line>
                            <path
                                class="hs-password-active:block hidden"
                                d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
                            ></path>
                            <circle class="hs-password-active:block hidden" cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <div class="float-right mt-2">
                    <a href="/forgot-password" class="text-sm font-medium text-blue-ui" wire:navigate>Lupa Password</a>
                </div>

                <x-forms.input-error :messages="$errors->get('form.password')" class="mt-2" />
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
                    <x-buttons.primary-button class="w-full bg-blue-ui px-4 py-[14px] text-sm text-white">
                        {{ __('Login') }}
                    </x-buttons.primary-button>
                </div>
            </div>
        </form>
    </div>

    <div class="fixed bottom-8">
        <div>
            <span>
                Belum punya akun?
                <a href="/register" wire:navigate class="font-bold text-blue-600">Daftar</a>
            </span>
        </div>
        {{--
            <div class="fixed bottom-5 right-10">
            <livewire:components.need-help-button />
            </div>
        --}}
    </div>
</div>

@script
    <script>
        document.getElementById('button-with-password').addEventListener('click', function () {
            input_with_password = document.getElementById('input-with-password');
            if (input_with_password.type === 'password') {
                input_with_password.type = 'text';
            } else {
                input_with_password.type = 'password';
            }
        });
    </script>
@endscript
