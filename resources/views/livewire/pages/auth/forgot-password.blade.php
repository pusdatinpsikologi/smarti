<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div class="h-full grid place-items-center">
    <div class="flex flex-col gap-12 w-[400px] mx-auto my-28">
        <h1 class="text-3xl font-bold">Lupa Password</h1>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form wire:submit="sendPasswordResetLink">
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required
                    autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="flex items-center justify-end mt-10">
                <x-primary-button class="text-white">
                    Reset Passsword
                </x-primary-button>
            </div>
        </form>
    </div>

    <div class="fixed bottom-8 flex">
        <div>
            <span>Belum punya akun? <a href="{{ route('register') }}" class="font-bold text-blue-600">Daftar</a></span>
        </div>
        <div class="fixed right-10 bottom-5">
            <livewire:components.need-help-button />
        </div>
    </div>
</div>
