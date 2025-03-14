<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\UserPermissionsService;
use App\Services\CompanyService;
use App\DTO\Users\UpdateUserRole;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;

new #[Layout('layouts.app')] class extends Component {
    private $userPermissionsService;
    public $list_of_psychology_ui;
    public $list_of_companies;

    public $tab;

    #[Url(as: 't')]
    public $tabSelected = 'psikologi-ui';

    public $itemsPerPage = 50;
    public $companyItemsPerPage = 50;

    #[Url(as: 'page')]
    public $currentPage = 1;

    public $filter_number = [5, 10, 15, 20, 30, 50];
    public $selected_filter_number;

    public $company_filter_number = [5, 10, 15, 20, 30, 50];
    public $company_selected_filter_number;

    public $selected_staff = [];

    public $maximumDate = null;
    public $showBirthdateValidationMessage = '';
    public $showGenderValidationMessage = '';
    public $isShowFormStaff = false;
    public $isConfirmationModalOpen = false;

    public string $staff_id;
    public int $staff_int_id;

    #[Validate]
    public string $staff_name;

    #[Validate]
    public string $staff_email;

    #[Validate]
    public string $staff_occupation;

    #[Validate]
    public ?string $staff_gender;

    public null|string $staff_birthdate = '';
    public null|string $staff_birthplace = '';

    #[Validate]
    public string $staff_role;

    public $list_of_available_roles;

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

        $this->list_of_available_roles = $this->userPermissionsService->getAllUIRoles();

        $this->maximumDate = now()
            ->subYears(5)
            ->toDateString();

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
            'id' => 50,
            'name' => '50',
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
            'id' => 50,
            'name' => '50',
            'type' => 'filter-number',
        ];

        $this->selected_staff = array_fill(0, count($this->list_of_psychology_ui->users), false);
    }

    private function setTabData()
    {
        $this->tab = [
            (object) [
                'key' => 'psikologi-ui',
                'label' => __('Psikologi UI'),
                'icon' => 'building',
                'counter' => false,
            ],
            (object) [
                'key' => 'perusahaan',
                'label' => __('Perusahaan'),
                'icon' => 'building-2',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1982D2',
                'total_data' => $this->list_of_companies->total_company,
            ],
        ];
    }

    public function selectAllStaff()
    {
        $staff_except_logged_in_staff = array_values(
            array_filter($this->list_of_psychology_ui->users, function ($item) {
                return $item->id !== Auth::user()->app_id;
            }),
        );

        $isAllSelected = count($staff_except_logged_in_staff) === count($this->list_of_psychology_ui->users);

        if (in_array(true, $this->selected_staff)) {
            $this->selected_staff = array_fill(0, count($this->list_of_psychology_ui->users), false);
            return;
        }

        foreach ($staff_except_logged_in_staff as $key => $item) {
            $this->selected_staff[$key] = ! $isAllSelected;
        }
    }

    public function selectSingleStaff($row_data)
    {
        $this->selected_staff[$row_data] = ! $this->selected_staff[$row_data];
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

    public function selectStaff(string $staff)
    {
        $this->isShowFormStaff = true;
        $staff_object = json_decode($staff);

        $birthdate_object = new DateTime($staff_object->birthdate ?? '');

        $this->staff_id = $staff_object->id;
        $this->staff_int_id = $staff_object->int_id;
        $this->staff_name = $staff_object->name;
        $this->staff_email = $staff_object->email;
        $this->staff_occupation = $staff_object->occupation;
        $this->staff_role = $staff_object->role;
        $this->staff_gender = $staff_object->gender;
        $this->staff_birthdate = $staff_object->birthdate === null ? date('Y-m-d') : $birthdate_object->format('Y-m-d');
        $this->staff_birthplace = $staff_object->birthplace;
    }

    public function rules()
    {
        return [
            'staff_name' => 'required',
            'staff_email' => 'required|string|email|unique:users,email',
            'staff_occupation' => 'required',
            'staff_role' => 'required',
            'staff_gender' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'staff_name.required' => __('Silahkan isi'),
            'staff_email.required' => __('Silahkan isi'),
            'staff_email.email' => __('Silahkan isi sesuai dengan format email'),
            'staff_email.unique' => __('Email sudah digunakan, silahkan gunakan email yang berbeda'),
            'staff_occupation.required' => __('Silahkan isi'),
            'staff_role.required' => __('Silahkan isi'),
            'staff_gender.required' => __('Silahkan isi'),
        ];
    }

    public function updateStaff()
    {
        $this->validate([
            'staff_name' => 'required',
            'staff_email' => 'required|string|email|unique:users,email,' . $this->staff_int_id,
            'staff_occupation' => 'required',
            'staff_role' => 'required',
            'staff_gender' => 'required',
        ]);

        $updated_staff = new UpdateUserRole(
            $this->staff_name,
            $this->staff_email,
            $this->staff_occupation,
            $this->staff_role,
            $this->staff_gender,
            $this->staff_birthdate,
            $this->staff_birthplace,
        );

        $this->userPermissionsService->updateSingleStaff($this->staff_id, $updated_staff);
        $this->dispatch('show-toast-success', title: __('Staff UI'), description: __('Data Staff berhasil diubah'));

        $this->list_of_psychology_ui = $this->userPermissionsService->getListOfStaffInCompany(
            $this->psychology_ui_id,
            $this->currentPage,
            $this->itemsPerPage,
        );
        $this->isShowFormStaff = false;
    }

    public function cancelEditStaff()
    {
        $this->isShowFormStaff = false;
    }

    public function openConfirmationModal()
    {
        $this->isConfirmationModalOpen = true;
    }

    public function removeStaffAcess()
    {
        $staff_ids = [];
        foreach ($this->list_of_psychology_ui->users as $key => $staff_id) {
            if ($this->selected_staff[$key]) {
                $staff_ids[] = $staff_id;
            }
        }
        $selectedIds = array_column($staff_ids, 'id');
        $delete_response = $this->userPermissionsService->deleteStaffAccess($selectedIds);

        if ($delete_response === 'Cannot delete Staff') {
            $this->dispatch(
                'show-toast-error',
                title: __('Akses Staff'),
                description: __('Tidak dapat menghapus akses, masih ada staff yang ditugaskan dalam sebuah Proyek'),
            );
            return;
        }

        if ($delete_response === 'Delete Staff Successfully!') {
            $this->list_of_psychology_ui = $this->userPermissionsService->getListOfStaffInCompany(
                $this->psychology_ui_id,
                $this->currentPage,
                $this->itemsPerPage,
            );
            $this->selected_staff = array_fill(0, count($this->list_of_psychology_ui->users), false);
            $this->dispatch(
                'show-toast-success',
                title: __('Akses Staff'),
                description: __('Berhasil menghapus akses Staff'),
            );
        }
    }

    #[On('confirm')]
    public function confirm(bool|string $close)
    {
        if ($close === 'close' || $close === false) {
            $this->isConfirmationModalOpen = false;
            return;
        }

        if ($close === true) {
            $this->removeStaffAcess();
            $this->isConfirmationModalOpen = false;
        }
    }
}; ?>

<div class="flex w-full flex-col gap-y-10 pl-8 pr-8">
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

                <div x-data="{ selected_staff: @entangle('selected_staff') }" class="overflow-auto">
                    <table class="min-w-full text-[15px]">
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
                                        x-bind:checked="selected_staff.includes(true)"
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
                            <th class="min-w-[110px] py-4 pl-5 text-start text-sm font-medium">{{ __('Nama') }}</th>
                            <th class="min-w-[283px] max-w-fit pl-4 text-start text-sm font-medium">
                                {{ __('Email') }}
                            </th>
                            <th class="min-w-[150px] pl-4 text-start text-sm font-medium">{{ __('Jabatan') }}</th>
                            <th class="min-w-[100px] pl-4 text-start text-sm font-medium">{{ __('Peran') }}</th>
                        </x-tables.table-header>

                        <x-tables.table-body>
                            @foreach ($this->list_of_psychology_ui->users as $key => $staff)
                                <tr
                                    wire:key="{{ $staff->id }}"
                                    wire:click="selectStaff('{{ json_encode($staff) }}')"
                                    class="cursor-pointer border-b bg-[#F7FBFF] text-sm text-[#1F2937] even:bg-white hover:bg-gray-50"
                                >
                                    <td class="py-4 pl-5 pr-4 text-left" @click.stop>
                                        <label for="check-row-{{ $key }}" class="cursor-pointer pr-1">
                                            <input
                                                id="check-row-{{ $key }}"
                                                type="checkbox"
                                                class="cursor-pointer rounded border-gray-200 focus:ring-0 disabled:cursor-not-allowed"
                                                x-bind:checked="selected_staff[{{ $key }}]"
                                                {{ auth()->user()->app_id === $staff->id ? 'disabled' : '' }}
                                                wire:change="selectSingleStaff({{ $key }})"
                                            />
                                        </label>
                                    </td>
                                    <td class="px-4 py-4">{{ $staff->name }}</td>
                                    <td class="px-4 py-2">{{ $staff->email }}</td>
                                    <td class="px-4 py-2">{{ $staff->occupation }}</td>
                                    <td class="px-4 py-2">
                                        <x-badge
                                            name="{{$staff->role ?? 'N/A'}}"
                                            @class([
                                                'm-0 text-sm py-1 px-3.5',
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

                    @if (in_array(true, $this->selected_staff))
                        <div class="mt-4 flex gap-2">
                            <x-buttons.primary-button
                                wire:click="openConfirmationModal"
                                wire:loading.attr="disabled"
                                class="transition-300 flex h-fit gap-2 rounded-lg bg-medium-red px-4 py-3 text-[15px] font-semibold text-white hover:bg-slight-red"
                            >
                                <x-icon-trash-white class="h-5 w-5" />
                                {{ __('Hapus Akses') }}
                            </x-buttons.primary-button>

                            <x-buttons.primary-button
                                class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                            >
                                {{ __('Batal') }}
                            </x-buttons.primary-button>
                        </div>
                    @endif
                </div>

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

    <x-toast-success />
    <x-toast-error />

    @if ($this->isShowFormStaff)
        <form
            wire:submit.prevent="updateStaff"
            class="absolute bottom-0 left-0 right-0 top-0 z-20 flex h-screen w-full items-center justify-center bg-black/30"
        >
            <div class="flex w-full max-w-[750px] flex-col gap-y-4 space-y-4 rounded-[20px] bg-white px-10 py-8 shadow">
                <h4 class="font-quicksand text-2xl font-bold">{{ __('Ubah Data Pengguna') }}</h4>
                <fieldset class="flex w-full gap-4">
                    <div class="flex-1">
                        <label for="staff_name" class="col-span-2 space-y-2.5">
                            <h6 class="text-sm font-semibold">{{ __('Nama Peserta') }}</h6>
                            <input
                                id="staff_name"
                                wire:model.live="staff_name"
                                type="text"
                                class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm shadow-text-input"
                            />
                            <x-forms.input-error :messages="$errors->get('staff_name')" class="mt-2" />
                        </label>
                    </div>

                    <div class="flex-1">
                        <label for="staff_email" class="col-span-2 space-y-2.5">
                            <h6 class="text-sm font-semibold">Email</h6>
                            <input
                                id="staff_email"
                                wire:model.live="staff_email"
                                type="email"
                                class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm shadow-text-input"
                            />
                            <x-forms.input-error :messages="$errors->get('staff_email')" class="mt-2" />
                        </label>
                    </div>
                </fieldset>

                <fieldset class="flex w-full gap-4">
                    <label for="staff_occupation" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="staff_occupation" :value="__('Jabatan')" />
                        <x-forms.text-input
                            id="staff_occupation"
                            class="mt-1 block w-full"
                            name="staff_occupation"
                            autofocus
                            autocomplete="off"
                            wire:model.live="staff_occupation"
                        />
                        <x-forms.input-error :messages="$errors->get('staff_occupation')" class="mt-2" />
                    </label>

                    <label class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="staff_role" :value="__('Peran')" />
                        <select
                            id="staff_role"
                            wire:model.live="staff_role"
                            class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                        >
                            <option value="" default class="text-gray-500">Pilih</option>
                            @foreach ($list_of_available_roles as $key => $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                        <x-forms.input-error :messages="$errors->get('staff_role')" class="mt-2" />
                    </label>
                </fieldset>

                <fieldset class="flex w-full gap-4">
                    <label class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label :value="__('Jenis Kelamin')" />
                        <select
                            wire:model="staff_gender"
                            class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                        >
                            <option value="Pria">{{ __('Pria') }}</option>
                            <option value="Wanita">{{ __('Wanita') }}</option>
                        </select>
                        <x-forms.input-error :messages="$errors->get('staff_gender')" class="mt-2" />
                    </label>

                    <label for="birthdate" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="birthdate" :value="__('Tanggal Lahir')" />
                        <x-forms.text-input
                            id="birthdate"
                            class="mt-1 block w-full"
                            name="birthdate"
                            type="date"
                            autofocus
                            max="{{$maximumDate}}"
                            wire:model="staff_birthdate"
                        />
                    </label>

                    <label for="birthplace" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="birthplace" :value="__('Tempat Lahir')" />
                        <x-forms.text-input
                            id="birthplace"
                            class="mt-1 block w-full"
                            name="birthplace"
                            autofocus
                            autocomplete="off"
                            wire:model="staff_birthplace"
                        />
                    </label>
                </fieldset>

                <div class="flex gap-2">
                    <x-buttons.primary-button
                        wire:loading.attr="disabled"
                        wire:target="updateStaff"
                        class="transition-300 w-[150px] rounded-lg bg-blue-ui py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    >
                        {{ __('Ubah Data') }}
                    </x-buttons.primary-button>

                    <x-buttons.primary-button
                        type="button"
                        class="transition-300 h-fit w-[100px] border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                        wire:click="cancelEditStaff"
                    >
                        {{ __('Batal') }}
                    </x-buttons.primary-button>
                </div>
            </div>
        </form>
    @endif

    @if ($this->isConfirmationModalOpen)
        <livewire:components.confirmation-modal
            message="Menghapus akun maka user tidak dapat login ke SMARTI. Apakah anda yakin ingin menghapus akun?"
            :positive_confirm_text="'Ya'"
            :negative_confirm_text="'Batal'"
        />
    @endif
</div>
