<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;
use App\Services\CompanyService;
use App\DTO\Users\UpdateUserRole;
use Illuminate\Support\Facades\Session;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;
    public $list_of_user_roles;
    public $list_of_companies;

    public string $navigation = 'first-nav';

    public function boot(UserPermissionsService $userPermissionsService, CompanyService $companyService)
    {
        $this->userPermissionsService = $userPermissionsService;
        $this->companyService = $companyService;
    }

    public function mount()
    {
        // perusahaan: Psikologi UI
        $this->list_of_user_roles = $this->userPermissionsService->getListOfStaffInCompany(
            'zgbckyfrrcl58n9', // fixed ID
        );

        // daftar perusahaan(B2B) yang terdaftar di SMARTI
        $this->list_of_companies = $this->companyService->getAllRegisteredCompanies();

        if (Session::get('navigation')) {
            $this->navigation = Session::get('navigation');
        } else {
            Session::put('navigation', 'first-nav');
        }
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

        $this->userPermissionsService->updateSingleStaff($appId, $updated_staff);
    }

    public function deleteSingleStaff(string $appId)
    {
        $this->userPermissionsService->deleteSingleStaff($appId);
    }

    public function deleteManyStaff(array $appId)
    {
        $this->userPermissionsService->deleteManyStaff($appId);
    }

    public function redirectToAddPage()
    {
        $id = $this->navigation === 'first-nav' && 1;
        $navigation = $this->navigation === 'first-nav' ? 'psychology-ui/{id}/add-staff' : 'company/add';
        return $this->redirectRoute("access/{$navigation}", $id);
    }

    public function changeNavigation(string $navigation)
    {
        $this->navigation = $navigation;
        Session::put('navigation', $this->navigation);
    }
}; ?>

<main class="flex h-screen flex-col items-center" x-data="{ navigation: @entangle('navigation') }">
    <hgroup class="relative w-full">
        <h2 class="p-8 font-quicksand text-3xl font-bold">Akses</h2>
        <nav class="absolute right-1/2 top-1/2 -translate-y-1/2 translate-x-1/2">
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
                    <x-icon-building stroke-width="1.5" class="w-4" />
                    Psikologi UI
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
                    <x-icon-building-2 stroke-width="1.5" class="w-4" />
                    Perusahaan
                    <p class="rounded-full bg-[#DBEAFE] px-1.5 text-[10px] font-medium text-blue-ui">10</p>
                </li>
            </ul>
        </nav>
    </hgroup>

    <div class="grid w-full flex-1 place-items-center">
        <div class="flex flex-col items-center gap-12">
            <figure class="aspect-square w-[354px]">
                @if ($this->navigation === 'first-nav')
                    <img
                        src="/images/illustration/social-person.png"
                        alt="social-illustration"
                        class="aspect-square h-full w-full object-cover object-center"
                    />
                @else
                    <img
                        src="/images/illustration/social-hand.png"
                        alt="social-illustration"
                        class="aspect-square h-full w-full object-cover object-center"
                    />
                @endif
            </figure>
            <button
                wire:click="redirectToAddPage"
                class="rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white hover:brightness-110"
            >
                Tambah {{ $this->navigation === 'first-nav' ? 'Staff' : 'Perusahaan' }}
            </button>
        </div>
    </div>
</main>
