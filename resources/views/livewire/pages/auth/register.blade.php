<?php

use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component {
    // public string $name = '';
    // public string $email = '';
    // public string $password = '';
    // public string $password_confirmation = '';

    public $account_type = '';

    /**
     * Handle an incoming registration request.
     */
    public function register()
    {
        // return $this->redirect(route('register.company.user.profile'));
        // $validated = $this->validate([
        //     'name' => ['required', 'string', 'max:255'],
        //     'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
        // 'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        // ]);

        // $validated['password'] = Hash::make($validated['password']);

        // event(new Registered(($user = User::create($validated))));

        // Auth::login($user);

        session()->put('account_type', $this->account_type);
        // dd(session()->get('account_type'));

        switch ($this->account_type) {
            case 'company':
                return $this->redirect(route('register.company.user.profile'));
            case 'personal':
                // dd($this->account_type);
                return $this->redirect(route('register.personal.user.profile'));
            case 'practitioner':
                break;
            default:
                break;
        }

        // $this->redirect(route('register.company.user.profile'));
    }
}; ?>

<div class="grid h-full place-items-center">
    <div class="mx-auto my-28 w-[400px]">
        <h2 class="text-2xl font-medium">Buat Akun</h2>
        <p class="mt-2">Pilih jenis akun sesuai kebutuhan Anda</p>
        <form wire:submit="register">
            <div class="mt-10 flex gap-x-[10px]">
                <label
                    for="compnay"
                    class="flex h-32 w-32 flex-col items-center justify-center rounded-lg border-2 border-transparent text-center shadow-account-type has-[:checked]:border-blue-ui has-[:checked]:text-blue-ui"
                >
                    <input
                        type="radio"
                        id="compnay"
                        name="account_type"
                        wire:model="account_type"
                        class="hidden"
                        value="company"
                    />
                    <x-icon-building class="h-6 w-6" />
                    Perusahaan
                </label>
                <label
                    for="personal"
                    class="flex h-32 w-32 flex-col items-center justify-center rounded-lg border-2 border-transparent text-center shadow-account-type has-[:checked]:border-blue-ui has-[:checked]:text-blue-ui"
                >
                    <input
                        type="radio"
                        id="personal"
                        name="account_type"
                        wire:model="account_type"
                        class="hidden"
                        value="personal"
                    />
                    <x-icon-user class="h-6 w-6" />
                    Personal
                </label>
                <label
                    for="practitioners"
                    class="flex h-32 w-32 flex-col items-center justify-center rounded-lg border-2 border-transparent text-center shadow-account-type has-[:checked]:border-blue-ui has-[:checked]:text-blue-ui"
                >
                    <input
                        type="radio"
                        id="practitioners"
                        name="account_type"
                        wire:model="account_type"
                        class="hidden"
                        value="practitioner"
                    />
                    <x-icon-stethoscope class="h-6 w-6" />
                    Praktisi
                </label>
            </div>

            <div class="mt-10 flex items-center justify-end">
                <x-primary-button
                    class="w-full px-4 py-[14px] text-sm text-white"
                >
                    {{ __('Lanjutkan') }}
                </x-primary-button>
            </div>
        </form>
    </div>
    <div class="fixed bottom-8 flex">
        <div>
            <span>
                Udah punya akun?
                <a href="/login" wire:navigate class="font-bold text-blue-600">
                    Login disini
                </a>
            </span>
        </div>
        <div class="fixed bottom-5 right-10">
            <livewire:components.need-help-button />
        </div>
    </div>
</div>
