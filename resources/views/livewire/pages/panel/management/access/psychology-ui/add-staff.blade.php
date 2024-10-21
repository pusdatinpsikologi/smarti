<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use App\DTO\Users\CreateUserRole;
use App\Livewire\Forms\Access\StaffFilling;
use App\Services\UserPermissionsService;
use Illuminate\Support\Facades\Session;
use Knackline\ExcelTo\ExcelTo;
use Livewire\Attributes\On;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $userPermissionsService;

    #[Locked]
    public string $company_id;

    public $tab;
    public $tabSelected;

    public $list_of_staff;
    public $list_of_available_roles;

    public StaffFilling $form;

    public $selectedImport = [];
    public $imported_data = null;
    public $extracted_data = [];
    public $showModalImportParticipants = false;

    public function boot(UserPermissionsService $userPermissionsService)
    {
        $this->userPermissionsService = $userPermissionsService;
    }

    public function mount($id)
    {
        $this->company_id = $id;

        $this->list_of_staff = $this->userPermissionsService->getListOfStaffInCompany($this->company_id);
        $this->list_of_available_roles = $this->userPermissionsService->getAllRoles();

        $this->initTab();
    }

    private function initTab()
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

        if (Session::get('add-staff-tab-selected')) {
            $this->tabSelected = Session::get('add-staff-tab-selected');
        } else {
            Session::put('add-staff-tab-selected');
            $this->tabSelected = $this->tab[0]->key;
        }
    }

    public function addSingleStaff()
    {
        // TODO: ganti sesuai inputan user, jangan lupa validasi email (harus unique)
        // kontrak payload
        $payload = new CreateUserRole(
            $this->form->name,
            $this->form->email,
            $this->form->occupation,
            $this->form->role,
            $this->form->gender,
            new DateTime($this->form->birthdate),
            $this->form->birthplace,
        );

        $this->userPermissionsService->setRoleToSingleStaff($this->company_id, $payload);
    }

    public function removeCurrentUpdatedDataHandler()
    {
        $this->imported_data = null;
        $this->participant_data = null;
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

        // TODO: ganti sesuai inputan user, jangan lupa validasi email (harus unique)
        // kontrak payload
        $payload = [
            // new CreateUserRole(
            //     'admin',
            //     'admin1@psycho.com',
            //     'CEO',
            //     'Admin',
            //     'pria',
            //     new DateTime('1990-01-01'),
            //     'Bandung',
            // ),
            // new CreateUserRole(
            //     'staff',
            //     'staff1@psycho.com',
            //     'Staff',
            //     'Admin',
            //     'wanita',
            //     new DateTime('1994-01-01'),
            //     'Jakarta',
            // ),
        ];

        foreach ($selected_data as $data) {
            array_push(
                $payload,
                new CreateUserRole(
                    $data->name,
                    $data->email,
                    $data->occupation,
                    $data->role,
                    $data->gender,
                    new DateTime($data->birthdate),
                    $data->birthplace,
                ),
            );
        }

        // dd($payload);

        $this->userPermissionsService->setRoleToManyStaff($this->company_id, $payload);
    }

    public function uploadXlsxDataHandler()
    {
        $this->imported_data = ExcelTo::json($this->imported_data->getRealPath());
    }

    public function postDataHandler()
    {
        // foreach ($selected_data as $data) {
        //     $this->participant_data = array_merge($this->participant_data, $data);

        //     if ($this->assignVoucherToUser()) {
        //         $data = array_merge($data, $this->participant_data);
        //         array_push($this->purchased_test->users, (object) $data);

        //         $this->saveAction();
        //         $this->clearInputForm();
        //         $this->setRenderedItems();
        //     } else {
        //         $this->throwAlertError('Failed to input new participant', 'No more voucher available');
        //     }
        // }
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
                $this->showModalImportParticipants = false;
                return;
        }

        // dd(json_decode($this->imported_data), $this->form);

        foreach (json_decode($this->imported_data) as $key => $data) {
            // $data = (array) $data;
            // $data = array_values($data);

            $staff = (object) [];

            /* $this->form->name */ $staff->name = $data->Nama ?? '';
            /* $this->form->email */ $staff->email = $data->Email ?? '';
            /* $this->form->occupation */ $staff->occupation = $data->Jabatan ?? '';
            /* $this->form->role */ $staff->role = $data->Peran ?? '';
            /* $this->form->level */ $staff->level = $data->Jenjang ?? '';
            /* $this->form->major */ $staff->major = $data->Jurusan ?? '';
            /* $this->form->gender */ $staff->gender = $data->{'Jenis Kelamin'} ?? '';
            /* $this->form->birthdate */ $staff->birthdate = $data->{'Tanggal Lahir'} ?? '';
            /* $this->form->birthplace */ $staff->birthplace = $data->{'Tempat Lahir'} ?? '';

            array_push($this->extracted_data, $staff);
        }

        $this->selectedImport = array_fill(0, count($this->extracted_data), false);
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
        Session::put('add-staff-tab-selected', $tab);
    }

    public function addStaff()
    {
        $this->tabSelected === 'input' ? $this->addSingleStaff() : $this->addManyStaff();
        $this->showModalImportParticipants = false;

        $this->redirectRoute('access');
    }

    private function throwAlertError(string $title = '', string $message = '')
    {
        $this->dispatch('alert-error', title: $title, message: $message);
    }

    private function clearForm()
    {
        $this->form->name = '';
        $this->form->email = '';
        $this->form->occupation = '';
        $this->form->role = '';
        $this->form->level = '';
        $this->form->major = '';
        $this->form->gender = '';
        $this->form->birthdate = '';
        $this->form->birthplace = '';
        $this->form->province = '';
        $this->form->city = '';
        $this->form->address = '';
    }
}; ?>

<main
    class="flex h-screen flex-col items-center"
    x-data="{
        'showModalImportParticipants': @entangle('showModalImportParticipants'),
    }"
>
    <form
        x-data="{
            selectedImport: @entangle('selectedImport'),
        }"
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/30 backdrop-blur-md"
        wire:submit="addStaff"
        x-bind:class="{
            'hidden': ! showModalImportParticipants,
            'grid': showModalImportParticipants,
        }"
        x-show="showModalImportParticipants"
    >
        <fieldset
            class="w-full max-w-4xl space-y-8 rounded-[20px] bg-white p-10 shadow"
            x-on:click.away.debounce.1="showModalImportParticipants = false"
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
                    x-on:click="showModalImportParticipants = false"
                >
                    Batal
                </button>
            </menu>
        </fieldset>
    </form>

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
                <h3 class="text-blue-ui">Psikologi UI</h3>
            </li>
        </menu>

        <h2 class="mt-2.5 font-quicksand text-3xl font-bold">Tambah Staff</h2>

        <nav class="mx-auto mt-8">
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
        </nav>
    </hgroup>

    <article class="flex w-full flex-col px-12 py-8">
        <form wire:submit="addStaff" class="space-y-4">
            @if ($this->tabSelected === 'input')
                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="name" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="name" :value="__('Nama')" />
                        <x-forms.text-input
                            placeholder="Masukan Nama Lengkap"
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
                    <label for="occupation" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="occupation" :value="__('Jabatan')" />
                        <x-forms.text-input
                            placeholder="Pilih Jabatan"
                            id="occupation"
                            class="mt-1 block w-full"
                            name="occupation"
                            required
                            autofocus
                            wire:model="form.occupation"
                        />
                    </label>

                    <label for="role" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="role" :value="__('Peran')" />
                        <select
                            wire:model="form.access"
                            class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                        >
                            <option value="" default class="text-gray-500">Pilih Peran</option>
                            @foreach ($list_of_available_roles as $key => $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </label>
                </fieldset>

                <fieldset class="flex w-full justify-between gap-x-5">
                    <label for="gender" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="gender" :value="__('Jenis Kelamin')" />
                        <select
                            wire:model="form.gender"
                            class="mt-1 block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-ui focus:ring-blue-ui disabled:pointer-events-none disabled:opacity-50"
                        >
                            <option value="" default class="text-gray-500">Pilih Jenis Kelamin</option>
                            <option value="pria">Pria</option>
                            <option value="wanita">Wanita</option>
                        </select>
                    </label>

                    <label for="birthdate" class="flex flex-1 flex-col gap-1">
                        <x-forms.input-label for="birthdate" :value="__('Tanggal Lahir')" />
                        <x-forms.text-input
                            placeholder="10/10/2024"
                            id="birthdate"
                            class="mt-1 block w-full"
                            name="birthdate"
                            type="date"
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
                            x-on:change="showModalImportParticipants = true"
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
