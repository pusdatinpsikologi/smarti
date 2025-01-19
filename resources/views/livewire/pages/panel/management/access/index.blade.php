<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;
use App\Services\CompanyService;
use App\DTO\Users\UpdateUserRole;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;
    public $list_of_psychology_ui;
    public $list_of_companies;

    public $tab;
    public $tabSelected;

    public $itemsPerPage = 5;
    public $companyItemsPerPage = 5;

    #[Url(as: 'page')]
    public $currentPage = 1;

    public $filter_number = [5, 10, 15, 20, 30, 50];
    public $selected_filter_number;

    public $company_filter_number = [5, 10, 15, 20, 30, 50];
    public $company_selected_filter_number;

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
        $this->list_of_psychology_ui = $this->userPermissionsService->getListOfStaffInCompany(
            $this->psychology_ui_id,
            $this->currentPage,
            $this->itemsPerPage,
        );

        // daftar perusahaan(B2B) yang terdaftar di SMARTI
        $this->list_of_companies = $this->companyService->getAllRegisteredCompanies(null, $this->companyItemsPerPage);

        $this->setTabData();

        $this->filter_number = [
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 10,
                'name' => '10',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 15,
                'name' => '15',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 20,
                'name' => '20',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 30,
                'name' => '30',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 50,
                'name' => '50',
                'type' => 'filter-number',
            ],
        ];

        $this->selected_filter_number = (object) [
            'id' => 5,
            'name' => '5',
            'type' => 'filter-number',
        ];

        $this->company_filter_number = [
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 10,
                'name' => '10',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 15,
                'name' => '15',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 20,
                'name' => '20',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 30,
                'name' => '30',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 50,
                'name' => '50',
                'type' => 'filter-number',
            ],
        ];

        $this->company_selected_filter_number = (object) [
            'id' => 5,
            'name' => '5',
            'type' => 'filter-number',
        ];
    }

    private function setTabData()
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
                'total_data' => $this->list_of_companies->total_company,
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
        if ($this->tabSelected === 'psikologi-ui') {
            return $this->redirectRoute('access/psychology-ui/{id}/add-staff', $this->psychology_ui_id, navigate: true);
        }

        return $this->redirectRoute('access/company/add', navigate: true);
    }

    #[On('move to detail company page')]
    public function redirectToDetailCompanyPage(string $id)
    {
        return $this->redirectRoute('access/company/{id}/staff-list', $id, navigate: true);
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
        Session::put('access-page-tab-selected', $tab);
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($this->tabSelected === 'psikologi-ui') {
            $this->selected_filter_number = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->itemsPerPage = (int) $option_id;

            $this->list_of_psychology_ui = $this->userPermissionsService->getListOfStaffInCompany(
                $this->psychology_ui_id,
                $this->currentPage,
                $this->itemsPerPage,
            );
        }

        if ($this->tabSelected === 'perusahaan') {
            $this->company_selected_filter_number = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->companyItemsPerPage = (int) $option_id;

            $this->list_of_companies = $this->companyService->getAllRegisteredCompanies(
                null,
                $this->companyItemsPerPage,
            );
            $this->tab[1]->total_data = $this->list_of_companies->total_company;
        }
    }

    #[On('search something')]
    public function searchCompany(string $query)
    {
        if ($this->tabSelected === 'psikologi-ui') {
            $this->list_of_psychology_ui = $this->userPermissionsService->getListOfStaffInCompany(
                $this->psychology_ui_id,
                $this->currentPage,
                $this->itemsPerPage,
                $query,
            );
        }

        if ($this->tabSelected === 'perusahaan') {
            $this->list_of_companies = $this->companyService->getAllRegisteredCompanies(
                $query,
                $this->companyItemsPerPage,
            );
            $this->tab[1]->total_data = $this->list_of_companies->total_company;
        }
    }

    #[On('paginate item')]
    public function setPage($page)
    {
        $this->currentPage = $page;
        $this->list_of_psychology_ui = $this->userPermissionsService->getListOfStaffInCompany(
            $this->psychology_ui_id,
            $this->currentPage,
            $this->itemsPerPage,
        );
    }
}; ?>

<div class="flex w-full flex-col gap-y-10 overflow-y-auto pl-8 pr-8">
    <hgroup>
        <h2 class="py-8 font-quicksand text-3xl font-bold">Akses</h2>
        <div class="flex items-center justify-center">
            <livewire:components.tab
                :tab="$tab"
                :tabSelected="$tabSelected"
                :totalData="$list_of_companies->total_company"
            />
        </div>
    </hgroup>

    <main>
        @if ($this->tabSelected === 'psikologi-ui')
            <div class="flex flex-col gap-7">
                <div class="flex justify-between">
                    <div x-data="{ isDropdownOpen: false }" class="flex gap-2">
                        <livewire:components.search placeholder="{{ __('Cari Nama Staff') }}" />
                        <livewire:components.selectbox
                            :data_source="$filter_number"
                            :selected_option="$selected_filter_number->name"
                        />
                    </div>
                    <x-buttons.primary-button
                        type="button"
                        wire:click="redirectToAddPage"
                        class="transition-300 rounded-lg bg-blue-ui px-3 py-[10px] text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    >
                        {{ __('Tambah Staff') }}
                    </x-buttons.primary-button>
                </div>

                <table class="min-w-full text-[15px]">
                    <x-tables.table-header>
                        <th class="min-w-[110px] py-4 pl-5 text-start text-sm font-medium">Nama</th>
                        <th class="min-w-[283px] max-w-fit pl-4 text-start text-sm font-medium">Email</th>
                        <th class="min-w-[250px] pl-4 text-start text-sm font-medium">Jabatan</th>
                        <th class="min-w-[100px] pl-4 text-start text-sm font-medium">Peran</th>
                    </x-tables.table-header>

                    <x-tables.table-body>
                        @foreach ($this->list_of_psychology_ui->users as $staff)
                            <tr class="border-b bg-[#F7FBFF] text-sm text-[#1F2937] even:bg-white">
                                <td class="px-4 py-4">{{ $staff->name }}</td>
                                <td class="px-4 py-2">{{ $staff->email }}</td>
                                <td class="px-4 py-2">{{ $staff->occupation }}</td>
                                <td class="px-4 py-2">
                                    <x-badge
                                        name="{{$staff->role ?? 'N/A'}}"
                                        @class([
                                            'm-auto text-sm py-1 px-3.5',
                                            'border-[#42494F] bg-[#4C4C4B] text-white' => $staff->role === 'Super Admin',
                                            'border-[#E0A2C4] bg-[#ECC2CA] text-[#66333F]' => $staff->role === 'Admin',
                                            'border-[#88CEC6] bg-[#C2ECE7] text-[#336660]' => $staff->role === 'Staff',
                                        ])
                                        isUseIcon
                                        iconPosition="right"
                                    >
                                        <x-icon-chevron-right class="m-auto h-4 w-4" />
                                    </x-badge>
                                </td>
                            </tr>
                        @endforeach
                    </x-tables.table-body>
                </table>

                <livewire:components.pagination
                    :total-page="$this->list_of_psychology_ui->total_user"
                    :current-page="$this->currentPage"
                    :items-per-page="$this->itemsPerPage"
                />
            </div>
        @elseif ($this->tabSelected === 'perusahaan')
            <div class="mb-5 flex flex-col gap-7">
                <div class="flex justify-between">
                    <div x-data="{ isDropdownOpen: false }" class="flex gap-2">
                        <livewire:components.search placeholder="{{ __('Cari Nama Perusahaan') }}" />
                        <livewire:components.selectbox
                            :data_source="$company_filter_number"
                            :selected_option="$company_selected_filter_number->name"
                        />
                    </div>
                    <x-buttons.primary-button
                        type="button"
                        wire:click="redirectToAddPage"
                        class="transition-300 rounded-lg bg-blue-ui px-3 py-[10px] text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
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
                            src="/private/empty-illustration/social-person.png"
                            alt="social-illustration"
                            class="aspect-square h-full w-full object-cover object-center"
                        />
                    @else
                        <img
                            src="/private/empty-illustration/social-hand.png"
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
