<?php

use App\Livewire\Forms\Access\StaffFilling;
use App\Services\UserPermissionsService;
use Illuminate\Support\Facades\Session;
use Knackline\ExcelTo\ExcelTo;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $userPermissionsService;

    #[Locked]
    public $company_id;

    public $tab;
    public $tabSelected;
    public $breadcrumbs = [];

    public $list_of_staff;
    public $staffs;

    public StaffFilling $form;

    public $selectedImport = [];
    public $imported_data = null;
    public $extracted_data = [];
    public $showModalImportStaffs = false;

    public function boot()
    {
        $this->userPermissionsService = new UserPermissionsService();
    }

    public function mount($id)
    {
        $this->company_id = $id;

        $this->list_of_staff = $this->userPermissionsService->getListOfStaffInCompany($this->company_id);

        $this->setTabName();
        $this->initBreadcrumbs();

        $this->initStaff();
    }

    private function updateStaff()
    {
        $this->staffs = $this->list_of_staff->users;
    }

    private function initStaff()
    {
        if (Session::get("staff_{$this->company_id}_list")) {
            $this->list_of_staff = Session::get("staff_{$this->company_id}_list");
        } else {
            Session::put("staff_{$this->company_id}_list", $this->list_of_staff);
        }

        $this->updateStaff();
    }

    private function initBreadcrumbs()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Perusahaan',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => $this->company_id,
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    private function setTabName()
    {
        $this->tab = [
            (object) [
                'key' => 'input',
                'label' => 'Isi Data',
                'icon' => 'form-input',
                'counter' => false,
            ],
            (object) [
                'key' => 'import',
                'label' => 'Import Data',
                'icon' => 'import',
                'counter' => false,
            ],
        ];

        if (Session::get('global-add-staff-tab-selected')) {
            $this->tabSelected = Session::get('global-add-staff-tab-selected');
        } else {
            Session::put('global-add-staff-tab-selected');
            $this->tabSelected = $this->tab[0]->key;
        }
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
        Session::put('global-add-staff-tab-selected', $tab);
    }

    public function uploadXlsxDataHandler()
    {
        $this->imported_data = ExcelTo::json($this->imported_data->getRealPath());
    }

    public function extractData()
    {
        $this->extracted_data = [];

        switch (pathinfo($this->imported_data->getRealPath(), PATHINFO_EXTENSION)) {
            case 'xlsx':
                $this->uploadXlsxDataHandler();
                break;
            default:
                $this->throwAlertError('Failed to import data:', 'File type not allowed. Allowed File Type: xlsx');
                $this->showModalImportStaffs = false;
                return;
        }

        foreach (json_decode($this->imported_data) as $key => $data) {
            $staff = (object) [];

            $staff->name = $data->Nama ?? '';
            $staff->email = $data->Email ?? '';
            $staff->occupation = $data->Jabatan ?? '';
            $staff->role = $data->Peran ?? '';
            $staff->level = $data->Jenjang ?? '';
            $staff->major = $data->Jurusan ?? '';
            $staff->gender = $data->{'Jenis Kelamin'} ?? '';
            $staff->birthdate = $data->{'Tanggal Lahir'} ?? '';
            $staff->birthplace = $data->{'Tempat Lahir'} ?? '';

            array_push($this->extracted_data, $staff);
        }

        $this->selectedImport = array_fill(0, count($this->extracted_data), false);
    }

    public function removeCurrentUpdatedDataHandler()
    {
        $this->imported_data = null;
    }

    public function updateImportedAll()
    {
        $importedAll = ! in_array(false, $this->selectedImport);

        if ($importedAll) {
            $this->selectedImport = array_fill(0, count($this->extracted_data), false);
        } else {
            $this->selectedImport = array_fill(0, count($this->extracted_data), true);
        }
    }

    public function updateImported($id)
    {
        $this->selectedImport[$id] = ! $this->selectedImport[$id];
    }

    public function addSingleStaff()
    {
        $staff = (object) [
            'name' => $this->form->name,
            'email' => $this->form->email,
            'occupation' => $this->form->occupation,
            'role' => $this->form->role,
            'level' => $this->form->level,
            'major' => $this->form->major,
            'gender' => $this->form->gender,
            'birthdate' => $this->form->birthdate,
            'birthplace' => $this->form->birthplace,
            'province' => $this->form->province,
            'city' => $this->form->city,
            'address' => $this->form->address,
        ];

        array_push($this->list_of_staff->users, $staff);

        Session::put("staff_{$this->company_id}_list", $this->list_of_staff);
    }

    public function addManyStaff()
    {
        $selected_data = [];

        foreach ($this->extracted_data as $key => $data) {
            if ($this->selectedImport[$key]) {
                array_push($selected_data, $data);
            }
        }

        if (! $selected_data) {
            return;
        }

        foreach ($selected_data as $data) {
            array_push($this->list_of_staff->users, $data);

            Session::put("staff_{$this->company_id}_list", $this->list_of_staff);
        }
    }

    public function addStaff()
    {
        $this->tabSelected === 'input' ? $this->addSingleStaff() : $this->addManyStaff();
        $this->showModalImportStaffs = false;

        $this->redirectRoute('access/company/{id}/staff-list', $this->company_id);
    }

    private function throwAlertError(string $title = '', string $message = '')
    {
        $this->dispatch('alert-error', title: $title, message: $message);
    }
}; ?>

<main class="p-5" x-data="{
    'showModalImportStaffs': @entangle('showModalImportStaffs'),
}">
    <hgroup class="relative flex w-full flex-col items-start pb-8 pt-4">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">Tambah Staff</h2>

        <nav class="mx-auto mt-8">
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
        </nav>
    </hgroup>

    <form
        x-data="{
            selectedImport: @entangle('selectedImport'),
        }"
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/30 backdrop-blur-md"
        wire:submit="addStaff"
        x-bind:class="{
            'hidden': ! showModalImportStaffs,
            'grid': showModalImportStaffs,
        }"
        x-show="showModalImportStaffs"
    >
        <fieldset
            class="w-full max-w-4xl space-y-8 rounded-[20px] bg-white p-10 shadow"
            x-on:click.away.debounce.1="showModalImportStaffs = false"
            wire:click.away="removeCurrentUpdatedDataHandler"
        >
            <hgroup class="flex w-full flex-row items-center justify-between">
                <h3 class="text-nowrap text-3xl font-bold">Import Data Peserta Baru</h3>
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
                                    x-bind:disabled="{{ count($this->extracted_data) }} === 0"
                                    x-bind:checked="
                                        {{ count($this->extracted_data) }}
                                            ? ! selectedImport.includes(false) ||
                                              (selectedImport.includes(true) && selectedImport.includes(false))
                                            : false
                                    "
                                    wire:input="updateImportedAll"
                                />
                                <x-icon-minus
                                    stroke-width="4"
                                    class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-blue-600 p-[2px] text-white peer-checked:block"
                                    x-bind:class="{ 'peer-checked:hidden': !selectedImport.includes(true) && selectedImport.includes(false) }"
                                />
                                <x-icon-check
                                    stroke-width="3"
                                    class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-blue-600 p-[2px] text-white peer-checked:block"
                                    x-bind:class="{ 'peer-checked:hidden': selectedImport.includes(false) }"
                                />
                            </label>
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-medium capitalize text-gray-500"
                        >
                            Nama
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-medium capitalize text-gray-500"
                        >
                            Email
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-medium capitalize text-gray-500"
                        >
                            Jabatan
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-medium capitalize text-gray-500"
                        >
                            Peran
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-medium capitalize text-gray-500"
                        >
                            Gender
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-center text-base font-medium capitalize text-gray-500"
                        >
                            Tanggal Lahir
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-center text-base font-medium capitalize text-gray-500"
                        >
                            Tempat Lahir
                        </th>
                    </tr>
                </thead>
                <tbody class="flex w-full flex-col">
                    @if ($this->extracted_data)
                        @foreach ($this->extracted_data as $key => $item)
                            <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                                <td class="mr-3.5">
                                    <label for="check-row-{{ $key }}" class="cursor-pointer">
                                        <input
                                            id="check-row-{{ $key }}"
                                            type="checkbox"
                                            class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                            x-bind:checked="selectedImport[{{ $key }}]"
                                            wire:change="updateImported({{ $key }})"
                                        />
                                    </label>
                                </td>
                                <td
                                    class="line-clamp-2 min-w-40 max-w-40 text-left text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item->name }}
                                </td>
                                <td
                                    class="line-clamp-2 min-w-40 max-w-40 text-left text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item->email }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item->occupation }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item->role }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item->gender }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-center text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item->birthdate }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-center text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item->birthplace }}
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
                                    class="line-clamp-2 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-left text-base font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-left text-base font-normal lowercase text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 rounded-full bg-slate-200 py-2.5 text-center text-base font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-center text-base font-normal capitalize text-gray-800"
                                ></td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>

            <menu class="space-x-5">
                <button
                    class="cursor-pointer rounded-xl bg-blue-ui px-4 py-3.5 text-base font-semibold text-white disabled:opacity-50"
                    type="submit"
                    x-bind:disabled="{{ ! count($this->extracted_data) }}"
                    wire:loading.attr="disabled"
                    wire:target="addStaff"
                >
                    Tambah Data Peserta
                </button>

                <button
                    class="cursor-pointer rounded-xl bg-transparent px-4 py-3.5 text-base font-semibold text-gray-500"
                    type="button"
                    x-on:click="showModalImportStaffs = false"
                >
                    Batal
                </button>
            </menu>
        </fieldset>
    </form>

    <article class="flex h-full w-full flex-col">
        <form wire:submit="addStaff" class="space-y-4">
            @if ($this->tabSelected === 'input')
                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="name" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="name" :value="__('Nama')" />
                        <x-forms.text-input
                            placeholder="Emilia Regar"
                            id="name"
                            class="mt-1 block w-full"
                            name="name"
                            required
                            autofocus
                            wire:model="form.name"
                        />
                    </label>

                    <label for="email" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="email" :value="__('Email')" />
                        <x-forms.text-input
                            placeholder="alamat@email.com"
                            id="email"
                            class="mt-1 block w-full"
                            name="email"
                            required
                            autofocus
                            wire:model="form.email"
                        />
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="position" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="position" :value="__('Jabatan')" />
                        <x-forms.text-input
                            placeholder="Pilih Jabatan"
                            id="position"
                            class="mt-1 block w-full"
                            name="position"
                            required
                            autofocus
                            wire:model="form.position"
                        />
                    </label>

                    <label for="role" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="role" :value="__('Peran')" />
                        <x-forms.text-input
                            placeholder="Pilih Peran"
                            id="role"
                            class="mt-1 block w-full"
                            name="role"
                            required
                            autofocus
                            wire:model="form.role"
                        />
                    </label>

                    <label for="level" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="level" :value="__('Jenjang')" />
                        <x-forms.text-input
                            placeholder="Pilih Akses"
                            id="level"
                            class="mt-1 block w-full"
                            name="level"
                            required
                            autofocus
                            wire:model="form.level"
                        />
                    </label>

                    <label for="major" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="major" :value="__('Jurusan')" />
                        <x-forms.text-input
                            placeholder="Pilih Akses"
                            id="major"
                            class="mt-1 block w-full"
                            name="major"
                            required
                            autofocus
                            wire:model="form.major"
                        />
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="gender" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="gender" :value="__('Jenis Kelamin')" />
                        <x-forms.text-input
                            placeholder="Pilih Jenis Kelamin"
                            id="gender"
                            class="mt-1 block w-full"
                            name="gender"
                            required
                            autofocus
                            wire:model="form.gender"
                        />
                    </label>

                    <label for="birthdate" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="birthdate" :value="__('Tanggal Lahir')" />
                        <x-forms.text-input
                            placeholder="10/10/2024"
                            id="birthdate"
                            class="mt-1 block w-full"
                            name="birthdate"
                            required
                            autofocus
                            wire:model="form.birthdate"
                        />
                    </label>

                    <label for="birthplace" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="birthplace" :value="__('Tempat Lahir')" />
                        <x-forms.text-input
                            placeholder="Masukan Tempat Lahir"
                            id="birthplace"
                            class="mt-1 block w-full"
                            name="birthplace"
                            required
                            autofocus
                            wire:model="form.birthplace"
                        />
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="province" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="province" :value="__('Propinsi')" />
                        <x-forms.text-input
                            placeholder="Jawa Barat"
                            id="province"
                            class="mt-1 block w-full"
                            name="province"
                            required
                            autofocus
                            wire:model="form.province"
                        />
                    </label>

                    <label for="city" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="city" :value="__('Kota')" />
                        <x-forms.text-input
                            placeholder="Depok"
                            id="city"
                            class="mt-1 block w-full"
                            name="city"
                            required
                            autofocus
                            wire:model="form.city"
                        />
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="address" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="address" :value="__('Alamat')" />
                        <x-forms.text-area
                            placeholder="Grand Depok Residence"
                            id="address"
                            class="mt-1 block w-full"
                            name="address"
                            required
                            autofocus
                            wire:model="form.address"
                            class="h-32"
                        />
                    </label>
                </fieldset>
            @else
                <fieldset class="flex w-full flex-col justify-between gap-x-5">
                    <label for="sheet-uploader" class="flex flex-1 flex-col gap-1">
                        <input
                            id="sheet-uploader"
                            type="file"
                            hidden
                            class="hidden"
                            accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                            wire:model="imported_data"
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
                                        Drop your files here or
                                        <span class="font-semibold text-blue-600">Browse</span>
                                    </p>
                                    <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </fieldset>
            @endif

            <fieldset class="!mt-8">
                <button
                    type="submit"
                    class="rounded-xl bg-blue-ui px-4 py-3.5 font-semibold text-white disabled:bg-gray-100 disabled:text-gray-300"
                >
                    Simpan Staff Baru
                </button>
                <button type="reset" class="px-4 py-3.5 font-semibold text-gray-500">Batal</button>
            </fieldset>
        </form>
    </article>
</main>

@script
    <script>
        $wire.on('alert-error', (event) => {
            window.alert(`${event.title}: \n${event.message}`);
        });
    </script>
@endscript
