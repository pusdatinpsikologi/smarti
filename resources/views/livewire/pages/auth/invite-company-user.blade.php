<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component {
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
}; ?>

<div class="flex h-full flex-col place-items-center justify-center">
    <div class="mx-auto w-[400px]">
        <x-breadcrumbs-container>
            <svg
                width="18"
                height="18"
                viewBox="0 0 24 24"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M12 13C14.7614 13 17 10.7614 17 8C17 5.23858 14.7614 3 12 3C9.23858 3 7 5.23858 7 8C7 10.7614 9.23858 13 12 13Z"
                    stroke="#1982D2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
                <path
                    d="M20 21C20 18.8783 19.1571 16.8434 17.6569 15.3431C16.1566 13.8429 14.1217 13 12 13C9.87827 13 7.84344 13.8429 6.34315 15.3431C4.84285 16.8434 4 18.8783 4 21"
                    stroke="#1982D2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
            </svg>

            <x-breadcrumbs-link
                link="/invite-user"
                text="Akun Perusahaan"
                :isSelected='true'
            />
            <x-breadcrumbs-link
                text="User"
                :isSelected='false'
                :last='true'
            />
        </x-breadcrumbs-container>
    </div>
    <div class="mx-auto flex w-[400px] flex-col gap-7">
        <h1 class="text-3xl font-bold">Profil Anda</h1>

        <form>
            <div>
                <x-forms.input-label for="name" :value="__('Nama Lengkap')" />
                <x-text-input
                    wire:model="name"
                    id="name"
                    class="mt-1 block w-full"
                    type="name"
                    name="name"
                    required
                    autofocus
                    placeholder="Nama Anda"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <x-forms.input-label
                    for="email"
                    :value="__('Email')"
                    class="mt-[30px]"
                />
                <x-text-input
                    wire:model="email"
                    id="email"
                    class="mt-1 block w-full"
                    type="email"
                    name="email"
                    required
                    autofocus
                    placeholder="example@gmail.com"
                />
                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2"
                />
            </div>
            <div>
                <x-forms.input-label
                    for="password"
                    :value="__('Password')"
                    class="mt-[30px]"
                />

                <x-text-input-toggle-password
                    wire:model="form.password"
                    id="hs-toggle-password"
                    class="mt-1 block w-full"
                    type="password"
                    placeholder="Password"
                    name="password"
                    required
                    autocomplete="current-password"
                />
                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2"
                />

                <x-text-input-toggle-password
                    wire:model="form.password"
                    id="hs-toggle-password"
                    class="mt-1 block w-full"
                    type="password"
                    placeholder="Konfirmasi Password"
                    name="password"
                    required
                    autocomplete="current-password"
                />
                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2"
                />
            </div>

            <div class="mt-10 flex items-center justify-end">
                <livewire:components.preline-button
                    name="Lanjut"
                    type="button"
                />
            </div>
        </form>
    </div>
</div>
