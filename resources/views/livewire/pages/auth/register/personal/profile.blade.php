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
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/register', navigate: true);
    }
};
?>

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
                <x-forms.input-label for="form.name" :value="__('Nama Lengkap')" class="font-semibold" />
                <x-forms.text-input
                    wire:model="form.name"
                    id="form.name"
                    class="mt-1 block w-full"
                    type="text"
                    name="form.name"
                    required
                    autofocus
                    autocomplete="off"
                />
                <x-forms.input-error :messages="$errors->get('form.name')" class="mt-2" />
            </div>

            <div>
                <x-forms.input-label for="form.email" :value="__('Email')" class="font-semibold" />
                <x-forms.text-input
                    wire:model="form.email"
                    id="form.email"
                    class="mt-1 block w-full"
                    type="email"
                    name="form.email"
                    required
                    autofocus
                    autocomplete="off"
                />
                <x-forms.input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            <div>
                <x-forms.input-label for="form.password" :value="__('Password')" class="font-semibold" />

                <div class="relative">
                    <input
                        wire:model="form.password"
                        id="input-with-password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                    />
                    <button type="button" class="absolute end-0 top-0 rounded-e-md p-3.5" id="button-with-password">
                        <svg
                            class="size-3.5 flex-shrink-0 text-gray-400 dark:text-neutral-600"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                            <path
                                class="hs-password-active:hidden"
                                d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
                            ></path>
                            <path
                                class="hs-password-active:hidden"
                                d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
                            ></path>
                            <line class="hs-password-active:hidden" x1="2" x2="22" y1="2" y2="22"></line>
                            <path
                                class="hs-password-active:block hidden"
                                d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
                            ></path>
                            <circle class="hs-password-active:block hidden" cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <div class="relative">
                    <input
                        wire:model="form.password_confirmation"
                        id="input-with-password-confirmation"
                        type="password"
                        name="form.password_confirmation"
                        required
                        placeholder="Konfirmasi Password"
                        autocomplete="current-password"
                        class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                    />
                    <button
                        type="button"
                        class="absolute end-0 top-0 rounded-e-md p-3.5"
                        id="button-with-password-confirmation"
                    >
                        <svg
                            class="size-3.5 flex-shrink-0 text-gray-400 dark:text-neutral-600"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path class="hs-password-active:hidden" d="M9.88 9.88a3 3 0 1 0 4.24 4.24"></path>
                            <path
                                class="hs-password-active:hidden"
                                d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
                            ></path>
                            <path
                                class="hs-password-active:hidden"
                                d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
                            ></path>
                            <line class="hs-password-active:hidden" x1="2" x2="22" y1="2" y2="22"></line>
                            <path
                                class="hs-password-active:block hidden"
                                d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
                            ></path>
                            <circle class="hs-password-active:block hidden" cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <x-forms.input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            <x-buttons.primary-button
                class="w-full bg-blue-ui px-4 py-[14px] text-sm text-white hover:bg-slightly-dark-blue-ui"
            >
                Lanjut
            </x-buttons.primary-button>
        </form>
    </div>
</div>

@script
    <script>
        document.getElementById('button-with-password').addEventListener('click', function () {
            input_with_password = document.getElementById('input-with-password');
            if (input_with_password.type === 'password') {
                input_with_password.type = 'text';
            } else {
                input_with_password.type = 'password';
            }
        });

        document.getElementById('button-with-password-confirmation').addEventListener('click', function () {
            input_with_password = document.getElementById('input-with-password-confirmation');
            if (input_with_password.type === 'password') {
                input_with_password.type = 'text';
            } else {
                input_with_password.type = 'password';
            }
        });
    </script>
@endscript
