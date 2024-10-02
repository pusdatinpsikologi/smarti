<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;

    #[Locked]
    public string $company_id;

    public function boot()
    {
        $this->userPermissionsService = new UserPermissionsService();
    }

    public function mount($id)
    {
        $this->company_id = $id;
        $this->list_of_staff = $this->userPermissionsService->getListOfStaffInCompany(
            $this->company_id,
        );
    }
}; ?>

<div>//</div>
