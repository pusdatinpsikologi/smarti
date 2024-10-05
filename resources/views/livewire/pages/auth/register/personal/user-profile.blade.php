<?php

use App\DTO\Users\CreateUser;
use App\Livewire\Forms\LoginForm;
use App\Livewire\Forms\UserFilling;
use App\Services\UserService;
use App\Services\UserPermissionsService;
use App\Services\RandomizeService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\Attributes\On;

new #[Layout('layouts.authentication')] class extends Component {
    private $userService;
    private $randomizeService;
    private $userPermissionService;

    public UserFilling $form;
    public LoginForm $hidden;

    public $breadcrumbs = [];

    public function boot(
        UserService $userService,
        RandomizeService $randomizeService,
        UserPermissionsService $userPermissionService,
    ) {
        $this->userService = $userService;
        $this->randomizeService = $randomizeService;
        $this->userPermissionService = $userPermissionService;
    }

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Akun Personal',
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
        $data = array_merge($this->form->validated(), [
            'verification_code' => $this->randomizeService->setVerificationCode(),
        ]);

        $userDTO = new CreateUser(
            $data['name'],
            $data['email'],
            $data['password'],
            $data['verification_code'],
            'individual',
        );

        $user = $this->userService->create($userDTO);
        $this->userPermissionService->assignRoleToB2C($user->app_id);

        $account_profile = [
            'email' => $data['email'],
            'password' => $data['password'],
        ];

        session()->put('user-data', $user);
        $this->authenticate($account_profile);
        $this->redirectRoute('register.verify.email');
    }

    public function authenticate($account_profile)
    {
        $this->hidden->fill([
            'email' => $account_profile['email'],
            'password' => $account_profile['password'],
        ]);
        $this->hidden->authenticate();

        Session::regenerate();
        $this->redirectIntended(
            default: route('dashboard', absolute: false),
            navigate: true,
        );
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
                    for="form.name"
                    :value="__('Nama Lengkap')"
                    class="font-semibold"
                />
                <x-forms.text-input
                    wire:model="form.name"
                    placeholder="Emilia"
                    id="form.name"
                    class="mt-1 block w-full"
                    type="text"
                    name="form.name"
                    required
                    autofocus
                    autocomplete="username"
                />
                <x-input-error
                    :messages="$errors->get('form.name')"
                    class="mt-2"
                />
            </div>

            <div>
                <x-forms.input-label
                    for="form.email"
                    :value="__('Email')"
                    class="font-semibold"
                />
                <x-forms.text-input
                    wire:model="form.email"
                    placeholder="me@emailia.com"
                    id="form.email"
                    class="mt-1 block w-full"
                    type="email"
                    name="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />
                <x-input-error
                    :messages="$errors->get('form.email')"
                    class="mt-2"
                />
            </div>

            <div class="mt-4">
                <x-forms.input-label
                    for="form.password"
                    :value="__('Password')"
                    class="font-semibold"
                />

                <x-forms.text-input-toggle-password
                    wire:model="form.password"
                    id="hs_toggle_password"
                    identifier="hs_toggle_password"
                    class="mt-1 block w-full"
                    type="password"
                    placeholder="Password"
                    name="form.password"
                    required
                    autocomplete="current-password"
                />

                <x-forms.text-input-toggle-password
                    wire:model="form.password_confirmation"
                    id="hs_toggle_password_confirmation"
                    identifier="hs_toggle_password_confirmation"
                    class="mt-[10px] block w-full"
                    type="password"
                    placeholder="Konfirmasi Password"
                    name="form.password_confirmation"
                    required
                    autocomplete="current-password"
                />

                <x-input-error
                    :messages="$errors->get('form.password')"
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
