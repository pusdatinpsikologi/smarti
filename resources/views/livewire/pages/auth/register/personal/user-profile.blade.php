<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Validation\Rules\Password;

new #[Layout('layouts.authentication')] class extends Component {
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';

    public function register()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ]);

        $user = User::factory()->create($validated);

        // Kirim email verifikasi
        $user->sendEmailVerificationNotification();

        // session()->put('account_profile', $validated);

        // User::factory()->create([
        //     'name' => $validated['name'],
        //     'email' => $validated['email'],
        //     'password' => Hash::make($validated['password']),
        //     'email_verified_at' => null,
        // ]);

        

        // dd($this->only(['name', 'email', 'password', 'password_confirmation']));
        // dd(session());

        $this->redirect(route('register.personal.verify.email'));
    }
};
?>

<div class="grid h-full place-items-center">
    <div
        class="mx-auto my-28 flex h-full w-[400px] flex-col justify-start gap-12 pt-10"
    >
        <a
            href="{{ route('register') }}"
            class="w-fit rounded bg-white p-4 shadow-chevron-button"
        >
            <x-icon-chevron-left />
        </a>

        <div>
            <hgroup class="flex items-center gap-x-4">
                <p class="inline-flex items-center space-x-[10px] text-blue-ui">
                    <x-icon-user class="h-4 w-4" />
                    <span>Akun Perusahaan</span>
                </p>
                <x-icon-chevron-right class="h-3 w-3" />
                <p class="font-semibold text-black-ui">User</p>
            </hgroup>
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
                    placeholder="me@emailia.com"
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
                    id="hs-toggle-password"
                    class="mt-1 block w-full"
                    type="password"
                    placeholder="Password"
                    name="password"
                    required
                    autocomplete="current-password"
                />

                <x-forms.text-input-toggle-password
                    wire:model="password_confirmation"
                    id="hs-toggle-password"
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
                <x-primary-button class="w-full text-white">
                    Lanjut
                </x-primary-button>
            </div>
        </form>
    </div>
</div>
