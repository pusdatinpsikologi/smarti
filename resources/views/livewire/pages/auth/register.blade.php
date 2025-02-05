<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component {
    public $account_type = '';

    /**
     * Handle an incoming registration request.
     */
    public function register()
    {
        session()->put('account_type', $this->account_type);

        if ($this->account_type === 'company') {
            return $this->redirect('register/company/profile', navigate: true);
        }

        if ($this->account_type === 'personal') {
            return $this->redirect('register/personal/profile', navigate: true);
        }

        if ($this->account_type === 'practitioner') {
            return $this->redirect('register/practitioner/profile', navigate: true);
        }
    }
};
?>

<div class="flex h-full place-items-center">
    <div class="mx-auto my-28 w-[400px]">
        <h2 class="font-quicksand text-3xl font-bold">Buat Akun</h2>
        <p class="mt-2">Pilih jenis akun sesuai kebutuhan Anda</p>
        <div>
            <div class="mt-10 flex items-center justify-center gap-x-[10px]">
                <label
                    for="company"
                    class="transition-300 flex h-32 w-32 cursor-pointer flex-col items-center justify-center gap-y-4 rounded-lg border-2 border-transparent bg-white text-center text-sm text-black-ui shadow-account-type has-[:checked]:border-blue-ui has-[:checked]:text-blue-ui"
                >
                    <input
                        type="radio"
                        id="company"
                        name="account_type"
                        wire:model="account_type"
                        class="hidden"
                        value="company"
                    />
                    <x-icon-building-2 class="h-9 w-9" />
                    Perusahaan
                </label>
                <label
                    for="personal"
                    class="transition-300 flex h-32 w-32 cursor-pointer flex-col items-center justify-center gap-y-4 rounded-lg border-2 border-transparent bg-white text-center text-sm text-black-ui shadow-account-type has-[:checked]:border-blue-ui has-[:checked]:text-blue-ui"
                >
                    <input
                        type="radio"
                        id="personal"
                        name="account_type"
                        wire:model="account_type"
                        class="hidden"
                        value="personal"
                    />
                    <x-icon-user class="h-9 w-9" />
                    Personal
                </label>

                <label
                    for="practitioners"
                    class="transition-300 flex h-32 w-32 cursor-pointer flex-col items-center justify-center gap-y-4 rounded-lg border-2 border-transparent bg-white text-center text-sm text-black-ui shadow-account-type has-[:checked]:border-blue-ui has-[:checked]:text-blue-ui"
                >
                    <input
                        type="radio"
                        id="practitioners"
                        name="account_type"
                        wire:model="account_type"
                        class="hidden"
                        value="practitioner"
                    />
                    <x-icon-stethoscope class="h-9 w-9" />
                    Praktisi
                </label>
            </div>

            <div class="mt-10 flex items-center justify-end">
                <x-buttons.primary-button
                    wire:click="register"
                    class="w-full bg-blue-ui px-4 py-[14px] text-sm text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Lanjutkan') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>
    <div class="fixed bottom-8 flex">
        <div>
            <span>
                Udah punya akun?
                <a href="/login" wire:navigate class="font-bold text-blue-600">Login disini</a>
            </span>
        </div>
        {{--
            <div class="fixed bottom-5 right-10">
            <livewire:components.need-help-button />
            </div>
        --}}
    </div>
</div>
