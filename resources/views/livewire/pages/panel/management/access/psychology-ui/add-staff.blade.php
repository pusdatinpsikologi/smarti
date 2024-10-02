<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\DTO\Users\CreateUserRole;
use App\Services\UserPermissionsService;

new #[Layout('layouts.app')] class extends Component {
    public function boot(UserPermissionsService $userPermissionsService)
    {
        $this->userPermissionsService = $userPermissionsService;
    }

    public function mount()
    {
    }

    public function addSingleStaff()
    {
        // TODO: ganti sesuai inputan user
        // kontrak payload
        $payload = new CreateUserRole(
            'staff',
            'staff1@psycho.com',
            'Staff',
            'admin',
            'wanita',
            new DateTime('1994-01-01'),
            'Jakarta',
        );

        $this->userPermissionsService->setRoleToSingleStaff($payload);
    }

    public function addManyStaff()
    {
        // TODO: ganti sesuai inputan user
        // kontrak payload
        $payload = [
            new CreateUserRole(
                'admin',
                'admin1@psycho.com',
                'CEO',
                'admin',
                'pria',
                new DateTime('1990-01-01'),
                'Bandung',
            ),
            new CreateUserRole(
                'staff',
                'staff1@psycho.com',
                'Staff',
                'admin',
                'wanita',
                new DateTime('1994-01-01'),
                'Jakarta',
            ),
        ];

        $this->userPermissionsService->setRoleToManyStaff($payload);
    }
}; ?>

<div>//</div>
