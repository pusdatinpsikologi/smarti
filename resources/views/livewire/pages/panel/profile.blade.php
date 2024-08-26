<?php

use App\Models\User;
use App\Services\UserService;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Validation\Rule;
use App\Livewire\Forms\Profile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts.app')] class extends Component {
    private $userService;
    public Profile $profile;

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    public $showModal = false;
    public $showNewPasswordModal = false;

    public function setFormData()
    {
        $user = Auth::user();

        $this->profile->name = $user->name;
        $this->profile->email = $user->email;
        $this->profile->phone_number = $user->phone_number ?? '';
        $this->profile->gender = $user->gender ?? '';
        $this->profile->birthplace = $user->birthplace ?? '';
        $this->profile->birthdate =
            $user->birthdate === null
                ? date('Y-m-d')
                : $user->birthdate->format('Y-m-d');
        $this->profile->education = $user->education ?? '';
        $this->profile->major = $user->major ?? '';
        $this->profile->address = $user->address ?? '';
        $this->profile->province = $user->province ?? '';
        $this->profile->city = $user->city ?? '';
    }

    public function mount()
    {
        $this->setFormData();
    }

    public function boot(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function updateProfileInformation()
    {
        $user = Auth::user();

        $validated = $this->validate();

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    public function sendVerification()
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(
                default: route('dashboard', absolute: false),
            );

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    public function confirmCurrentPassword()
    {
        try {
            $validated = $this->validate([
                'current_password' => [
                    'required',
                    'string',
                    'current_password',
                ],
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
                'password' => [
                    'required',
                    'string',
                    Password::defaults(),
                    'confirmed',
                ],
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

        $this->dispatch('password-updated');
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Profile</h2>
    <div class="px-8">
        <form wire:submit="updateProfileInformation" class="mt-6 space-y-6">
            <div class="mx-auto flex flex-col gap-[60px]">
                <section class="flex flex-col gap-4">
                    <div>
                        <h2
                            class="mb-1 text-lg font-medium text-gray-900 dark:text-gray-100"
                        >
                            {{ __('Akun Anda') }}
                        </h2>
                        <livewire:components.divider />
                    </div>

                    <div class="flex flex-col gap-4">
                        <div class="flex flex-col gap-1">
                            <x-forms.input-label
                                for="name"
                                :value="__('Nama Lengkap')"
                                class="font-semibold"
                            />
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
                            <x-input-error
                                class="mt-2"
                                :messages="$errors->get('profile.name')"
                            />
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="email"
                                    :value="__('Email')"
                                    class="font-semibold"
                                />

                                <x-forms.text-input
                                    wire:model="profile.email"
                                    id="email"
                                    name="email"
                                    type="email"
                                    class="mt-1 block w-full"
                                    required
                                    autocomplete="username"
                                />
                                <x-input-error
                                    class="mt-2"
                                    :messages="$errors->get('profile.email')"
                                />

                                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                                    <div>
                                        <p
                                            class="mt-2 text-sm text-gray-800 dark:text-gray-200"
                                        >
                                            {{ __('Your email address is unverified.') }}

                                            <button
                                                wire:click.prevent="sendVerification"
                                                class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:text-gray-400 dark:hover:text-gray-100 dark:focus:ring-offset-gray-800"
                                            >
                                                {{ __('Click here to re-send the verification email.') }}
                                            </button>
                                        </p>

                                        @if (session('status') === 'verification-link-sent')
                                            <p
                                                class="mt-2 text-sm font-medium text-green-600 dark:text-green-400"
                                            >
                                                {{ __('A new verification link has been sent to your email address.') }}
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="email"
                                    :value="__('Password')"
                                    class="font-semibold"
                                />

                                <div class="relative">
                                    <x-forms.text-input
                                        type="password"
                                        class="mt-1 block w-full"
                                        disabled
                                        placeholder="••••••••"
                                    />

                                    {{-- confirm password modal --}}
                                    <div wire:key="{{ rand() }}">
                                        <div
                                            x-data="{ modalOpen: $wire.entangle('showModal') }"
                                        >
                                            <x-primary-button
                                                type="button"
                                                wire:click="showPasswordModal"
                                                class="absolute right-2 top-[55%] h-8 w-[91px] -translate-y-1/2 text-[10px] text-white"
                                            >
                                                Ubah Password
                                            </x-primary-button>
                                            <x-forms.modal
                                                modalOpen="modalOpen"
                                            >
                                                <form
                                                    wire:submit="confirmCurrentPassword"
                                                >
                                                    <div
                                                        class="mt-4 flex flex-col gap-4"
                                                    >
                                                        <div
                                                            class="flex items-center justify-center"
                                                        >
                                                            <x-icon-pass-key />
                                                        </div>
                                                        <div
                                                            class="flex flex-col gap-2 text-center"
                                                        >
                                                            <span
                                                                class="text-2xl font-bold"
                                                            >
                                                                Ubah Password
                                                            </span>
                                                            <p
                                                                class="font-medium text-secondary-gray"
                                                            >
                                                                Masukan password
                                                                lama Anda
                                                                sebelum ubah
                                                                password
                                                            </p>
                                                        </div>

                                                        <x-forms.text-input-toggle-password
                                                            wire:model="current_password"
                                                            id="hs_toggle_password"
                                                            identifier="hs_toggle_password"
                                                            name="current_password"
                                                            type="password"
                                                            class="flex w-full flex-1"
                                                        />
                                                        <x-input-error
                                                            class="mt-2"
                                                            :messages="$errors->get('current_password')"
                                                        />
                                                        <div
                                                            class="flex items-center justify-center gap-4"
                                                        >
                                                            <x-secondary-button
                                                                type="submit"
                                                                class="h-[38px] text-sm font-semibold"
                                                            >
                                                                {{ __('Konfirmasi') }}
                                                            </x-secondary-button>
                                                            <x-primary-button
                                                                type="button"
                                                                class="h-[38px] w-[75px] text-white"
                                                                wire:click="cancelChangePassword"
                                                            >
                                                                {{ __('Cancel') }}
                                                            </x-primary-button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </x-forms.modal>
                                        </div>
                                    </div>

                                    {{-- create new password modal --}}
                                    <div wire:key="{{ rand() }}">
                                        <div
                                            x-data="{ modalOpen: $wire.entangle('showNewPasswordModal') }"
                                        >
                                            <x-forms.modal
                                                modalOpen="modalOpen"
                                            >
                                                <form
                                                    wire:submit="updatePassword"
                                                >
                                                    <div
                                                        class="mt-4 flex flex-col gap-4"
                                                    >
                                                        <div
                                                            class="flex items-center justify-center"
                                                        >
                                                            <x-icon-pass-key />
                                                        </div>

                                                        <div
                                                            class="flex flex-col gap-2 text-center"
                                                        >
                                                            <span
                                                                class="text-2xl font-bold"
                                                            >
                                                                Buat Password
                                                                Baru
                                                            </span>
                                                            <p
                                                                class="font-medium text-secondary-gray"
                                                            >
                                                                Masukan password
                                                                baru Anda dan
                                                                konfirmasi
                                                                password
                                                            </p>
                                                        </div>

                                                        <div
                                                            class="flex flex-col gap-2"
                                                        >
                                                            <x-forms.input-label
                                                                for="password"
                                                                :value="__('Password Baru')"
                                                                class="font-semibold"
                                                            />
                                                            <x-forms.text-input-toggle-password
                                                                wire:model="password"
                                                                id="hs_toggle_password"
                                                                identifier="hs_toggle_password"
                                                                name="password"
                                                                type="password"
                                                                class="flex w-full flex-1"
                                                            />
                                                            <x-input-error
                                                                class="mt-2"
                                                                :messages="$errors->get('password')"
                                                            />

                                                            <x-forms.input-label
                                                                for="password_confirmation"
                                                                :value="__('Konfirmasi Password')"
                                                                class="font-semibold"
                                                            />
                                                            <x-forms.text-input-toggle-password
                                                                wire:model="password_confirmation"
                                                                id="hs_toggle_password"
                                                                identifier="hs_toggle_password"
                                                                name="password_confirmation"
                                                                type="password"
                                                                class="flex w-full flex-1"
                                                            />
                                                            <x-input-error
                                                                class="mt-2"
                                                                :messages="$errors->get('password_confirmation')"
                                                            />
                                                        </div>

                                                        <div
                                                            class="flex items-center justify-center gap-4"
                                                        >
                                                            <x-secondary-button
                                                                type="submit"
                                                                class="h-[38px] text-sm font-semibold"
                                                            >
                                                                {{ __('Ubah Password') }}
                                                            </x-secondary-button>
                                                            <x-primary-button
                                                                type="button"
                                                                class="h-[38px] w-[75px] text-white"
                                                                wire:click="cancelChangePassword"
                                                            >
                                                                {{ __('Cancel') }}
                                                            </x-primary-button>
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
                        <h2
                            class="mb-1 text-lg font-medium text-gray-900 dark:text-gray-100"
                        >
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
                                />
                            </div>

                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label
                                    for="gender"
                                    :value="__('Jenis Kelamin')"
                                    class="font-semibold"
                                />
                                <x-forms.select-box
                                    wire:model.fill="profile.gender"
                                >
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
                                <x-forms.text-input
                                    wire:model="profile.birthdate"
                                    type="date"
                                    id="birthdate"
                                    name="birthdate"
                                    class="mt-1 block w-full"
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
                                    <template
                                        x-for="option in educationOptions"
                                    >
                                        <option x-text="option"></option>
                                    </template>
                                </x-forms.select-box>
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="major"
                                    :value="__('Jurusan')"
                                    class="font-semibold"
                                />
                                <x-forms.text-input
                                    x-bind:disabled="disabled"
                                    wire:model="profile.major"
                                    id="major"
                                    name="major"
                                    class="mt-1 block w-full"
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

                                <x-forms.text-area
                                    wire:model="profile.address"
                                    placeholder="Jl. Lingkar, Pondok Cina, Kecamatan Beji, Kota Depok, Jawa Barat 16424"
                                    class="h-[107px]"
                                />
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label
                                    for="province"
                                    :value="__('Provinsi')"
                                    class="font-semibold"
                                />

                                <x-forms.select-box
                                    wire:model="profile.province"
                                >
                                    <option value="jakarta">Jakarta</option>
                                    <option value="jabar">Jawa Barat</option>
                                    <option value="jatim">Jawa Timur</option>
                                </x-forms.select-box>
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="city"
                                    :value="__('Kota')"
                                    class="font-semibold"
                                />
                                <x-forms.select-box wire:model="profile.city">
                                    <option value="depok">Depok</option>
                                    <option value="jakarta">Jakarta</option>
                                </x-forms.select-box>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div>
                <x-primary-button class="px-4 py-[14px] text-sm text-white">
                    {{ __('Perbaharui Data') }}
                </x-primary-button>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Berhasil perbaharui data anda.') }}
                </x-action-message>
            </div>
        </form>
        <div class="float-right">
            <livewire:components.need-help-button />
        </div>

        <div wire:key="{{ rand() }}">
            <div x-data="{ toastOpen: false }">
                <x-toast toastOpen="toastOpen">
                    Berhasil perbaharui data anda.
                </x-toast>
            </div>
        </div>
    </div>
</div>
