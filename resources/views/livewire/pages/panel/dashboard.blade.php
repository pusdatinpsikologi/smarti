<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\UserService;
use App\Services\UserPermissionsService;

new #[Layout('layouts.app')] class extends Component {
    private $userService;
    private $userPermissionService;

    public $username;
    public $rolename;

    public $psychologyRoles;
    public $B2BRoles;
    public $B2BUserRoles;
    public $B2CRoles;
    public $practitionerRole;

    public function boot()
    {
        $this->userService = new UserService();
        $this->userPermissionService = new UserPermissionsService();
    }

    public function mount()
    {
        $this->username = $this->userService->getUsername();

        $this->psychologyRoles = $this->userPermissionService->checkUserRole(['Super Admin', 'Admin', 'Staff']);

        $this->B2BRoles = $this->userPermissionService->checkUserRole('B2B Admin');
        $this->B2BUserRoles = $this->userPermissionService->checkUserRole('B2B User');

        $this->B2CRoles = $this->userPermissionService->checkUserRole('B2C');

        $this->practitionerRole = $this->userPermissionService->checkUserRole('Practitioner');
    }
}; ?>

<div class="p-8" x-data="{ transactionsDetailModal: false }">
    <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
        <x-icon-clipboard />
        <span class="cursor-pointer text-sm font-medium">{{ __('Beranda') }}</span>
    </div>

    <h1 class="font-quicksand text-[30px] font-[600] text-[#1F2937]">Hi {{ $username }},</h1>
    <p class="text-sm text-secondary-gray">{{ __('Ini adalah aktivitas terakhir akun anda.') }}.</p>

    @if ($psychologyRoles)
        <livewire:components.psychology-u-i-dashboard />
    @endif

    @if ($B2BRoles || $B2BUserRoles || $B2CRoles || $practitionerRole)
        <livewire:components.b2-b-admin-dashboard
            :isB2C="$B2CRoles"
            :isB2B="$B2BRoles"
            :isB2BUser="$B2BUserRoles"
            :isPractitioner="$practitionerRole"
        />

        <livewire:components.chat-drawer />
    @endif
</div>
