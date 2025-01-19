<?php

use App\DTO\Users\CreateUser;
use App\DTO\Companies\CreateCompany;
use App\Livewire\Forms\LoginForm;
use App\Services\UserService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Locked;
use App\Models\User;
use Illuminate\Validation\Rules\Password;

new #[Layout('layouts.authentication')] class extends Component {
    private $userService;

    #[Locked]
    public string $email;

    #[Locked]
    public string $name;

    #[Validate]
    public string $password;

    #[Validate]
    public string $password_confirmation;

    public LoginForm $hidden;
    public $breadcrumbs = [];

    public function boot(UserService $userService)
    {
        $this->userService = $userService;
    }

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

        $this->email = request()->query('email');
        $this->name = request()->query('name');
    }

    public function register()
    {
        $this->validate([
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ]);

        $updated_user = $this->userService->updateUserPassword($this->email, $this->password);

        session()->put('user-data', $updated_user);

        $this->authenticate($this->email, $this->password);

        return $this->redirectRoute('register.verify.email');
    }

    public function authenticate($email, $password)
    {
        $this->hidden->fill([
            'email' => $email,
            'password' => $password,
        ]);

        $this->hidden->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/register', navigate: true);
    }
}; ?>

<div class="grid h-full place-items-center">
    <div class="flex h-full w-[400px] flex-col justify-center gap-8">
        <a href="/register" wire:navigate class="w-fit rounded-lg border bg-white px-3 py-[10px] shadow-chevron-button">
            <x-icon-chevron-left class="h-4 w-4" />
        </a>

        <div>
            <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
            <h1 class="mt-3 font-quicksand text-3xl font-bold">Profile Anda</h1>
        </div>

        <form wire:submit="register" class="flex flex-col gap-[30px]">
            <div>
                <x-forms.input-label for="name" :value="__('Nama Lengkap')" class="font-semibold" />
                <x-forms.text-input
                    wire:model="name"
                    id="name"
                    class="mt-1 block w-full"
                    type="text"
                    name="name"
                    required
                    autofocus
                    disabled
                    autocomplete="off"
                />
                <x-forms.input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-forms.input-label for="email" :value="__('Email')" class="font-semibold" />
                <x-forms.text-input
                    wire:model="email"
                    id="email"
                    class="mt-1 block w-full"
                    type="email"
                    name="email"
                    required
                    autofocus
                    disabled
                    autocomplete="off"
                />
                <x-forms.input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-forms.input-label for="password" :value="__('Password')" class="font-semibold" />

                <x-forms.text-input-toggle-password
                    wire:model="password"
                    id="hs_toggle_password"
                    identifier="hs_toggle_password"
                    class="mt-1 block w-full"
                    type="password"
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
                    name="password_confirmation"
                    required
                    autocomplete="current-password"
                />

                <x-forms.input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <x-buttons.primary-button
                class="w-full bg-blue-ui px-4 py-[14px] text-white hover:bg-slightly-dark-blue-ui"
            >
                {{ __('Lanjut') }}
            </x-buttons.primary-button>
        </form>
    </div>
</div>
