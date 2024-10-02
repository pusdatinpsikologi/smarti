<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;
use App\DTO\Users\UpdateUserRole;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;
    public $list_of_user_roles;
    public $list_of_companies;

    public function boot(UserPermissionsService $userPermissionsService)
    {
        $this->userPermissionsService = $userPermissionsService;
    }

    public function mount()
    {
        // perusahaan: Psikologi UI
        $this->list_of_user_roles = $this->userPermissionsService->getListOfStaffInCompany(
            'zgbckyfrrcl58n9', // fixed ID
        );

        // daftar perusahaan(B2B) yang terdaftar di SMARTI
        $this->list_of_companies = $this->userPermissionsService->getAllRegisteredCompanies();
    }

    public function updateSingleStaff(string $appId)
    {
        // TODO: ganti sesuai inputan user
        // kontrak payload
        $updated_staff = new UpdateUserRole(
            'staff baru',
            'staff1@psycho.com',
            'Staff',
            'mimin',
            'pria',
            new DateTime('1995-01-01'),
            'Banjarnegara',
        );

        $this->userPermissionsService->updateSingleStaff(
            $appId,
            $updated_staff,
        );
    }

    public function deleteSingleStaff(string $appId)
    {
        $this->userPermissionsService->deleteSingleStaff($appId);
    }

    public function deleteManyStaff(array $appId)
    {
        $this->userPermissionsService->deleteManyStaff($appId);
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Akses</h2>
</div>
