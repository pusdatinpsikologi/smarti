<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\UserService;

new #[Layout('layouts.app')] class extends Component {
    private $userService;

    public $username;
    public $rolename;

    public $psychologyRoles;
    public $B2BRoles;

    public function boot()
    {
        $this->userService = new UserService();
    }

    public function mount()
    {
        $this->username = $this->userService->getUsername();

        $this->psychologyRoles = array_intersect($this->userService->getRoleName(), ['Super Admin', 'Admin ']);

        $this->B2BRoles = array_intersect($this->userService->getRoleName(), ['B2B Admin', 'B2B User']);
    }
}; ?>

<div class="ml-[30px] mt-5" x-data="{ transactionsDetailModal: false }">
    <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
        <x-icon-clipboard />
        <span class="cursor-pointer text-sm font-medium">Beranda</span>
    </div>

    <h1 class="font-quicksand text-[30px] font-[600] text-[#1F2937]">Hi {{ $username }},</h1>
    <p class="text-sm text-[#6B7280]">Ini adalah aktifitas terakhir akun Anda.</p>

    @if ($psychologyRoles)
        <livewire:components.psychology-u-i-dashboard />
    @endif

    @if ($B2BRoles)
        <livewire:components.b2-b-admin-dashboard />
    @endif
</div>
