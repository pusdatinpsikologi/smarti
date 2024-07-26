<?php

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component {
    public $name = '';
    public $industry = '';
    public $position = '';

    public function register()
    {
        session()->put(
            'account_company',
            $this->only([
                'name',
                'industry',
                'position',
            ]), 
        );

        User::factory()->create([
            'name' => session()->get('account_profile.name'),
            'email' => session()->get('account_profile.email'),
            'password' => session()->get('account_profile.password'),
        ]);

        dd(session());

        $this->redirect(route('register.company.verify.email'));
    }
}; ?>

<div class="grid h-full place-items-center">
    <div
        class="mx-auto my-28 flex h-full w-[400px] flex-col justify-start gap-12 pt-10"
    >
        <a
            href="{{ route('register.company.user.profile') }}"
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
                <p class="text-blue-ui">User</p>
                <x-icon-chevron-right class="h-3 w-3" />
                <p class="font-semibold text-black-ui">Perusahaan</p>
            </hgroup>
            <h1 class="mt-3 text-3xl font-bold">Perusahaan</h1>
        </div>

        <form wire:submit="register" class="flex flex-col gap-[30px]">
            <fieldset class="flex flex-col gap-y-[30px]">
                <div>
                    <x-forms.input-label
                        for="name"
                        :value="__('Nama Perusahaan')"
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
                    />
                    <x-input-error
                        :messages="$errors->get('form.name')"
                        class="mt-2"
                    />
                </div>

                <div>
                    <x-forms.input-label
                        for="industry"
                        :value="__('Jenis Industri')"
                        class="font-semibold"
                    />
                    <x-forms.text-input
                        wire:model="industry"
                        placeholder="Logistik"
                        id="industry"
                        class="mt-1 block w-full"
                        type="text"
                        name="industry"
                        required
                        autofocus
                    />
                    <x-input-error
                        :messages="$errors->get('form.industry')"
                        class="mt-2"
                    />
                </div>

                <div>
                    <x-forms.input-label
                        for="position"
                        :value="__('Jabatan Anda')"
                        class="font-semibold"
                    />

                    <x-forms.text-input
                        wire:model="position"
                        id="position"
                        class="mt-1 block w-full"
                        type="text"
                        placeholder="Staff"
                        name="position"
                        required
                    />

                    <x-input-error
                        :messages="$errors->get('form.industry')"
                        class="mt-2"
                    />
                </div>
            </fieldset>

            <div class="mt-10">
                <x-primary-button class="w-full text-white">
                    Daftar
                </x-primary-button>
            </div>
        </form>
    </div>
</div>
