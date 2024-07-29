<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Notifications\EmailVerification;

new #[Layout('layouts.authentication')] class extends Component {
    /**
     * Send an email verification notification to the user.
     */
    // public function sendVerification(): void
    // {
    //     if (Auth::user()->hasVerifiedEmail()) {
    //         $this->redirectIntended(
    //             default: route('dashboard', absolute: false),
    //             navigate: true,
    //         );

    //         return;
    //     }

    //     Auth::user()->sendEmailVerificationNotification();

    //     Session::flash('status', 'verification-link-sent');
    // }

    /**
     * Log the current user out of the application.
     */
    public $inputCode;

    public function mount()
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }
        $this->sendVerificationCode();
    }

    public function sendVerificationCode()
    {
        $expiresAt = Session::get('verification_code_expires_at');

        // Cek apakah kode verifikasi yang ada belum kedaluwarsa
        if ($expiresAt && now()->lessThan($expiresAt)) {
            return;
        }
        $verificationCode = rand(100000, 999999);
        $expiresAt = now()->addMinutes(10);
        Session::put('verification_code', $verificationCode);
        Session::put('verification_code_expires_at', $expiresAt);

        // Send email
        Auth::user()->notify(new EmailVerification($verificationCode));
        session()->flash('message', 'Kode verifikasi baru telah dikirim.');
    }

    public function verifyCode()
    {
        $sessionCode = Session::get('verification_code');
        $expiresAt = Session::get('verification_code_expires_at');

        if (!$expiresAt || now()->greaterThan($expiresAt)) {
            return;
        }

        if ((int) $this->inputCode == $sessionCode) {
            Session::forget('verification_code'); // Hapus kode dari session
            Session::forget('verification_code_expires_at');
            // Clear the code from session
            Auth::user()->update([
                'email_verified_at' => now(), // Update verified_at column
            ]);
            session()->flash('message', 'Email berhasil diverifikasi.');

            return redirect()->route('onboard');
        } else {
            session()->flash('error', 'Kode verifikasi salah.');
        }
    }

    public function resendCode()
    {
        // Generate kode verifikasi baru dan waktu kedaluwarsa
        $verificationCode = rand(100000, 999999);
        $expiresAt = now()->addMinutes(10); // Tentukan waktu kedaluwarsa 10 menit ke depan

        // Simpan kode verifikasi dan waktu kedaluwarsa ke session
        Session::put('verification_code', $verificationCode);
        Session::put('verification_code_expires_at', $expiresAt);

        // Kirim email
        session()->flash('message', 'Kode verifikasi baru telah dikirim.');
        Auth::user()->notify(new EmailVerification($verificationCode));

        // Notifikasi pengguna bahwa kode baru telah dikirim
    }

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="grid h-full place-items-center">
    <div class="mx-auto my-28 flex w-[400px] flex-col">
        <h2 class="text-2xl font-medium">Verifikasi</h2>
        <p class="mb-[40px] text-sm font-semibold text-gray-600 dark:text-gray-400">
            {{ __('Kode verifikasi sudah dikirimkan ke email Anda alamat@email.com.') }}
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
                <x-forms.text-input wire:model="inputCode" id="verify" placeholder="Emilia" class="mt-1 block w-full"
                    type="number" name="verify" required autofocus />
                <x-input-error :messages="$errors->get('verify')" class="mt-2" />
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
            <span wire:click='resendCode'>
                <a href="" class="font-bold text-blue-600">Kirim Ulang Kode</a>
            </span>
        </div>
        <div class="fixed bottom-5 right-10">
            <livewire:components.need-help-button />
        </div>
    </div>
</div>
