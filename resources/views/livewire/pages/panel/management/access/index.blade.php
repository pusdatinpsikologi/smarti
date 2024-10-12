<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;
use App\Services\CompanyService;
use App\DTO\Users\UpdateUserRole;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;
    public $list_of_user_roles;
    public $list_of_companies;

    public $tab;
    public $tabSelected;

    public $itemsPerPage = 5; // Jumlah item per halaman
    public $currentPage = 1; // Halaman yang sedang aktif
    public $allItems = []; // Semua data (dummy)
    public $filter_number = [5, 10, 15, 20, 30, 50];

    #[Locked]
    public $psychology_ui_id = 'zgbckyfrrcl58n9';

    public function boot(UserPermissionsService $userPermissionsService, CompanyService $companyService)
    {
        $this->userPermissionsService = $userPermissionsService;
        $this->companyService = $companyService;
    }

    public function mount()
    {
        // perusahaan: Psikologi UI
        $this->list_of_user_roles = $this->userPermissionsService->getListOfStaffInCompany($this->psychology_ui_id);

        // daftar perusahaan(B2B) yang terdaftar di SMARTI
        $this->list_of_companies = $this->companyService->getAllRegisteredCompanies();

        $this->initListOfCompanies();
        $this->initTab();
    }

    private function initListOfCompanies()
    {
        if (Session::get('perusahaan-companies')) {
            $this->list_of_companies = Session::get('perusahaan-companies');
        } else {
            Session::put('perusahaan-companies', $this->list_of_companies);
        }
    }

    private function initTab()
    {
        $this->tab = [
            (object) [
                'key' => 'psikologi-ui',
                'label' => 'Psikologi UI',
                'icon' => 'building',
                'counter' => false,
            ],
            (object) [
                'key' => 'perusahaan',
                'label' => 'Perusahaan',
                'icon' => 'building-2',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1982D2',
            ],
        ];

        if (Session::get('access-page-tab-selected')) {
            $this->tabSelected = Session::get('access-page-tab-selected');
        } else {
            Session::put('access-page-tab-selected');
            $this->tabSelected = $this->tab[0]->key;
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
        $path_to_redirect = $this->tabSelected === 'psikologi-ui' ? 'psychology-ui/{id}/add-staff' : 'company/add';
        return $this->redirectRoute("access/{$path_to_redirect}", $this->psychology_ui_id, navigate: true);
    }

    #[On('move to detail company page')]
    public function redirectToDetailCompanyPage(string $id)
    {
        return $this->redirectRoute('access/company/{id}/staff-list', $id);
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
        Session::put('access-page-tab-selected', $tab);
    }

    #[On('search something')]
    public function searchCompany(string $query)
    {
        $this->list_of_companies = $this->companyService->searchCompany($query);
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-8 pr-8">
    <hroup>
        <h2 class="py-8 font-quicksand text-3xl font-bold">Akses</h2>
        <div class="flex items-center justify-center">
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" :arrayTabToCount="$list_of_companies" />
        </div>
    </hroup>

    <main>
        @if ($this->tabSelected === 'psikologi-ui')
            <div class="flex flex-col gap-10">
                <div class="flex justify-between">
                    <div x-data="{ isDropdownOpen: false }" class="flex gap-2">
                        <livewire:components.search placeholder="{{ __('Cari') }}" />
                        <livewire:components.custom-selectbox
                            :selectedOption="$this->itemsPerPage"
                            :options="$this->filter_number"
                        />
                    </div>
                    <x-buttons.primary-button
                        type="button"
                        wire:click="redirectToAddPage"
                        class="rounded-lg px-3 py-[10px] text-[15px] font-semibold text-white"
                    >
                        {{ __('Tambah Staff') }}
                    </x-buttons.primary-button>
                </div>

                <div>{{ json_encode($list_of_user_roles) }}</div>
            </div>
        @elseif ($this->tabSelected === 'perusahaan')
            <div class="flex flex-col gap-10">
                <div class="flex justify-between">
                    <div x-data="{ isDropdownOpen: false }" class="flex gap-2">
                        <livewire:components.search placeholder="{{ __('Cari') }}" />
                        <livewire:components.custom-selectbox
                            :selectedOption="$this->itemsPerPage"
                            :options="$this->filter_number"
                        />
                    </div>
                    <x-buttons.primary-button
                        type="button"
                        wire:click="redirectToAddPage"
                        class="rounded-lg px-3 py-[10px] text-[15px] font-semibold text-white"
                    >
                        {{ __('Tambah Perusahaan') }}
                    </x-buttons.primary-button>
                </div>

                <livewire:components.company-card :list_of_companies="$this->list_of_companies" />
            </div>
        @else
            <article class="grid h-full w-full place-items-center">
                <figure class="aspect-square w-[354px]">
                    @if ($this->tabSelected === 'psikologi-ui')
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
                    class="mt-12 rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white hover:brightness-110"
                >
                    Tambah {{ $this->tabSelected === 'psikologi-ui' ? 'Staff' : 'Perusahaan' }}
                </button>
            </article>
        @endif
    </main>
</div>
