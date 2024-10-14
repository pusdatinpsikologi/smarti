<?php

use App\Services\CompanyService;
use Livewire\Volt\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;
use Illuminate\Support\Facades\Session;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;
    private $companyService;

    public $list_of_staff;
    public $staffs;

    #[Locked]
    public string $company_id;
    public $company;

    public function boot()
    {
        $this->userPermissionsService = new UserPermissionsService();
        $this->companyService = new CompanyService();
    }

    public function mount($id)
    {
        $this->company_id = $id;
        $this->list_of_staff = $this->userPermissionsService->getListOfStaffInCompany($this->company_id);
        $this->company = $this->companyService->getRegisteredCompanyById($this->company_id);

        $this->initStaff();
    }

    private function initStaff()
    {
        if (Session::get("staff_{$this->company_id}_list")) {
            $this->list_of_staff = Session::get("staff_{$this->company_id}_list");
        } else {
            Session::put("staff_{$this->company_id}_list", $this->list_of_staff);
        }

        $this->staffs = $this->list_of_staff->users;
    }

    public function redirectToAddStaffPage(string $id)
    {
        return $this->redirectRoute('access/company/{id}/add-staff', $id);
    }
}; ?>

<main class="flex h-full max-h-screen flex-col items-center">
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
                <h3 class="text-blue-ui">Perusahaan</h3>
            </li>
        </menu>
        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">{{ $company->name }}</h2>
    </hgroup>

    <section class="grid h-full w-full place-items-center" x-ref="section_main">
        <article :style="`max-height: ${$refs.section_main.offsetHeight}px;`" class="h-full w-full translate-x-0 p-8">
            <article class="flex h-full w-full flex-col items-center justify-center">
                <figure class="aspect-square w-[354px]">
                    <img
                        src="/images/illustration/social-staff.png"
                        alt="social-illustration"
                        class="aspect-square h-full w-full object-cover object-center"
                    />
                </figure>
                <button
                    wire:click="redirectToAddStaffPage('{{ $this->company_id }}')"
                    class="mt-12 rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white hover:brightness-110"
                >
                    Tambah Staff
                </button>
            </article>
        </article>
    </section>
</main>
