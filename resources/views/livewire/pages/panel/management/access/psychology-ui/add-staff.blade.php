<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use App\DTO\Users\CreateUserRole;
use App\Services\UserPermissionsService;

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
                >
                    <x-icon-import stroke-width="1.5" class="w-4" />
                    Import Data
                </li>
            </ul>
        </nav>
    </hgroup>
</main>
