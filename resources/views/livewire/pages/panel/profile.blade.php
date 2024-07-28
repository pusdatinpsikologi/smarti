<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

use function Livewire\Volt\{layout, state, rules, mount};

layout('layouts.app');

state([
    'name' => '',
    'email' => '',
    'current_password' => '',
    'phone_number' => '',
    'gender' => 'pria',
    'birthplace' => '',
    'birthdate' => '',
    'education' => '',
    'major' => '',
    'address' => '',
    'province' => '',
    'city' => '',
    'id_card_photo' => '',
    'nik' => '',
]);

rules([
    'name' => ['required', 'string', 'max:255'],
    'email' => [
        'required',
        'string',
        'lowercase',
        'email',
        'max:255',
        Rule::unique(User::class)->ignore(auth()->user()->id),
    ],
    'phone_number' => ['required', 'string', 'max:255'],
    'gender' => ['required', 'string', 'in:pria,wanita'],
    'birthplace' => ['required', 'string', 'max:255'],
    'birthdate' => ['required'],
    'education' => ['nullable'],
    'major' => ['nullable'],
    'address' => ['nullable'],
    'province' => ['nullable', 'string'],
    'city' => ['nullable'],
    'id_card_photo' => ['nullable'],
    'nik' => ['nullable'],
]);

mount(function () {
    $this->name = auth()->user()->name;
    $this->email = auth()->user()->email;
    $this->phone_number = auth()->user()->phone_number;
    $this->gender = auth()->user()->gender;
    $this->birthplace = auth()->user()->birthplace;
    $this->birthdate = auth()
        ->user()
        ->birthdate->format('Y-m-d');
    $this->education = auth()->user()->education;
    $this->major = auth()->user()->major;
    $this->address = auth()->user()->address;
    $this->province = auth()->user()->province;
    $this->city = auth()->user()->city;
    $this->id_card_photo = auth()->user()->id_card_photo;
    $this->nik = auth()->user()->nik;
});

$updateProfileInformation = function () {
    $user = auth()->user();

    $validated = $this->validate();

    $user->fill($validated);

    if ($user->isDirty('email')) {
        $user->email_verified_at = null;
    }

    $user->save();

    $this->dispatch('profile-updated', name: $user->name);
};

$sendVerification = function () {
    $user = auth()->user();

    if ($user->hasVerifiedEmail()) {
        $this->redirectIntended(default: route('dashboard', absolute: false));

        return;
    }

    $user->sendEmailVerificationNotification();

    Session::flash('status', 'verification-link-sent');
};

?>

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
                                wire:model="name"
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
                                :messages="$errors->get('name')"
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
                                    wire:model="email"
                                    id="email"
                                    name="email"
                                    type="email"
                                    class="mt-1 block w-full"
                                    required
                                    autocomplete="username"
                                />
                                <x-input-error
                                    class="mt-2"
                                    :messages="$errors->get('email')"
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
                                <x-forms.text-input
                                    wire:model="current_password"
                                    id="update_password_current_password"
                                    name="current_password"
                                    type="password"
                                    class="mt-1 block w-full"
                                    autocomplete="current-password"
                                />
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
                                    wire:model="phone_number"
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
                                <x-forms.select-box wire:model="gender">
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
                                    wire:model="birthplace"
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
                                    wire:model="birthdate"
                                    type="date"
                                    id="birthdate"
                                    name="birthdate"
                                    class="mt-1 block w-full"
                                />
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-2">
                                <x-forms.input-label
                                    for="education"
                                    :value="__('Pendidikan Terakhir')"
                                    class="font-semibold"
                                />

                                <x-forms.select-box wire:model="education">
                                    <option value="sarjana">Sarjana</option>
                                    <option value="d3">D3</option>
                                    <option value="sma">SMA</option>
                                </x-forms.select-box>
                            </div>

                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="major"
                                    :value="__('Jurusan')"
                                    class="font-semibold"
                                />
                                <x-forms.text-input
                                    wire:model="major"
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
                                    wire:model="address"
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

                                <x-forms.select-box wire:model="province">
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
                                <x-forms.select-box wire:model="city">
                                    <option value="depok">Depok</option>
                                    <option value="jakarta">Jakarta</option>
                                </x-forms.select-box>
                            </div>
                        </div>
                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-1">
                                <x-forms.input-label
                                    for="nik"
                                    :value="__('NIK')"
                                    class="font-semibold"
                                />

                                <x-forms.text-input
                                    wire:model="nik"
                                    id="nik"
                                    name="nik"
                                    class="mt-1 block w-full"
                                    required
                                />
                            </div>
                        </div>

                        <div class="flex gap-5">
                            <div class="flex flex-1 flex-col gap-2">
                                <div class="flex justify-between">
                                    <x-forms.input-label
                                        for="id_card_photo"
                                        :value="__('Upload KTP')"
                                        class="font-semibold"
                                    />
                                    <label
                                        for="id_card_photo"
                                        class="text-xs font-semibold text-blue-ui"
                                    >
                                        Lihat KTP
                                    </label>
                                </div>

                                <div
                                    class="rounded-md border border-[##E2E8F0] bg-[#F8FAFC] p-6"
                                >
                                    <x-forms.file-upload></x-forms.file-upload>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div>
                <x-primary-button class="text-white" typ="submit">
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
    </div>
</div>
