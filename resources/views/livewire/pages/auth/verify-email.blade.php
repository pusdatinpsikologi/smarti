<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Volt\Component;
use App\Notifications\EmailVerification;

new #[Layout('layouts.authentication')] class extends Component {
    public $user;
    public $inputCode;
    public $emailAddress;
    public $disabled_reverify = true;

    public function mount()
    {
        $this->user = session()->get('user-data');
        $this->emailAddress = $this->user->email;

        if ($this->user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
            return;
        }

        $this->user->notify(new EmailVerification());

        $this->dispatch('play the countdown');
    }

    public function verifyCode()
    {
        if ($this->user->updated_at->diffInMinutes(now()) > 10) {
            session()->flash('error', 'Kode verifikasi telah kedaluwarsa.');
            return;
        }

        if ((int) $this->inputCode == $this->user->verification_code) {
            $this->user->update([
                'email_verified_at' => now(),
            ]);

            session()->flash('message', 'Email berhasil diverifikasi.');
            return redirect()->route('onboard');
        } else {
            session()->flash('error', 'Kode verifikasi salah.');
        }
    }

    #[On('activate reverify button')]
    public function activateReverifyButton()
    {
        $this->disabled_reverify = false;
    }

    public function resendCode()
    {
        $this->dispatch('play the countdown');
        $this->disabled_reverify = true;

        $rCooldown = Session::get('resend_cooldown');

        if ($rCooldown && now()->lessThanOrEqualTo($rCooldown)) {
            session()->flash('error', 'Tunggu sebentar untuk mengirim ulang code.');
            return;
        }

        Session::put('resend_cooldown', now()->addSeconds(10));
        $user = session()->get('user-data');
        $verificationCode = rand(100000, 999999);
        $expiresAt = now()->addMinutes(10);
        $user->update([
            'verification_code' => $verificationCode,
        ]);

        session()->flash('message', 'Kode verifikasi baru telah dikirim.');
        $user->notify(new EmailVerification());
    }

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="flex h-full place-items-center">
    <div class="mx-auto my-28 flex w-[400px] flex-col">
        <h2 class="text-2xl font-medium">Verifikasi</h2>
        <p class="mb-[40px] text-sm font-semibold text-gray-600 dark:text-gray-400">
            {{ __('Kode verifikasi sudah dikirimkan ke email Anda ' . $emailAddress) }}
        </p>

        @if (session('message'))
            <div class="mb-10 text-sm font-medium text-green-600 dark:text-green-400">
                {{ session('message') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-10 text-sm font-medium text-red-600 dark:text-red-400">
                {{ session('error') }}
            </div>
        @endif

        <form wire:submit.prevent="verifyCode">
            <div>
                <x-forms.input-label for="verify" :value="__('Kode Verifikasi')" />
                <div class="relative">
                    <x-forms.text-input
                        wire:model="inputCode"
                        id="verify"
                        class="mt-1 block w-full"
                        type="text"
                        name="verify"
                        required
                        autofocus
                    />
                    <div class="absolute end-0 right-4 top-3">
                        <span class="text-sm text-secondary-gray">
                            Waktu:
                            <span id="verification-counter">60</span>
                            detik
                        </span>
                    </div>
                </div>
                <x-forms.input-error :messages="$errors->get('verify')" class="mt-2" />
            </div>

            <div class="mt-10 flex items-center justify-between">
                <x-buttons.primary-button class="w-full bg-blue-ui px-4 py-[14px] text-sm text-white">
                    {{ __('Verifikasi') }}
                </x-buttons.primary-button>
            </div>
        </form>
    </div>
    <div class="fixed bottom-8 flex">
        <div>
            <button
                {{ $disabled_reverify ? 'disabled' : '' }}
                wire:click="resendCode"
                wire:loading.class="opacity-50"
                wire:loading.attr="disabled"
                wire:target.except="null"
            >
                <span
                    @class([
                        'font-bold',
                        'cursor-not-allowed text-light-grey' => $disabled_reverify,
                        'cursor-pointer text-blue-ui' => $disabled_reverify === false,
                    ])
                >
                    Kirim Ulang Kode
                </span>
            </button>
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
        const verificationCounter = document.getElementById('verification-counter');
        verificationCounter.textContent = 60;

        Livewire.on('play the countdown', () => {
            countdown();
        });

        function countdown() {
            let counter = 60;

            const counterInterval = setInterval(() => {
                const element = document.getElementById('verification-counter');
                if (counter > 0) {
                    counter--;
                    element.textContent = counter;
                } else {
                    element.textContent = 0;
                    $wire.dispatch('activate reverify button');
                    clearInterval(counterInterval);
                }
            }, 1000);
        }
    </script>
@endscript
