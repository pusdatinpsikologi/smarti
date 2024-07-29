<?php

use App\Livewire\Actions\Logout;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component {
    /**
     * Send an email verification notification to the user.
     */
    public function register(): void
    {
        dd(session());
    }

    public function resend(): void
    {
        session()
            ->get('user-data')
            ->sendEmailVerificationNotification();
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
            {{ __('Kode verifikasi sudah dikirimkan ke email Anda alamat@email.com.') }}
        </p>

        @if (session('status') == 'verification-link-sent')
            <div
                class="mb-10 text-sm font-medium text-green-600 dark:text-green-400"
            >
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            </div>
        @endif

        <form wire:submit="register">
            <div>
                <x-forms.input-label
                    for="verify"
                    :value="__('Kode Verifikasi')"
                />
                <x-forms.text-input
                    wire:model="verify"
                    id="verify"
                    placeholder="081234"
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
                <x-primary-button class="w-full text-white">
                    {{ __('Verifikasi') }}
                </x-primary-button>
            </div>
        </form>
    </div>
    <div class="fixed bottom-8 flex">
        <div>
            <span>
                <button wire:click="resend" class="font-bold text-blue-600">
                    Kirim Ulang Kode
                </button>

                <!-- <a href="" class="font-bold text-blue-600">Kirim Ulang Kode</a> -->
            </span>
        </div>
        <div class="fixed bottom-5 right-10">
            <livewire:components.need-help-button />
        </div>
    </div>
</div>
