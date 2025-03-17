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
    public $participant_tests = [];

    public $itemsPerPage = 50;
    public $currentPage = 1;

    public $participant_offset = 50;
    public $participant_page = 1;

    public $filter_number = [];
    public $selected_filter_number;

    public $filter_number_participant = [];
    public $selected_filter_number_participant;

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
        $this->participant_tests = $this->userPermissionsService->getListOfParticipantInCompany(
            $this->company_id,
            $this->participant_offset,
            $this->participant_page,
        );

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

        $this->filter_number_participant = [
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'filter-number-participant',
            ],
            (object) [
                'id' => 10,
                'name' => '10',
                'type' => 'filter-number-participant',
            ],
            (object) [
                'id' => 15,
                'name' => '15',
                'type' => 'filter-number-participant',
            ],
            (object) [
                'id' => 20,
                'name' => '20',
                'type' => 'filter-number-participant',
            ],
            (object) [
                'id' => 30,
                'name' => '30',
                'type' => 'filter-number-participant',
            ],
            (object) [
                'id' => 50,
                'name' => '50',
                'type' => 'filter-number-participant',
            ],
        ];

        $this->selected_filter_number = (object) [
            'id' => 50,
            'name' => '50',
            'type' => 'filter-number',
        ];

        $this->selected_filter_number_participant = (object) [
            'id' => 50,
            'name' => '50',
            'type' => 'filter-number-participant',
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
        if ($selectbox_id === 'filter-number') {
            $this->selected_filter_number = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->itemsPerPage = (int) $option_id;
            $this->list_of_staff = $this->userPermissionsService->getListOfStaffInCompany(
                $this->company_id,
                $this->currentPage,
                $this->itemsPerPage,
            );
        }

        if ($selectbox_id === 'filter-number-participant') {
            $this->selected_filter_number_participant = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->participant_offset = (int) $option_id;
            $this->participant_tests = $this->userPermissionsService->getListOfParticipantInCompany(
                $this->company_id,
                $this->participant_offset,
                $this->participant_page,
            );
        }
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
        if (! $this->showModalListStaff) {
            $this->list_of_staff = $this->userPermissionsService->getListOfStaffInCompany(
                $this->company_id,
                $this->currentPage,
                $this->itemsPerPage,
                $query,
            );
        }

        if ($this->showModalListStaff) {
            $this->participant_tests = $this->userPermissionsService->getListOfParticipantInCompany(
                $this->company_id,
                $this->participant_offset,
                $this->participant_page,
                $query,
            );
        }
    }

    #[On('paginate item')]
    public function setPage($page)
    {
        if (! $this->showModalListStaff) {
            $this->currentPage = $page;
            $this->list_of_staff = $this->userPermissionsService->getListOfStaffInCompany(
                $this->company_id,
                $this->currentPage,
                $this->itemsPerPage,
            );
        }

        if ($this->showModalListStaff) {
            $this->participant_page = $page;
            $this->participant_tests = $this->userPermissionsService->getListOfParticipantInCompany(
                $this->company_id,
                $this->participant_offset,
                $this->participant_page,
            );
        }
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

    public function goToStaffTestPage($id)
    {
        $this->redirectRoute(
            'access/company/{id}/staff/{staff_id}/list-test',
            [$this->company_id, $id],
            navigate: true,
        );
    }
}; ?>

<div class="flex h-screen flex-col gap-[30px] p-8" x-data="{ showModalListStaff: @entangle('showModalListStaff') }">
    <div>
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">{{ $company->name }}</h2>
    </div>

    <div x-data="{ isDropdownOpen: false }" class="flex justify-between">
        <div class="flex gap-2">
            <livewire:components.search placeholder="{{ __('Cari Nama Staff') }}" />
            <livewire:components.selectbox
                :data_source="$filter_number"
                :selected_option="$selected_filter_number->name"
            />
        </div>

        @if (! empty($this->list_of_staff->users))
            <div class="flex gap-2">
                <x-buttons.primary-button
                    x-on:click="showModalListStaff = true"
                    class="transition-300 bg-blue-ui px-4 py-2.5 text-sm text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Lihat Peserta') }}
                </x-buttons.primary-button>
                <x-buttons.primary-button
                    wire:click="redirectToAddStaffPage"
                    class="transition-300 bg-blue-ui px-4 py-2.5 text-sm text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Tambah Staff') }}
                </x-buttons.primary-button>
            </div>
        @endif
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
                    <th class="min-w-[300px] pl-4 text-start text-sm font-medium">{{ __('Nama') }}</th>
                    <th class="min-w-[283px] max-w-fit pl-4 text-start text-sm font-medium">{{ __('Email') }}</th>
                    <th class="min-w-[200px] pl-4 text-start text-sm font-medium">{{ __('Jabatan') }}</th>
                    <th class="min-w-[150px] pl-4 text-start text-sm font-medium">{{ __('Jenis Kelamin') }}</th>
                    <th class="min-w-[100px] pl-4 text-start text-sm font-medium">{{ __('Peran') }}</th>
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
                            <td class="px-4 py-2">{{ $staff->gender === 'Pria' ? __('Pria') : __('Wanita') }}</td>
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
        class="absolute bottom-0 left-0 right-0 top-0 z-20 flex h-screen w-full items-center justify-center bg-black/40"
        x-bind:class="{
            'hidden': ! showModalListStaff,
            'grid': showModalListStaff,
        }"
        wire:cloak
        wire:show="showModalListStaff"
    >
        <fieldset
            class="w-full space-y-4 rounded-[20px] bg-white p-5 shadow"
            x-on:click.away="showModalListStaff = false"
        >
            <div class="flex justify-between">
                <h4 class="font-quicksand text-2xl font-bold text-gray-800">{{ __('Daftar Peserta') }}</h4>

                <div class="flex gap-2">
                    <livewire:components.search placeholder="{{ __('Cari Nama Peserta') }}" />
                    <livewire:components.selectbox
                        :data_source="$filter_number_participant"
                        :selected_option="$selected_filter_number_participant->name"
                    />
                </div>
            </div>
            <div
                @class([
                    'overflow-x-auto',
                    'h-80' => count($this->participant_tests->lists) > 6,
                    'h-auto' => count($this->participant_tests->lists) <= 5,
                ])
            >
                <table class="w-full">
                    <x-tables.table-header
                        :classNames="[
                            'thead' => 'min-w-fit',
                            'tr' => 'flex flex-row',
                        ]"
                    >
                        <th
                            class="max-w[250px] w-[250px] truncate whitespace-nowrap text-nowrap p-4 text-left text-sm font-medium text-secondary-gray"
                        >
                            {{ __('Nama Peserta') }}
                        </th>
                        <th
                            class="max-w[240px] w-[240px] truncate whitespace-nowrap text-nowrap p-4 text-left text-sm font-medium text-secondary-gray"
                        >
                            Email
                        </th>
                        <th
                            class="max-w[150px] w-[150px] truncate whitespace-nowrap text-nowrap p-4 text-left text-sm font-medium text-secondary-gray"
                        >
                            {{ __('Jenis Kelamin') }}
                        </th>
                        <th
                            class="max-w[100px] w-[100px] truncate whitespace-nowrap text-nowrap p-4 text-left text-sm font-medium text-secondary-gray"
                        >
                            {{ __('Usia') }}
                        </th>
                        <th
                            class="max-w[200px] w-[200px] truncate whitespace-nowrap text-nowrap p-4 text-left text-sm font-medium text-secondary-gray"
                        >
                            {{ __('Pendidikan') }}
                        </th>
                    </x-tables.table-header>

                    <x-tables.table-body>
                        @if (empty($this->participant_tests->lists))
                            <tr>
                                <td colspan="6" class="py-4 text-center text-secondary-gray">
                                    {{ __('Peserta tidak ditemukan') }}
                                </td>
                            </tr>
                        @endif

                        @foreach ($this->participant_tests->lists as $key => $staff)
                            <tr
                                wire:click="goToStaffTestPage('{{ $staff->id }}')"
                                class="flex cursor-pointer flex-row items-center border-b bg-[#F7FBFF] text-sm text-[#1F2937] even:bg-white hover:bg-gray-50"
                            >
                                <td class="max-w[250px] w-[250px] truncate whitespace-nowrap text-nowrap p-4 text-left">
                                    {{ $staff->name ?? 'N/A' }}
                                </td>
                                <td class="max-w[240px] w-[240px] truncate whitespace-nowrap text-nowrap p-4 text-left">
                                    {{ $staff->email ?? 'N/A' }}
                                </td>
                                <td class="max-w[150px] w-[150px] truncate whitespace-nowrap text-nowrap p-4 text-left">
                                    {{ $staff->gender === 'Pria' ? __('Pria') : __('Wanita') }}
                                </td>
                                <td class="max-w[100px] w-[100px] truncate whitespace-nowrap text-nowrap p-4 text-left">
                                    {{ $staff->age ?? 'N/A' }}
                                </td>
                                <td class="max-w[200px] w-[200px] truncate whitespace-nowrap text-nowrap p-4 text-left">
                                    {{ $staff->education ?? 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    </x-tables.table-body>
                </table>
            </div>

            <livewire:components.pagination
                :total-page="$this->participant_tests->total"
                :current-page="$this->participant_page"
                :items-per-page="$this->participant_offset"
            />
        </fieldset>
    </article>
    <livewire:components.chat-drawer />
</div>
