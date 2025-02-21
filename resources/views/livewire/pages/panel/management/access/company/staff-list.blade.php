<?php

use App\Services\CompanyService;
use Livewire\Volt\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;
    private $companyService;

    public $showModalListStaff = false;

    public $list_of_staff;
    public $staffs;
    public $staffs_keys;

    public $itemsPerPage = 5; // Jumlah item per halaman
    public $currentPage = 1; // Halaman yang sedang aktif

    public $itemsPerPageForCard = 5; // Jumlah item per halaman
    public $currentPageForCard = 5; // Jumlah item per halaman

    public $filter_number = [5, 10, 15, 20, 30, 50];
    public $selected_filter_number;

    public array $breadcrumbs = [];

    #[Locked]
    public string $company_id;
    public $company;

    public $selected_staff = [];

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
        $this->selected_staff = array_fill(0, count($this->list_of_staff->users), false);

        $this->breadcrumbs = [
            (object) [
                'name' => 'Akses',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Perusahaan',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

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
    }

    public function redirectToAddStaffPage()
    {
        $id = $this->company_id;
        $this->redirectRoute('access/company/{id}/add-staff', $id, navigate: true);
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        $this->selected_filter_number = (object) [
            'id' => $option_id,
            'name' => $option_name,
        ];
    }

    public function selectAllStaff()
    {
        $checkedAll = ! in_array(false, $this->selected_staff);

        if ($checkedAll) {
            $this->selected_staff = array_fill(0, count($this->list_of_staff->users), false);
        } else {
            $this->selected_staff = array_fill(0, count($this->list_of_staff->users), true);
        }
    }

    public function selectSingleStaff($row_data)
    {
        $this->selected_staff[$row_data] = ! $this->selected_staff[$row_data];
    }

    #[On('search something')]
    public function searchCompany(string $query)
    {
        $this->list_of_companies = $this->companyService->searchCompany($query);
    }

    public function getStaffsKeys()
    {
        if (empty($this->staffs)) {
            return [];
        }

        foreach (array_keys((array) $this->staffs[0]) as $staffKey) {
            $this->staffs_keys[] = $staffKey;
        }
    }

    #[On('paginate item')]
    public function setPage($page)
    {
        // Mengubah halaman saat ini
        $this->currentPage = $this->list_of_psychology_ui->current_page;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('access', navigate: true);
    }

    public function goToEditStaffPage($id)
    {
        $this->redirectRoute('access/company/{id}/staff/{staff_id}/edit', [$this->company_id, $id], navigate: true);
    }
}; ?>

<div class="flex h-screen flex-col gap-[30px] p-8" x-data="{ showModalListStaff: @entangle('showModalListStaff') }">
    <div>
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">{{ $company->name }}</h2>
    </div>

    @if (empty($list_of_staff->users))
        <div class="flex h-full w-full flex-col items-center justify-center">
            <figure class="aspect-square w-[354px]">
                <img
                    src="/private/empty-illustration/social-staff.png"
                    alt="social-illustration"
                    class="aspect-square h-full w-full object-cover object-center"
                />
            </figure>
            <button
                wire:click="redirectToAddStaffPage"
                class="mt-12 rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white hover:brightness-110"
            >
                Tambah Staff
            </button>
        </div>
    @endif

    @if (! empty($list_of_staff->users))
        <div x-data="{ isDropdownOpen: false }" class="flex justify-between">
            <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
            <livewire:components.selectbox
                :data_source="$filter_number"
                :selected_option="$selected_filter_number->name"
            />
            <x-buttons.primary-button
                x-on:click="showModalListStaff = true"
                class="transition-300 ml-auto bg-blue-ui px-4 py-2.5 text-sm text-white hover:bg-slightly-dark-blue-ui"
            >
                Lihat Peserta
            </x-buttons.primary-button>
            <x-buttons.primary-button
                wire:click="redirectToAddStaffPage"
                class="transition-300 ml-4 bg-blue-ui px-4 py-2.5 text-sm text-white hover:bg-slightly-dark-blue-ui"
            >
                Tambah Pengguna
            </x-buttons.primary-button>
        </div>

        <div class="overflow-auto">
            <table class="w-full text-[15px]" x-data="{ selected_staff: @entangle('selected_staff') }">
                <x-tables.table-header>
                    <th class="px-5 py-4 text-left text-base font-medium capitalize text-gray-500">
                        <label
                            for="check-all"
                            class="relative grid aspect-square w-[10px] cursor-pointer place-items-center overflow-hidden rounded border border-gray-200 bg-white pl-4"
                        >
                            <input
                                id="check-all"
                                type="checkbox"
                                class="peer cursor-pointer appearance-none border-0"
                                x-bind:checked="
                                    ! selected_staff.includes(false) ||
                                        (selected_staff.includes(true) && selected_staff.includes(false))
                                "
                                wire:input="selectAllStaff"
                            />
                            <x-icon-minus
                                stroke-width="4"
                                class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                x-bind:class="{ 'peer-checked:hidden': !selected_staff.includes(true) && selected_staff.includes(false) }"
                            />
                            <x-icon-check
                                stroke-width="3"
                                class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                x-bind:class="{ 'peer-checked:hidden': selected_staff.includes(false) }"
                            />
                        </label>
                    </th>
                    <th class="min-w-[300px] py-4 pl-5 text-start text-sm font-medium">Nama</th>
                    <th class="min-w-[283px] max-w-fit pl-4 text-start text-sm font-medium">Email</th>
                    <th class="min-w-[200px] pl-4 text-start text-sm font-medium">Jabatan</th>
                    <th class="min-w-[150px] pl-4 text-start text-sm font-medium">Jenis Kelamin</th>
                    <th class="min-w-[100px] pl-4 text-start text-sm font-medium">Peran</th>
                </x-tables.table-header>

                <x-tables.table-body>
                    @foreach ($this->list_of_staff->users as $key => $staff)
                        <tr
                            wire:key="{{ $staff->id }}"
                            wire:click="goToEditStaffPage('{{ $staff->id }}')"
                            class="cursor-pointer border-b bg-[#F7FBFF] text-sm text-[#1F2937] even:bg-white hover:bg-gray-50"
                        >
                            <td class="py-4 pl-5 pr-4 text-left">
                                <label for="check-row-{{ $key }}" class="cursor-pointer pr-1">
                                    <input
                                        id="check-row-{{ $key }}"
                                        type="checkbox"
                                        class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                        x-bind:checked="selected_staff[{{ $key }}]"
                                        wire:change="selectSingleStaff({{ $key }})"
                                    />
                                </label>
                            </td>
                            <td class="px-4 py-4">{{ $staff->name }}</td>
                            <td class="px-4 py-2">{{ $staff->email }}</td>
                            <td class="px-4 py-2">{{ $staff->occupation }}</td>
                            <td class="px-4 py-2">{{ $staff->gender }}</td>
                            <td class="px-4 py-2">
                                <x-badge
                                    name="{{$staff->role ?? 'N/A'}}"
                                    @class([
                                        'm-0 text-sm py-1 px-3.5',
                                        'border-[#42494F] bg-[#4C4C4B] text-white' => $staff->role === 'Super Admin',
                                        'border-[#E0A2C4] bg-[#ECC2CA] text-[#66333F]' => $staff->role === 'Admin' || $staff->role === 'B2B Admin' || $staff->role === 'Practitioner',
                                        'border-[#88CEC6] bg-[#C2ECE7] text-[#336660]' => $staff->role === 'Staff' || $staff->role === 'B2B User',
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
        </div>

        <livewire:components.pagination
            :total-page="$this->list_of_staff->total_user"
            :current-page="$this->currentPage"
            :items-per-page="$this->itemsPerPage"
        />
    @endif

    <article
        class="absolute bottom-0 left-0 right-0 top-0 z-20 flex h-screen w-full items-center justify-center bg-black/30"
        x-bind:class="{
            'hidden': ! showModalListStaff,
            'grid': showModalListStaff,
        }"
        x-show="showModalListStaff"
    >
        <fieldset
            class="w-full max-w-5xl space-y-4 rounded-[20px] bg-white p-10 shadow"
            x-on:click.away="showModalListStaff = false"
        >
            <h4 class="font-quicksand text-2xl font-bold text-gray-800">List Peserta</h4>
            <table class="w-full">
                <x-tables.table-header
                    :classNames="[
                        'thead' => 'min-w-fit',
                        'tr' => 'flex flex-row',
                    ]"
                >
                    <th class="line-clamp-1 flex-1 whitespace-nowrap text-nowrap p-4 text-left">Nama</th>
                    <th class="line-clamp-1 flex-1 whitespace-nowrap text-nowrap p-4 text-left">Email</th>
                    <th class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap p-4 text-center">
                        Jenis Kelamin
                    </th>
                    <th class="line-clamp-1 min-w-24 max-w-24 whitespace-nowrap text-nowrap p-4 text-right">Usia</th>
                    <th class="line-clamp-1 min-w-32 max-w-32 whitespace-nowrap text-nowrap p-4 text-right">
                        Pendidikan
                    </th>
                </x-tables.table-header>

                <x-tables.table-body>
                    @foreach ($list_of_staff->users as $key => $staff)
                        <tr class="flex flex-row items-center border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white">
                            <td class="line-clamp-1 flex-1 whitespace-nowrap text-nowrap p-4 text-left">
                                {{ $staff->name ?? 'N/A' }}
                            </td>
                            <td class="line-clamp-1 flex-1 whitespace-nowrap text-nowrap p-4 text-left">
                                {{ $staff->email ?? 'N/A' }}
                            </td>
                            <td class="line-clamp-1 min-w-48 max-w-48 whitespace-nowrap text-nowrap p-4 text-center">
                                {{ $staff->gender ?? 'N/A' }}
                            </td>
                            <td class="line-clamp-1 min-w-24 max-w-24 whitespace-nowrap text-nowrap p-4 text-right">
                                {{ $staff->age ?? 'N/A' }}
                            </td>
                            <td class="line-clamp-1 min-w-32 max-w-32 whitespace-nowrap text-nowrap p-4 text-right">
                                {{ $staff->education ?? 'N/A' }}
                            </td>
                        </tr>
                    @endforeach
                </x-tables.table-body>
            </table>
        </fieldset>
    </article>
    <livewire:components.chat-drawer />
</div>
