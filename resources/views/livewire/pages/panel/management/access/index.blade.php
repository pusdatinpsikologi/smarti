<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;
    public $list_of_user_roles;

    public function boot(UserPermissionsService $userPermissionsService)
    {
        $this->userPermissionsService = $userPermissionsService;
    }

    public function mount()
    {
        $this->list_of_user_roles = $this->userPermissionsService->getListOfUserRoles();
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Akses</h2>
</div>
