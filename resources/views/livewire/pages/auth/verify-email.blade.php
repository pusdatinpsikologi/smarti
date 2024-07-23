<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout("layouts.authentication")] class extends Component {
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(
                default: route("dashboard", absolute: false),
                navigate: true,
            );

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash("status", "verification-link-sent");
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect("/", navigate: true);
    }
}; ?>

<div class="grid h-full place-items-center">
    <div class="mx-auto my-28 flex w-[400px] flex-col gap-12">
        <h2 class="text-2xl font-medium">Verifikasi</h2>
        <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
            {{
                __('Kode verifikasi sudah dikirimkan ke email Anda
                                                                    alamat@email.com.')
            }}
        </div>

        @if (session("status") == "verification-link-sent")
            <div
                class="mb-4 text-sm font-medium text-green-600 dark:text-green-400"
            >
                {{ __("A new verification link has been sent to the email address you provided during registration.") }}
            </div>
        @endif

        <form wire:submit>
            <div>
                <x-input-label for="verify" :value="__('Kode Verifikasi')" />
                <x-text-input
                    wire:model="verify"
                    id="verify"
                    placeholder="This is placeholder"
                    class="mt-1 block w-full"
                    type="verify"
                    name="verify"
                    required
                    autofocus
                />
                <x-input-error
                    :messages="$errors->get('verify')"
                    class="mt-2"
                />
            </div>

            <div class="mt-4 flex items-center justify-between">
                <livewire:components.preline-button
                    name="Verifikasi"
                    type="submit"
                />
                {{-- <x-primary-button wire:click="sendVerification"> --}}
                {{-- {{ __('Resend Verification Email') }} --}}
                {{-- </x-primary-button> --}}
            </div>
        </form>
    </div>
</div>
