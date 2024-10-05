<?php

use App\Models\User;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component {
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public array $breadcrumbs = [];

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Akun Perusahaan',
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'User',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    public function register()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:' . User::class,
            ],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::defaults(),
            ],
        ]);

        session()->put('account_profile', $validated);

        $this->redirect('/register/company/company-profile', navigate: true);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/register', navigate: true);
    }
};
?>

<div class="grid h-full place-items-center">
    <div
        class="mx-auto my-28 flex h-full w-[400px] flex-col justify-start gap-12 pt-10"
    >
        <a
            href="/register"
            wire:navigate
            class="w-fit rounded bg-white p-4 shadow-chevron-button"
        >
            <x-icon-chevron-left />
        </a>

        <div>
            <livewire:components.breadcrumbs
                :breadcrumbs="$this->breadcrumbs"
            />
            <h1 class="mt-3 text-3xl font-bold">Profile Anda</h1>
        </div>

        <form wire:submit="register" class="flex flex-col gap-[30px]">
            <div>
                <x-forms.input-label
                    for="name"
                    :value="__('Nama Lengkap')"
                    class="font-semibold"
                />
                <x-forms.text-input
                    wire:model="name"
                    placeholder="Emilia"
                    id="name"
                    class="mt-1 block w-full"
                    type="text"
                    name="name"
                    required
                    autofocus
                    autocomplete="username"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-forms.input-label
                    for="email"
                    :value="__('Email')"
                    class="font-semibold"
                />
                <x-forms.text-input
                    wire:model="email"
                    placeholder="me@emilia.com"
                    id="email"
                    class="mt-1 block w-full"
                    type="email"
                    name="email"
                    required
                    autofocus
                    autocomplete="username"
                />
                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2"
                />
            </div>

            <div class="mt-4">
                <x-forms.input-label
                    for="password"
                    :value="__('Password')"
                    class="font-semibold"
                />

                <x-forms.text-input-toggle-password
                    wire:model="password"
                    id="hs_toggle_password"
                    identifier="hs_toggle_password"
                    class="mt-1 block w-full"
                    type="password"
                    placeholder="Password"
                    name="password"
                    required
                    autocomplete="current-password"
                />

                <x-forms.text-input-toggle-password
                    wire:model="password_confirmation"
                    id="hs_toggle_password_confirmation"
                    identifier="hs_toggle_password_confirmation"
                    class="mt-[10px] block w-full"
                    type="password"
                    placeholder="Konfirmasi Password"
                    name="confirmPassword"
                    required
                    autocomplete="current-password"
                />

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2"
                />
            </div>

            <div class="mt-10">
                <x-primary-button
                    class="w-full px-4 py-[14px] text-sm text-white"
                >
                    Lanjut
                </x-primary-button>
            </div>
        </form>
    </div>
</div>
