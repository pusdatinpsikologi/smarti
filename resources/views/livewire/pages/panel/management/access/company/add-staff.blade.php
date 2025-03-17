<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use App\DTO\Users\CreateUserRole;
use App\Livewire\Forms\Access\StaffFilling;
use App\Services\UserPermissionsService;
use App\Services\CompanyService;
use App\Services\UserService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;
use App\Imports\UsersImport;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $userPermissionsService;
    private $companyService;
    private $userService;

    #[Locked]
    public string $company_id;

    public $tab;

    #[Url(as: 't')]
    public $tabSelected = 'input';

    #[Validate('required|mimes:xlsx,xls,csv|max:50000')]
    public $file;

    public $list_of_staff;
    public $list_of_available_roles;

    public StaffFilling $form;

    public $selected_staff = [];
    public $imported_data = null;
    public $imported_staff = [];
    public $showModalImportStaffs = false;
    public array $breadcrumbs = [];
    public string $companyName;
    public $maximumDate = null;
    public $showRoleWarning = false;
    public $warning_message = '';

    public $list_of_province = [];
    public $list_of_city = [];

    public function boot(
        UserPermissionsService $userPermissionsService,
        CompanyService $companyService,
        UserService $userService,
    ) {
        $this->userPermissionsService = $userPermissionsService;
        $this->companyService = $companyService;
        $this->userService = $userService;
    }

    public function mount($id)
    {
        $this->company_id = $id;

        $this->list_of_staff = [];
        $this->list_of_available_roles = $this->userPermissionsService->getB2BRoles();

        $this->companyName = $this->companyService->getCompanyNameById($this->company_id);

        $this->breadcrumbs = [
            (object) [
                'name' => 'Akses',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => "$this->companyName",
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->tab = [
            (object) [
                'key' => 'input',
                'label' => __('Isi Data'),
                'icon' => 'form-input',
                'counter' => false,
            ],
            (object) [
                'key' => 'import',
                'label' => __('Impor Data'),
                'icon' => 'import',
                'counter' => false,
            ],
        ];

        $this->maximumDate = now()
            ->subYears(5)
            ->toDateString();

        $this->selected_staff = array_fill(0, count($this->imported_staff), false);
        $this->list_of_province = $this->userService->getProvince();
    }

    public function addSingleStaff()
    {
        $this->validate();

        $payload = new CreateUserRole(
            $this->form->name,
            $this->form->email,
            $this->form->occupation,
            $this->form->role,
            $this->form->gender,
            $this->form->birthdate === '' ? null : new DateTime($this->form->birthdate),
            $this->form->birthplace === '' ? null : $this->form->birthplace,
            $this->form->education === '' ? null : $this->form->education,
            $this->form->major === '' ? null : $this->form->major,
            $this->form->address === '' ? null : $this->form->address,
            $this->form->province === '' ? null : $this->form->province,
            $this->form->city === '' ? null : $this->form->city,
        );

        $this->userPermissionsService->setRoleToSingleStaff($this->company_id, $payload);
    }

    public function updateImportedAll()
    {
        $importedAll = ! in_array(false, $this->selected_staff);

        if ($importedAll) {
            $this->selected_staff = array_fill(0, count($this->imported_staff), false);
        } else {
            $this->selected_staff = array_fill(0, count($this->imported_staff), true);
        }
    }

    public function updateImported($id)
    {
        $this->selected_staff[$id] = ! $this->selected_staff[$id];
    }

    public function addManyStaff()
    {
        $this->userPermissionsService->setRoleToManyStaff($this->company_id, $this->list_of_staff);
    }

    public function extractData()
    {
        $this->validateOnly('file');
        $userCollections = (new UsersImport())->toCollection($this->file);

        $this->users = collect($userCollections[0])
            ->skip(1)
            ->map(function ($item, $index) {
                return (object) [
                    'id' => $index,
                    'name' => $item[0],
                    'email' => $item[1],
                    'occupation' => $item[2],
                    'gender' => $item[3],
                    'birthdate' => $item[4],
                    'role' => $item[5],
                ];
            })
            ->all();

        $this->users = array_values($this->users);
        $this->users = array_map(function ($user) {
            $formatted_birthdate = null;

            if (! is_string($user->birthdate)) {
                $formatted_birthdate = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($user->birthdate);
            } else {
                $formatted_birthdate = DateTime::createFromFormat('d/m/Y', $user->birthdate);
            }

            $user->birthdate = $formatted_birthdate->format('d/m/Y');
            $user->age = $this->userService->getParticipantAge($formatted_birthdate);

            return $user;
        }, $this->users);

        foreach ($this->users as $key => $user) {
            if (trim($user->role, ' ') !== 'B2B Admin' && trim($user->role, ' ') !== 'B2B User') {
                $this->dispatch('role name is not valid');
                return false;
            }
        }

        $this->imported_staff = $this->users;

        $this->selected_staff = array_fill(0, count($this->imported_staff), false);
    }

    #[On('role name is not valid')]
    public function roleNameIsNotValid()
    {
        $this->showRoleWarning = true;
        $this->warning_message = 'Silahkan isi Nama Peran sesuai dengan daftar yang tersedia: B2B Admin, B2B User';
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
    }

    public function changeEducation()
    {
        if ($this->form->education === 'SD' || $this->form->education === 'SMP' || $this->form->education === 'SMA') {
            $this->form->major = '';
        }
    }

    public function changeCity()
    {
        $this->list_of_city = $this->userService->getCityByProvince($this->form->province);
    }

    public function cancelAddStaff()
    {
        $this->showModalImportStaffs = false;
        $this->imported_staff = [];
        $this->selected_staff = array_fill(0, count($this->imported_staff), false);
    }

    #[On('warning')]
    public function warn(bool $close)
    {
        $this->showRoleWarning = false;
    }

    public function addSelectedStaff()
    {
        foreach ($this->imported_staff as $key => $data) {
            if ($this->selected_staff[$key]) {
                $data->role = trim($data->role, ' ');
                array_push($this->list_of_staff, $data);
            }
        }
        $this->selected_staff = array_fill(0, count($this->list_of_staff), false);
        $this->showModalImportStaffs = false;
    }

    public function selectAllStaff()
    {
        $checkedAll = ! in_array(false, $this->selected_staff);

        if ($checkedAll) {
            $this->selected_staff = array_fill(0, count($this->list_of_staff), false);
        } else {
            $this->selected_staff = array_fill(0, count($this->list_of_staff), true);
        }
    }

    public function selectSingleStaff($row_data)
    {
        $this->selected_staff[$row_data] = ! $this->selected_staff[$row_data];
    }

    public function addStaff()
    {
        $this->addSingleStaff();
        $this->showModalImportStaffs = false;
        $this->dispatch(
            'show-toast-success',
            title: __('Staff Baru'),
            description: __('Staff berhasil ditambahkan!, Email undangan berhasil dikirimkan'),
        );
        $this->dispatch('new staff added');
    }

    public function addImportedStaff()
    {
        $this->addManyStaff();
        $this->showModalImportStaffs = false;

        $this->redirectRoute('access/company/{id}/staff-list', $this->company_id, navigate: true);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('access/company/{id}/staff-list', $this->company_id, navigate: true);
    }
}; ?>

<main
    class="flex h-screen flex-col items-center overflow-y-auto"
    x-data="{
        'showModalImportStaffs': @entangle('showModalImportStaffs'),
    }"
>
    <hgroup class="flex w-full flex-col items-start px-12 py-8">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">{{ __('Tambah Staff') }}</h2>

        <nav class="mx-auto mt-8">
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
        </nav>
    </hgroup>

    <x-toast-success />

    @if ($this->tabSelected === 'input')
        <article class="flex w-full flex-col px-12">
            <form wire:submit="addStaff" class="space-y-4">
                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="name" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="name" :value="__('Nama')" />
                        <x-forms.text-input
                            id="name"
                            class="mt-1 block w-full"
                            name="name"
                            autofocus
                            autocomplete="off"
                            wire:model.live="form.name"
                        />
                        <x-forms.input-error :messages="$errors->get('form.name')" class="mt-2" />
                    </label>

                    <label for="email" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="email" :value="__('Email')" />
                        <x-forms.text-input
                            id="email"
                            class="mt-1 block w-full"
                            name="email"
                            autofocus
                            autocomplete="off"
                            wire:model.live="form.email"
                        />
                        <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                            @error('form.email')
                                {{ $message }}
                            @enderror
                        </p>
                    </label>
                </fieldset>

                <fieldset
                    class="flex w-full justify-between gap-x-5"
                    x-data="{
                        disabled: true,
                        selectedValue: '',
                        educationOptions: [
                            'SD',
                            'SMP',
                            'SMA',
                            'D1',
                            'D2',
                            'D3',
                            'D4',
                            'S1',
                            'S2',
                            'S3',
                        ],
                    }"
                >
                    <label for="occupation" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="occupation" :value="__('Jabatan')" />
                        <x-forms.text-input
                            id="occupation"
                            class="mt-1 block w-full"
                            name="occupation"
                            autofocus
                            autocomplete="off"
                            wire:model.live="form.occupation"
                        />
                        <x-forms.input-error :messages="$errors->get('form.occupation')" class="mt-2" />
                    </label>

                    <label for="role" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="role" :value="__('Peran')" />
                        <select
                            wire:model.live="form.role"
                            class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                        >
                            <option value="" default class="text-gray-500">{{ __('Pilih') }}</option>
                            @foreach ($list_of_available_roles as $key => $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                        <x-forms.input-error :messages="$errors->get('form.role')" class="mt-2" />
                    </label>

                    <div class="flex flex-1 flex-col gap-2">
                        <x-forms.input-label
                            for="education"
                            :value="__('Pendidikan Terakhir')"
                            class="font-semibold"
                        />

                        <select
                            wire:model.live="form.education"
                            wire:change="changeEducation"
                            class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                        >
                            <option value="" default class="text-gray-500">{{ __('Pilih') }}</option>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                            <option value="D1">D1</option>
                            <option value="D2">D2</option>
                            <option value="D3">D3</option>
                            <option value="D4">D4</option>
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                        </select>
                    </div>

                    <div class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="major" :value="__('Jurusan')" class="font-semibold" />
                        <x-forms.text-input
                            wire:model="form.major"
                            id="major"
                            name="major"
                            class="mt-1 block w-full"
                            disabled="{{$this->form->education === ''  || $this->form->education === 'SD' || $this->form->education === 'SMP'}}"
                        />
                    </div>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="gender" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="gender" :value="__('Jenis Kelamin')" />
                        <select
                            wire:model.live="form.gender"
                            class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                        >
                            <option value="" default class="text-gray-500">{{ __('Pilih') }}</option>
                            <option value="pria">{{ __('Pria') }}</option>
                            <option value="wanita">{{ __('Wanita') }}</option>
                        </select>
                        <x-forms.input-error :messages="$errors->get('form.gender')" class="mt-2" />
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
                            wire:model="form.birthdate"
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
                            wire:model="form.birthplace"
                        />
                    </label>
                </fieldset>

                <fieldset>
                    <div class="flex gap-5">
                        <div class="flex flex-1 flex-col gap-2">
                            <x-forms.input-label for="form.province" :value="__('Provinsi')" class="font-semibold" />

                            <x-forms.select-box wire:model="form.province" wire:change="changeCity">
                                <option value="" disabled>{{ __('Pilih') }}</option>
                                @if (! empty($this->list_of_province))
                                    @foreach ($this->list_of_province as $item)
                                        <option value="{{ $item }}">
                                            {{ $item }}
                                        </option>
                                    @endforeach
                                @endif
                            </x-forms.select-box>
                        </div>

                        <div class="flex flex-1 flex-col gap-1">
                            <x-forms.input-label for="form.city" :value="__('Kota')" class="font-semibold" />
                            <x-forms.select-box wire:model="form.city">
                                <option value="" disabled>{{ __('Pilih') }}</option>
                                @if (! empty($this->list_of_city))
                                    @foreach ($this->list_of_city as $item)
                                        <option value="{{ $item }}">{{ $item }}</option>
                                    @endforeach
                                @endif
                            </x-forms.select-box>
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <div class="flex flex-1 flex-col gap-2">
                        <x-forms.input-label for="address" :value="__('Alamat Lengkap')" class="font-semibold" />
                        <x-forms.text-area wire:model="form.address" class="h-[107px]" placeholder="" />
                    </div>
                </fieldset>

                <fieldset class="!mt-8">
                    <button
                        type="submit"
                        class="transition-300 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui disabled:bg-gray-100 disabled:text-gray-300"
                    >
                        {{ __('Simpan Staff Baru') }}
                    </button>

                    <x-buttons.primary-button
                        type="button"
                        class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                        wire:click="backToPreviousPage"
                    >
                        {{ __('Batal') }}
                    </x-buttons.primary-button>
                </fieldset>
            </form>
        </article>
    @endif

    @if ($this->tabSelected === 'import')
        <div class="flex w-full flex-col px-12">
            @if (empty($this->list_of_staff))
                <fieldset class="flex w-full flex-col justify-between gap-x-5">
                    <label for="sheet-uploader" class="flex flex-1 flex-col gap-1">
                        <input
                            id="sheet-uploader"
                            type="file"
                            hidden
                            class="hidden"
                            accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                            wire:model="file"
                            wire:change.debounce.750="extractData"
                            x-on:change="showModalImportStaffs = true"
                        />

                        <div
                            class="mt-1 flex w-full flex-1 flex-col gap-1 rounded-xl border bg-slate-50 p-5 hover:cursor-pointer"
                        >
                            <div
                                class="grid h-60 place-items-center rounded-lg border border-dashed border-gray-200 bg-white"
                            >
                                <div class="flex flex-col items-center">
                                    <figure class="w-[70px]">
                                        <img src="/private/empty-illustration/image_group.jpg" alt="" />
                                    </figure>
                                    <p class="mt-5 font-medium text-gray-800">
                                        <span class="font-semibold text-blue-600">Browse File</span>
                                    </p>
                                    <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </fieldset>
            @endif

            @if ($this->list_of_staff)
                <table
                    class="min-w-full text-[15px] font-medium"
                    x-data="{ selected_staff: @entangle('selected_staff') }"
                >
                    <thead>
                        <tr class="bg-[#D9ECFB]">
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
                            <th class="min-w-[280px] max-w-fit pl-4 text-start font-medium text-secondary-gray">
                                Nama Staff
                            </th>
                            <th class="min-w-[250px] pl-4 text-start font-medium text-secondary-gray">Email</th>
                            <th class="min-w-[150px] text-start font-medium text-secondary-gray">Jabatan</th>
                            <th class="min-w-[100px] pl-4 text-start font-medium text-secondary-gray">Peran</th>
                        </tr>
                    </thead>

                    <x-tables.table-body>
                        @foreach ($this->list_of_staff as $key => $staff)
                            <tr
                                class="transition-300 border-b bg-soft-blue-ui px-5 py-4 text-black-ui even:bg-white hover:bg-gray-50"
                                wire:key="{{ $staff->id }}"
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
                                <td class="px-4 py-2">
                                    {{ $staff->name }}
                                </td>
                                <td class="px-4 py-4">{{ $staff->email }}</td>
                                <td class="px-4 py-4">{{ $staff->occupation }}</td>
                                <td class="px-4 py-4">
                                    <x-badge
                                        name="{{$staff->role }}"
                                        @class([
                                            'm-0 text-sm py-1 px-3.5',
                                            'border-[#E0A2C4] bg-[#ECC2CA] text-[#66333F]' => trim($staff->role, ' ') === 'B2B Admin',
                                            'border-[#88CEC6] bg-[#C2ECE7] text-[#336660]' => trim($staff->role, ' ') === 'B2B User',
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
            @endif

            <div class="!mt-8 flex justify-between">
                <div>
                    <button
                        wire:click="addImportedStaff"
                        @class([
                            'cursor-not-allowed rounded-lg px-4 py-3.5 text-sm font-semibold text-medium-grey',
                            'transition-300 cursor-pointer bg-blue-ui text-white hover:bg-slightly-dark-blue-ui' =>
                                in_array(true, $this->selected_staff) && count($this->list_of_staff) > 0,
                            'bg-medium-gray' => ! in_array(true, $this->selected_staff) && count($this->list_of_staff) > 0,
                        ])
                    >
                        {{ __('Simpan Staff Baru') }}
                    </button>

                    <x-buttons.primary-button
                        type="button"
                        class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                        wire:click="backToPreviousPage"
                    >
                        {{ __('Batal') }}
                    </x-buttons.primary-button>
                </div>

                <div>
                    <a
                        href="/private/downloadable/staff-template.xlsx"
                        class="transition-300 col-span-4 flex flex-row items-center justify-center gap-2 bg-transparent px-3 py-2.5 text-input/semi-bold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
                        download="Staff Template"
                    >
                        <x-icon-download class="size-3.5" />
                        <span>{{ __('Unduh Templat') }}</span>
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- ================= IMPORT PARTICIPANTS VIA EXCEL MODAL ================= --}}
    <form
        x-data="{
            selected_staff: @entangle('selected_staff'),
        }"
        class="absolute bottom-0 left-0 right-0 top-0 z-20 flex h-screen w-full items-center justify-center bg-black/40"
        wire:submit="addSelectedStaff"
        x-bind:class="{
            'hidden': ! showModalImportStaffs,
            'grid': showModalImportStaffs,
        }"
        x-show="showModalImportStaffs"
    >
        <fieldset
            class="w-full max-w-4xl space-y-8 rounded-[20px] bg-white p-10 shadow"
            x-on:click.away.debounce.1="showModalImportStaffs = false"
        >
            <hgroup class="flex w-full flex-row items-center justify-between">
                <h3 class="text-nowrap font-quicksand text-2xl font-bold">{{ __('Impor Data Peserta Baru') }}</h3>
            </hgroup>

            <table class="flex w-full select-none flex-col">
                <thead class="flex w-full flex-col bg-[#D9ECFB] p-0">
                    <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                        <th class="mr-3.5">
                            <label
                                for="import-all"
                                class="relative grid aspect-square cursor-pointer place-items-center overflow-hidden rounded border border-gray-200 bg-white"
                            >
                                <input
                                    id="import-all"
                                    type="checkbox"
                                    class="peer cursor-pointer appearance-none border-0"
                                    x-bind:checked="
                                        {{ count($this->imported_staff) }}
                                            ? ! selected_staff.includes(false) ||
                                              (selected_staff.includes(true) && selected_staff.includes(false))
                                            : false
                                    "
                                    wire:input="updateImportedAll"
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
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Nama Staff') }}
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-medium capitalize text-gray-500"
                        >
                            Email
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Jabatan') }}
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Jenis Kelamin') }}
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Tanggal Lahir') }}
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-medium capitalize text-gray-500"
                        >
                            {{ __('Peran') }}
                        </th>
                    </tr>
                </thead>
                <tbody class="flex w-full flex-col">
                    @if ($this->imported_staff)
                        @foreach ($this->imported_staff as $key => $item)
                            <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                                <td class="mr-3.5">
                                    <label for="check-row-{{ $key }}" class="cursor-pointer">
                                        <input
                                            id="check-row-{{ $key }}"
                                            type="checkbox"
                                            class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                            x-bind:checked="selected_staff[{{ $key }}]"
                                            wire:change="updateImported({{ $key }})"
                                        />
                                    </label>
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-normal capitalize text-gray-800"
                                >
                                    {{ $item->name }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-normal capitalize text-gray-800"
                                >
                                    {{ $item->email }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-normal capitalize text-gray-800"
                                >
                                    {{ $item->occupation }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-normal capitalize text-gray-800"
                                >
                                    {{ $item->gender }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-normal capitalize text-gray-800"
                                >
                                    {{ $item->birthdate }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-center text-sm font-normal capitalize text-gray-800"
                                >
                                    {{ $item->role }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        @foreach (range(1, 4) as $key => $item)
                            <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                                <td class="text-left">
                                    <label for="check-row-{{ $key }}" class="cursor-pointer pr-1">
                                        <input
                                            id="check-row-{{ $key }}"
                                            type="checkbox"
                                            class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                            disabled
                                        />
                                    </label>
                                </td>

                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-left text-sm font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-left text-sm font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 rounded-full bg-slate-200 py-2.5 text-center text-sm font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 rounded-full bg-slate-200 py-2.5 text-center text-sm font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 rounded-full bg-slate-200 py-2.5 text-center text-sm font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-center text-sm font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-center text-sm font-normal capitalize text-gray-800"
                                ></td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>

            <menu class="space-x-5">
                <x-buttons.primary-button
                    wire:loading.attr="disabled"
                    type="submit"
                    disabled="{{ array_filter($this->selected_staff, fn ($item) => $item === true) ? false : true }}"
                    class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Tambah Data Peserta') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancelAddStaff"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </menu>
        </fieldset>
    </form>

    @if ($this->showRoleWarning)
        <livewire:components.warning-modal :message="$warning_message" />
    @endif

    <livewire:components.chat-drawer />
</main>

@script
    <script>
        Livewire.on('new staff added', () => {
            setTimeout(() => {
                $wire.backToPreviousPage();
            }, 2000);
        });
    </script>
@endscript
