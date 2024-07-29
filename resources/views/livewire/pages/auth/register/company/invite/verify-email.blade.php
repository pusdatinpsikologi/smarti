<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component {
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(
                default: route('dashboard', absolute: false),
                navigate: true,
            );

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="grid h-full place-items-center">
    <div class="mx-auto my-28 flex w-[400px] flex-col">
        <h2 class="text-2xl font-medium">Verifikasi</h2>
        <p
            class="mb-[40px] text-sm font-semibold text-gray-600 dark:text-gray-400"
        >
            {{
                __('Kode verifikasi sudah dikirimkan ke email Anda
                                                                                                                        alamat@email.com.')
            }}
        </p>

        @if (session('status') == 'verification-link-sent')
            <div
                class="mb-10 text-sm font-medium text-green-600 dark:text-green-400"
            >
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <form wire:submit>
            <div>
                <x-forms.input-label
                    for="verify"
                    :value="__('Kode Verifikasi')"
                />
                <x-forms.text-input
                    wire:model="verify"
                    id="verify"
                    placeholder="Emilia"
                    class="mt-1 block w-full"
                    type="text"
                    name="verify"
                    required
                    autofocus
                />
                <x-input-error
                    :messages="$errors->get('verify')"
                    class="mt-2"
                />
            </div>

            <div class="mt-10 flex items-center justify-between">
                <x-primary-button
                    class="w-full px-4 py-[14px] text-sm text-white"
                >
                    {{ __('Verifikasi') }}
                </x-primary-button>
            </div>
        </form>
    </div>
    <div class="fixed bottom-8 flex">
        <div>
            <span>
                <a href="" class="font-bold text-blue-600">Kirim Ulang Kode</a>
            </span>
        </div>
        <div class="fixed bottom-5 right-10">
            <livewire:components.need-help-button />
        </div>
    </div>
</div>
