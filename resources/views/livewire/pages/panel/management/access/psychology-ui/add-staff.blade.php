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

<main class="flex h-screen flex-col items-center">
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
    </hgroup>
</main>
