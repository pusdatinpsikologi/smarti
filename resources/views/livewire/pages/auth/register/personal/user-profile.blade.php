<?php

use App\Livewire\Forms\UserFilling;
use App\Models\User;
use App\Services\UserService;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Validation\Rules\Password;

new #[Layout('layouts.authentication')] class extends Component {
    // public $name = '';
    // public $email = '';
    // public $password = '';
    // public $password_confirmation = '';

    private $userService;
    public UserFilling $form;
    
    public function boot(UserService $userService)
    {
        $this->userService = $userService;
    }

    // public function register()
    // {
    //     $validated = $this->validate([
    //         'name' => ['required', 'string', 'max:255'],
    //         'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
    //         'password' => ['required', 'string', 'confirmed', Password::defaults()],
    //     ]);

    //     $user = User::factory()->create($validated);
    //     $user->sendEmailVerificationNotification();

    //     session()->put('user-data', $user);
    //     return $this->redirect(route('register.personal.verify.email'));
    // }

    public function register()
    {
        // $validated = $this->validate([
        //     $this->form->name => ['required', 'string', 'max:255'],
        //     $this->form->email => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
        //     $this->form->password => ['required', 'string', 'confirmed', Password::defaults()],
        // ]);

        $user = $this->userService->create($this->form->validated());
        $user->sendEmailVerificationNotification();

        session()->put('user-data', $user);
        $this->redirectRoute('register.personal.verify.email');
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
                    <span>Akun Personal</span>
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
                    wire:model="form.name"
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
                    wire:model="form.email"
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
                    wire:model="form.password"
                    id="hs-toggle-password"
                    class="mt-1 block w-full"
                    type="password"
                    placeholder="Password"
                    name="password"
                    required
                    autocomplete="current-password"
                />

                <x-forms.text-input-toggle-password
                    wire:model="form.password_confirmation"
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
