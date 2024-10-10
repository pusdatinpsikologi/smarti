<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use App\DTO\Users\CreateUserRole;
use App\Services\UserPermissionsService;
use Illuminate\Support\Facades\Session;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;

    #[Locked]
    public string $company_id;

    public string $navigation = 'first-nav';

    public function boot(UserPermissionsService $userPermissionsService)
    {
        $this->userPermissionsService = $userPermissionsService;
    }

    public function mount($id)
    {
        $this->company_id = $id;

        if (Session::get('navigation')) {
            $this->navigation = Session::get('navigation');
        } else {
            Session::put('navigation', 'first-nav');
        }
    }

    public function addSingleStaff()
    {
        // TODO: ganti sesuai inputan user, jangan lupa validasi email (harus unique)
        // kontrak payload
        $payload = new CreateUserRole(
            'staff',
            'staff1@psycho.com',
            'Staff',
            'Admin',
            'wanita',
            new DateTime('1994-01-01'),
            'Jakarta',
        );

        $this->userPermissionsService->setRoleToSingleStaff($this->company_id, $payload);
    }

    public function addManyStaff()
    {
        // TODO: ganti sesuai inputan user, jangan lupa validasi email (harus unique)
        // kontrak payload
        $payload = [
            new CreateUserRole(
                'admin',
                'admin1@psycho.com',
                'CEO',
                'Admin',
                'pria',
                new DateTime('1990-01-01'),
                'Bandung',
            ),
            new CreateUserRole(
                'staff',
                'staff1@psycho.com',
                'Staff',
                'Admin',
                'wanita',
                new DateTime('1994-01-01'),
                'Jakarta',
            ),
        ];

        $this->userPermissionsService->setRoleToManyStaff($this->company_id, $payload);
    }

    public function changeNavigation(string $navigation)
    {
        $this->navigation = $navigation;
        Session::put('navigation', $this->navigation);
    }
}; ?>

<main class="flex h-screen flex-col items-center" x-data="{ navigation: @entangle('navigation') }">
    <hgroup class="relative flex w-full flex-col items-start px-12 py-8">
        <menu class="flex items-center gap-4 font-medium">
            <li class="group flex items-center">
                <x-icon-briefcase class="mr-2.5 hidden group-first:block" />
                <x-icon-chevron-right class="mr-4 block group-first:hidden" />
                <h3 class="text-gray-800">Akses</h3>
            </li>
            <li class="group flex items-center">
                <x-icon-briefcase class="mr-2.5 hidden group-first:block" />
                <x-icon-chevron-right class="mr-4 block group-first:hidden" />
                <h3 class="text-blue-ui">Psikologi UI</h3>
            </li>
        </menu>

        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">Tambah Staff</h2>

        <nav class="mx-auto mt-8">
            <ul class="flex items-center gap-2.5 border-b-2">
                <li
                    id="first-nav"
                    class="-mb-0.5 flex cursor-pointer select-none items-center gap-x-2 border-b-2 border-transparent px-3 py-2 text-sm font-medium text-gray-800"
                    x-on:click="navigation = 'first-nav'"
                    x-bind:class="{
                        'border-blue-ui text-blue-ui': navigation === 'first-nav',
                        'border-transparent text-gray-800': navigation !== 'first-nav',
                    }"
                    wire:click="changeNavigation('first-nav')"
                >
                    <x-icon-form-input stroke-width="1.5" class="w-4" />
                    Isi Data
                </li>
                <li
                    id="second-nav"
                    class="-mb-0.5 flex cursor-pointer select-none items-center gap-x-2 border-b-2 border-transparent px-3 py-2 text-sm font-medium text-gray-800"
                    x-on:click="navigation = 'second-nav'"
                    x-bind:class="{
                        'border-blue-ui text-blue-ui': navigation === 'second-nav',
                        'border-transparent text-gray-800': navigation !== 'second-nav',
                    }"
                    wire:click="changeNavigation('second-nav')"
                >
                    <x-icon-import stroke-width="1.5" class="w-4" />
                    Import Data
                </li>
            </ul>
        </nav>
    </hgroup>

    <article class="flex w-full flex-col px-12 py-8">
        <form action="" class="space-y-4">
            @if ($this->navigation === 'first-nav')
                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="name" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="name" :value="__('Nama')" />
                        <x-forms.text-input
                            placeholder="Masukan Nama Lengkap"
                            id="name"
                            class="mt-1 block w-full"
                            name="name"
                            required
                            autofocus
                            wire:model="form.name"
                        />
                    </label>

                    <label for="email" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="email" :value="__('Email')" />
                        <x-forms.text-input
                            placeholder="alamat@email.com"
                            id="email"
                            class="mt-1 block w-full"
                            name="email"
                            required
                            autofocus
                            wire:model="form.email"
                        />
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="position" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="position" :value="__('Jabatan')" />
                        <x-forms.text-input
                            placeholder="Pilih Jabatan"
                            id="position"
                            class="mt-1 block w-full"
                            name="position"
                            required
                            autofocus
                            wire:model="form.position"
                        />
                    </label>

                    <label for="role" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="role" :value="__('Peran')" />
                        <x-forms.text-input
                            placeholder="Pilih Peran"
                            id="role"
                            class="mt-1 block w-full"
                            name="role"
                            required
                            autofocus
                            wire:model="form.role"
                        />
                    </label>

                    <label for="access" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="access" :value="__('Akses')" />
                        <x-forms.text-input
                            placeholder="Pilih Akses"
                            id="access"
                            class="mt-1 block w-full"
                            name="access"
                            required
                            autofocus
                            wire:model="form.access"
                        />
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="position" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="position" :value="__('Jenis Kelamin')" />
                        <x-forms.text-input
                            placeholder="Pilih Jenis Kelamin"
                            id="position"
                            class="mt-1 block w-full"
                            name="position"
                            required
                            autofocus
                            wire:model="form.position"
                        />
                    </label>

                    <label for="role" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="role" :value="__('Tanggal Lahir')" />
                        <x-forms.text-input
                            placeholder="10/10/2024"
                            id="role"
                            class="mt-1 block w-full"
                            name="role"
                            required
                            autofocus
                            wire:model="form.role"
                        />
                    </label>

                    <label for="access" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="access" :value="__('Tempat Lahir')" />
                        <x-forms.text-input
                            placeholder="Masukan Tempat Lahir"
                            id="access"
                            class="mt-1 block w-full"
                            name="access"
                            required
                            autofocus
                            wire:model="form.access"
                        />
                    </label>
                </fieldset>
            @else
                <fieldset class="flex w-full flex-col justify-between gap-x-5">
                    <label for="logo" class="flex flex-1 flex-col gap-1">
                        <input id="logo" type="file" hidden class="hidden" />
                        <div
                            class="mt-1 flex w-full flex-1 flex-col gap-1 rounded-xl border bg-slate-50 p-5 hover:cursor-pointer"
                        >
                            <div
                                class="grid h-60 place-items-center rounded-lg border border-dashed border-gray-200 bg-white"
                            >
                                <div class="flex flex-col items-center">
                                    <figure class="w-[70px]">
                                        <img src="/images/image_group.jpg" alt="" />
                                    </figure>
                                    <p class="mt-5 font-medium text-gray-800">
                                        Drop your files here or
                                        <span class="font-semibold text-blue-600">Browse</span>
                                    </p>
                                    <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </fieldset>
            @endif

            <fieldset class="!mt-8">
                <button
                    type="submit"
                    class="rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white disabled:bg-gray-100 disabled:text-gray-300"
                    disabled
                >
                    Simpan Staff Baru
                </button>
                <button type="reset" class="px-4 py-3.5 font-semibold text-gray-500">Batal</button>
            </fieldset>
        </form>
    </article>
</main>
