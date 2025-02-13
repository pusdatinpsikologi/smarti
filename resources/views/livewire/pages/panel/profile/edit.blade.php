<?php

use App\Services\UserService;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Livewire\Forms\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Actions\Logout;

new #[Layout('layouts.app')] class extends Component {
    private $userService;
    public Profile $profile;

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public $showModal = false;
    public $showNewPasswordModal = false;
    public $maximum_date;
    public $user;

    public function setFormData()
    {
        $this->user = Auth::user();

        $this->profile->name = $this->user->name;
        $this->profile->email = $this->user->email;
        $this->profile->phone_number = $this->user->phone_number ?? '';
        $this->profile->gender = $this->user->gender === null ? $profile->gender : '';
        $this->profile->birthplace = $this->user->birthplace ?? '';
        $this->profile->birthdate =
            $this->user->birthdate === null ? date('Y-m-d') : $this->user->birthdate->format('Y-m-d');
        $this->profile->education = $this->user->education ?? '';
        $this->profile->major = $this->user->major ?? '';
        $this->profile->address = $this->user->address ?? '';
        $this->profile->province = $this->user->province ?? '';
        $this->profile->city = $this->user->city ?? '';
    }

    public function mount()
    {
        $this->setFormData();

        $this->maximum_date = now()
            ->subYears(5)
            ->toDateString();
    }

    public function boot(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function updateProfileInformation()
    {
        $this->user = Auth::user();

        $validated = $this->validate();

        $this->user->fill($validated);

        if ($this->user->isDirty('email')) {
            $this->user->email_verified_at = null;
        }

        $this->user->save();

        $this->dispatch(
            'show-toast-success',
            title: 'Perubahan Profil',
            description: 'Profil anda berhasil diperbaharui',
        );
    }

    public function confirmCurrentPassword()
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
            ]);
            $this->showModal = false;
            $this->showNewPasswordModal = true;
        } catch (ValidationException $e) {
            $this->showModal = true;
            $this->reset('current_password');

            throw $e;
        }
    }

    public function showPasswordModal()
    {
        $this->showModal = true;
        $this->dispatch('change current password');
    }

    public function cancelChangePassword()
    {
        $this->reset();
        $this->resetErrorBag();
        $this->showModal = false;
        $this->showNewPasswordModal = false;
    }

    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
            $this->showNewPasswordModal = false;
        } catch (ValidationException $e) {
            $this->reset('password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('password', 'password_confirmation');
        $this->dispatch(
            'show-toast-success',
            title: 'Update Password Berhasil',
            description: 'Password Anda telah diperbaharui, silahkan login kembali',
        );
        $this->dispatch('logout');
    }

    #[On('redirect to logout')]
    public function redirectToLogout()
    {
        $this->dispatch('logout');
    }

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirectRoute('login', navigate: true);
    }

    public function backToProfile()
    {
        return $this->redirectRoute('profile', navigate: true);
    }
};
?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Profile</h2>
    <div class="px-8 pb-4">
        <form wire:submit="updateProfileInformation" class="space-y-6">
            <div class="mx-auto flex flex-col gap-10">
                <div
                    class="relative mx-auto flex h-[134px] w-[134px] items-center justify-center rounded-full bg-slate-100"
                >
                    @if (true)
                        <div class="h-full w-full overflow-hidden rounded-full">
                            <div
                                class="h-full w-full bg-cover"
                                style="background-image: url('/private/avatar/profile-avatar.png')"
                            ></div>
                        </div>
                    @else
                        <x-icon-user class="h-20 w-20" />
                    @endif

                    <label
                        for="profile"
                        class="absolute bottom-0 right-0 inline-flex cursor-pointer rounded-md bg-slate-100 p-[11px] shadow-md"
                    >
                        <input type="file" name="profile" id="profile" class="hidden" />

                        <x-icon-camera />
                    </label>
                </div>
                <section class="flex flex-col gap-4">
                    <div>
                        <h2 class="mb-1 text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Akun Anda') }}
                        </h2>
                        <livewire:components.divider />
                    </div>

                    <x-toast-success />

                    <div class="flex flex-col gap-4">
                        <div class="flex flex-col gap-1">
                            <x-forms.input-label for="name" :value="__('Nama Lengkap')" class="font-semibold" />
                            <x-forms.text-input
                                wire:model="profile.name"
                                id="name"
                                name="name"
                                type="text"
                                class="mt-1 block w-full"
                                required
                                autofocus
                                autocomplete="name"
                            />
                            <x-forms.input-error class="mt-2" :messages="$errors->get('profile.name')" />
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label for="email" :value="__('Email')" class="font-semibold" />

                                <x-forms.text-input
                                    wire:model="profile.email"
                                    id="email"
                                    name="email"
                                    type="email"
                                    class="mt-1 block w-full"
                                    required
                                    autocomplete="username"
                                />
                                <x-forms.input-error class="mt-2" :messages="$errors->get('profile.email')" />

                                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                                    <div wire:init="redirectToLogout">
                                        <p class="mt-2 text-sm text-gray-800 dark:text-gray-200">
                                            {{ __('Email anda sudah berubah, silahkan untuk login kembali.') }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label for="email" :value="__('Password')" class="font-semibold" />

                                <div class="relative">
                                    <x-forms.text-input
                                        type="password"
                                        class="mt-1 block w-full"
                                        disabled
                                        placeholder="••••••••"
                                    />

                                    {{-- confirm password modal --}}
                                    <div wire:key="{{ rand() }}">
                                        <div x-data="{ modalOpen: $wire.entangle('showModal') }">
                                            <x-buttons.primary-button
                                                type="button"
                                                wire:click="showPasswordModal"
                                                class="absolute right-2 top-[55%] h-8 w-[91px] -translate-y-1/2 bg-blue-ui text-[10px] text-white"
                                            >
                                                Ubah Password
                                            </x-buttons.primary-button>
                                            <x-forms.modal modalOpen="modalOpen">
                                                <form
                                                    wire:submit="confirmCurrentPassword"
                                                    x-data="{ showPassword: false }"
                                                >
                                                    <div class="mt-4 flex flex-col gap-4">
                                                        <div class="flex items-center justify-center">
                                                            <x-icon-pass-key />
                                                        </div>
                                                        <div class="flex flex-col gap-2 text-center">
                                                            <span class="text-2xl font-bold">Ubah Password</span>
                                                            <p class="font-medium text-secondary-gray">
                                                                Masukan password lama Anda sebelum ubah password
                                                            </p>
                                                        </div>

                                                        <div class="relative">
                                                            <input
                                                                wire:model="current_password"
                                                                id="current-password"
                                                                :type="showPassword ? 'text' : 'password'"
                                                                name="current_password"
                                                                required
                                                                autocomplete="current-password"
                                                                class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                                            />
                                                            <button
                                                                type="button"
                                                                class="absolute end-0 top-0 rounded-e-md p-3.5"
                                                                @click="showPassword = !showPassword"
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
                                                                    <path
                                                                        class="hs-password-active:hidden"
                                                                        d="M9.88 9.88a3 3 0 1 0 4.24 4.24"
                                                                    ></path>
                                                                    <path
                                                                        class="hs-password-active:hidden"
                                                                        d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
                                                                    ></path>
                                                                    <path
                                                                        class="hs-password-active:hidden"
                                                                        d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
                                                                    ></path>
                                                                    <line
                                                                        class="hs-password-active:hidden"
                                                                        x1="2"
                                                                        x2="22"
                                                                        y1="2"
                                                                        y2="22"
                                                                    ></line>
                                                                    <path
                                                                        class="hs-password-active:block hidden"
                                                                        d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
                                                                    ></path>
                                                                    <circle
                                                                        class="hs-password-active:block hidden"
                                                                        cx="12"
                                                                        cy="12"
                                                                        r="3"
                                                                    ></circle>
                                                                </svg>
                                                            </button>
                                                        </div>

                                                        <x-forms.input-error
                                                            class="mt-2"
                                                            :messages="$errors->get('current_password')"
                                                        />
                                                        <div class="flex items-center justify-center gap-4">
                                                            <x-buttons.secondary-button
                                                                type="submit"
                                                                class="h-[38px] text-sm font-semibold"
                                                            >
                                                                {{ __('Konfirmasi') }}
                                                            </x-buttons.secondary-button>
                                                            <x-buttons.primary-button
                                                                type="button"
                                                                class="h-[38px] w-[75px] bg-blue-ui text-white"
                                                                wire:click="cancelChangePassword"
                                                            >
                                                                {{ __('Cancel') }}
                                                            </x-buttons.primary-button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </x-forms.modal>
                                        </div>
                                    </div>

                                    {{-- create new password modal --}}

                                    <div wire:key="{{ rand() }}">
                                        <div
                                            x-data="{
                                                modalOpen: $wire.entangle('showNewPasswordModal'),
                                                showPassword: false,
                                                showConfirmationPassword: false,
                                            }"
                                        >
                                            <x-forms.modal modalOpen="modalOpen">
                                                <form wire:submit="updatePassword">
                                                    <div class="mt-4 flex flex-col gap-4">
                                                        <div class="flex items-center justify-center">
                                                            <x-icon-pass-key />
                                                        </div>

                                                        <div class="flex flex-col gap-2 text-center">
                                                            <span class="text-2xl font-bold">Buat Password Baru</span>
                                                            <p class="font-medium text-secondary-gray">
                                                                Masukan password baru Anda dan konfirmasi password
                                                            </p>
                                                        </div>

                                                        <div class="flex flex-col gap-2">
                                                            <x-forms.input-label
                                                                for="password"
                                                                :value="__('Password Baru')"
                                                                class="font-semibold"
                                                            />

                                                            <div class="relative">
                                                                <input
                                                                    wire:model="password"
                                                                    :type="showPassword ? 'text' : 'password'"
                                                                    name="current_password"
                                                                    required
                                                                    autocomplete="current-password"
                                                                    class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                                                />
                                                                <button
                                                                    type="button"
                                                                    class="absolute end-0 top-0 rounded-e-md p-3.5"
                                                                    @click="showPassword = !showPassword"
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
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M9.88 9.88a3 3 0 1 0 4.24 4.24"
                                                                        ></path>
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
                                                                        ></path>
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
                                                                        ></path>
                                                                        <line
                                                                            class="hs-password-active:hidden"
                                                                            x1="2"
                                                                            x2="22"
                                                                            y1="2"
                                                                            y2="22"
                                                                        ></line>
                                                                        <path
                                                                            class="hs-password-active:block hidden"
                                                                            d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
                                                                        ></path>
                                                                        <circle
                                                                            class="hs-password-active:block hidden"
                                                                            cx="12"
                                                                            cy="12"
                                                                            r="3"
                                                                        ></circle>
                                                                    </svg>
                                                                </button>
                                                            </div>

                                                            <x-forms.input-error
                                                                class="mt-2"
                                                                :messages="$errors->get('password')"
                                                            />

                                                            <x-forms.input-label
                                                                for="password_confirmation"
                                                                :value="__('Konfirmasi Password')"
                                                                class="font-semibold"
                                                            />
                                                            <div class="relative">
                                                                <input
                                                                    wire:model="password_confirmation"
                                                                    :type="showConfirmationPassword ? 'text' : 'password'"
                                                                    name="current_password"
                                                                    required
                                                                    autocomplete="current-password"
                                                                    class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-800 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                                                />
                                                                <button
                                                                    type="button"
                                                                    class="absolute end-0 top-0 rounded-e-md p-3.5"
                                                                    @click="showConfirmationPassword = !showConfirmationPassword"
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
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M9.88 9.88a3 3 0 1 0 4.24 4.24"
                                                                        ></path>
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
                                                                        ></path>
                                                                        <path
                                                                            class="hs-password-active:hidden"
                                                                            d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
                                                                        ></path>
                                                                        <line
                                                                            class="hs-password-active:hidden"
                                                                            x1="2"
                                                                            x2="22"
                                                                            y1="2"
                                                                            y2="22"
                                                                        ></line>
                                                                        <path
                                                                            class="hs-password-active:block hidden"
                                                                            d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
                                                                        ></path>
                                                                        <circle
                                                                            class="hs-password-active:block hidden"
                                                                            cx="12"
                                                                            cy="12"
                                                                            r="3"
                                                                        ></circle>
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                            <x-forms.input-error
                                                                class="mt-2"
                                                                :messages="$errors->get('password_confirmation')"
                                                            />
                                                        </div>

                                                        <div class="flex items-center justify-center gap-4">
                                                            <x-buttons.secondary-button
                                                                type="submit"
                                                                class="h-[38px] text-sm font-semibold"
                                                            >
                                                                {{ __('Ubah Password') }}
                                                            </x-buttons.secondary-button>
                                                            <x-buttons.primary-button
                                                                type="button"
                                                                class="h-[38px] w-[75px] bg-blue-ui text-white"
                                                                wire:click="cancelChangePassword"
                                                            >
                                                                {{ __('Cancel') }}
                                                            </x-buttons.primary-button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </x-forms.modal>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="flex flex-col gap-4">
                    <div>
                        <h2 class="mb-1 text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Data Anda') }}
                        </h2>
                        <livewire:components.divider />
                    </div>

                    <div class="flex flex-col gap-4">
                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="phone_number"
                                    :value="__('Nomer Ponsel')"
                                    class="font-semibold"
                                />

                                <x-forms.text-input
                                    wire:model="profile.phone_number"
                                    id="phone_number"
                                    name="phone_number"
                                    class="mt-1 block w-full"
                                    required
                                    type="text"
                                    onkeypress="return /[0-9]/i.test(event.key)"
                                />
                            </div>

                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label for="gender" :value="__('Jenis Kelamin')" class="font-semibold" />
                                <x-forms.select-box wire:model.fill="profile.gender">
                                    <option value="pria">Pria</option>
                                    <option value="wanita">Wanita</option>
                                </x-forms.select-box>
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="birthplace"
                                    :value="__('Tempat Lahir')"
                                    class="font-semibold"
                                />

                                <x-forms.text-input
                                    wire:model="profile.birthplace"
                                    id="birthplace"
                                    name="birthplace"
                                    class="mt-1 block w-full"
                                    required
                                />
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="birthdate"
                                    :value="__('Tanggal Lahir')"
                                    class="font-semibold"
                                />
                                <input
                                    wire:model="profile.birthdate"
                                    type="date"
                                    id="birthdate"
                                    name="birthdate"
                                    max="{{ $maximum_date }}"
                                    class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:pointer-events-none disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                />
                            </div>
                        </div>

                        <div
                            class="flex gap-5"
                            x-data="{
                                disabled: true,
                                selectedValue: '',
                                educationOptions: [
                                    'SD',
                                    'SMP',
                                    'SMA',
                                    'D1',
                                    'D2',
                                    'D3',
                                    'D4',
                                    'S1',
                                    'S2',
                                    'S3',
                                ],
                            }"
                        >
                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label
                                    for="education"
                                    :value="__('Pendidikan Terakhir')"
                                    class="font-semibold"
                                />

                                <x-forms.select-box
                                    wire:model="profile.education"
                                    x-model="selectedValue"
                                    @change="disabled = selectedValue === 'SD' || selectedValue === 'SMP'"
                                >
                                    <template x-for="option in educationOptions">
                                        <option x-text="option"></option>
                                    </template>
                                </x-forms.select-box>
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label for="major" :value="__('Jurusan')" class="font-semibold" />
                                <x-forms.text-input
                                    wire:model="profile.major"
                                    id="major"
                                    name="major"
                                    class="mt-1 block w-full"
                                    x-bind:disabled="disabled"
                                />
                            </div>
                        </div>

                        <div class="flex">
                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label
                                    for="address"
                                    :value="__('Alamat Lengkap')"
                                    class="font-semibold"
                                />

                                <x-forms.text-area wire:model="profile.address" class="h-[107px]" placeholder="" />
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label for="province" :value="__('Provinsi')" class="font-semibold" />

                                <x-forms.select-box wire:model="profile.province">
                                    <option value="" disabled>Pilih</option>
                                    <option value="jakarta">Jakarta</option>
                                    <option value="jabar">Jawa Barat</option>
                                    <option value="jatim">Jawa Timur</option>
                                </x-forms.select-box>
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label for="city" :value="__('Kota')" class="font-semibold" />
                                <x-forms.select-box wire:model="profile.city">
                                    <option value="" disabled>Pilih</option>
                                    <option value="depok">Depok</option>
                                    <option value="jakarta">Jakarta</option>
                                </x-forms.select-box>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div class="flex gap-2">
                <div>
                    <x-buttons.primary-button
                        class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    >
                        {{ __('Perbaharui Data') }}
                    </x-buttons.primary-button>
                    <x-action-message class="me-3" on="profile-updated">
                        {{ __('Berhasil perbaharui data anda.') }}
                    </x-action-message>
                </div>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="backToProfile"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </form>
        {{--
            <div class="float-right">
            <livewire:components.need-help-button />
            </div>
        --}}
        <livewire:components.chat-drawer />
    </div>
</div>

@script
    <script>
        Livewire.on('logout', () => {
            setTimeout(() => {
                $wire.logout();
            }, 3000);
        });
    </script>
@endscript
