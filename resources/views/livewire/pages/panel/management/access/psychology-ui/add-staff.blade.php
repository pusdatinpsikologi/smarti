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

        $this->userPermissionsService->setRoleToSingleStaff(
            $this->company_id,
            $payload,
        );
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

        $this->userPermissionsService->setRoleToManyStaff(
            $this->company_id,
            $payload,
        );
    }
}; ?>

<div>//</div>
