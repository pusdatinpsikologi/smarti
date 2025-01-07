<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use App\Imports\UsersImport;
use Illuminate\Support\Facades\Session;
use App\Livewire\Forms\ParticipantFilling;

use App\Services\DateService;
use App\Services\UserService;
use App\Services\VoucherService;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $userService;
    private $voucherService;
    private $dateService;

    public $file;

    #[Locked]
    public string $purchased_test_id;

    #[Url]
    public $page = '1';

    public $itemsPerPage = 5;

    public $availableStatus = [''];
    public $currentPage = 1;

    public $selectedImport = [];
    public $selectedItems = [];
    public $searchQuery = '';
    public $filterByStatus = '';
    public $showModalImportParticipants = false;
    public $showModalInputParticipants = false;

    public $filtered_items;
    public $rendered_items;

    public $purchased_test;

    public ParticipantFilling $form;

    public $breadcrumbs = [];

    public $participant_data = [];

    public $imported_data = null;

    public $extracted_data = [];

    public $participant_counter = 0;

    public function boot()
    {
        $this->voucherService = new VoucherService();
        $this->dateService = new DateService();
        $this->userService = new UserService();
    }

    public function mount($id)
    {
        $this->purchased_test_id = $id;

        $this->breadcrumbs = [
            (object) [
                'name' => 'Voucher',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Distribusi',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->purchased_test = $this->voucherService->getPurchasedTestByIdForCompanies(
            $this->purchased_test_id,
            $this->page,
            $this->itemsPerPage,
        );
    }

    public function addSelectedParticipant()
    {
        $selected_data = [];

        foreach ($this->extracted_data as $key => $data) {
            if ($this->selectedImport[$key]) {
                array_push($selected_data, $data);
            }
        }

        $this->participant_data = [];
        if (! empty($selected_data)) {
            foreach ($selected_data as $data) {
                array_push($this->participant_data, $data);
            }

            $this->showModalImportParticipants = false;
        }
    }

    public function rules()
    {
        return [
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
        ];
    }

    public function extractData()
    {
        $this->validateOnly('file');

        $userCollections = (new UsersImport())->toCollection($this->file);
        $this->users = collect($userCollections[0])
            ->skip(1)
            ->map(function ($item) {
                return (object) [
                    'name' => $item[0],
                    'email' => $item[1],
                    'gender' => $item[2],
                    'birthdate' => $item[3],
                    'voucher_code' => $this->purchased_test->voucher_code,
                    'voucher_status' => null,
                ];
            })
            ->all();

        $this->users = array_values($this->users);
        $this->users = array_map(function ($user) {
            $formatted_birthdate = PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($user->birthdate);
            $user->birthdate = $this->userService->getParticipantAge($formatted_birthdate);

            return $user;
        }, $this->users);

        $this->extracted_data = [];

        $this->extracted_data = $this->users;
        $this->selectedImport = array_fill(0, count($this->extracted_data), false);
    }

    public function selectAllParticipantByRowId()
    {
        $checkedAll = ! in_array(false, $this->selectedItems);

        if ($checkedAll) {
            $this->selectedItems = array_fill(0, count($this->rendered_items), false);
        } else {
            $this->selectedItems = array_fill(0, count($this->rendered_items), true);
        }
    }

    public function selectParticipantByRowId($row_data)
    {
        $this->selectedImport[$row_data] = ! $this->selectedImport[$row_data];
        $this->participant_counter = 0;

        if ($this->selectedImport[$row_data]) {
            $this->participant_counter = $row_data + 1;
        }

        if (! $this->selectedImport[$row_data]) {
            $this->participant_counter = $row_data - 1;
        }
    }

    public function deleteParticipant($list)
    {
    }

    public function addUser()
    {
        $this->addParticipantData();
        $this->showModalImportParticipants = false;
        $this->showModalInputParticipants = false;
    }

    private function addParticipantData()
    {
        $inputted_participant = $this->form->validated();
        $this->participant_data = array_merge($this->participant_data, $inputted_participant);
    }

    private function throwAlertError(string $title = '', string $message = '')
    {
        $this->dispatch('alert-error', title: $title, message: $message);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('vouchers', navigate: true);
    }
}; ?>

<section
    x-data="{
        'showModalImportParticipants': @entangle('showModalImportParticipants'),
        'showModalInputParticipants': @entangle('showModalInputParticipants'),
        'itemsPerPage': @entangle('itemsPerPage'),
        'searchQuery': @entangle('searchQuery'),
        'filterByStatus': @entangle('filterByStatus'),
        'currentPage': @entangle('currentPage'),
        'showDropdownItemsPerPage': false,
        'showDropdownFilterByStatus': false,
    }"
    class="grid grid-cols-12 gap-10 px-8 py-8"
    x-bind:class="{
        'max-h-screen overflow-hidden': showModalInputParticipants,
    }"
>
    <form
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/30"
        wire:submit="addUser"
        x-bind:class="{
            'hidden': ! showModalInputParticipants,
            'grid': showModalInputParticipants,
        }"
        x-show="showModalInputParticipants"
    >
        <fieldset
            class="w-full max-w-lg space-y-8 rounded-[20px] bg-white p-10 shadow"
            x-on:click.away="showModalInputParticipants = false"
        >
            <h4 class="text-3xl font-bold">Data Peserta Baru</h4>
            <menu class="grid grid-cols-2 gap-x-2.5 gap-y-8">
                <label for="full_name" class="col-span-2 space-y-2.5">
                    <h6 class="text-sm font-semibold">Nama Peserta</h6>
                    <input
                        id="full_name"
                        wire:model="form.full_name"
                        type="text"
                        placeholder="Agus Syafaat"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3.5 shadow-text-input"
                    />
                    <x-forms.input-error :messages="$errors->get('form.full_name')" class="mt-2" />
                </label>

                <label for="email_address" class="col-span-2 space-y-2.5">
                    <h6 class="text-sm font-semibold">Alamat Email</h6>
                    <input
                        id="email_address"
                        wire:model="form.email_address"
                        type="email"
                        placeholder="emilia@email.com"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3.5 shadow-text-input"
                    />
                    <x-forms.input-error :messages="$errors->get('form.email_address')" class="mt-2" />
                </label>
                <label for="birth_date" class="col-span-1 space-y-2.5">
                    <h6 class="text-sm font-semibold">Tanggal Lahir</h6>
                    <input
                        id="birth_date"
                        wire:model="form.birth_date"
                        type="date"
                        placeholder="01/01/2000"
                        class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3.5 shadow-text-input"
                    />
                    <x-forms.input-error :messages="$errors->get('form.birth_date')" class="mt-2" />
                </label>
                <label
                    for="gender_type"
                    x-data="{ showList: false, genderType: @entangle('form.gender_type') }"
                    class="relative col-span-1 space-y-2.5"
                >
                    <h6 class="text-sm font-semibold">Jenis Kelamin</h6>
                    <button
                        type="button"
                        x-on:click="showList = !showList"
                        class="inline-flex w-full items-center rounded-lg border border-gray-200 bg-white px-4 py-3.5 text-left text-gray-500 shadow-text-input"
                    >
                        <span
                            x-text="genderType || 'Tanpa Kelamin'"
                            x-bind:class="{ 'text-black': genderType }"
                        ></span>
                        <x-icon-chevron-down class="ml-auto text-black" />
                    </button>
                    <input id="gender_type" wire:model="form.gender_type" type="hidden" />
                    <x-forms.input-error :messages="$errors->get('form.gender_type')" class="mt-2" />
                    <ul
                        x-show="showList"
                        class="absolute top-20 z-20 w-full rounded-lg border bg-white shadow-text-input"
                    >
                        <li
                            class="cursor-pointer px-4 py-3.5 hover:bg-gray-100"
                            x-on:click="
                                genderType = 'Pria'
                                showList = false
                                document.getElementById('gender_type').value = 'Pria'
                                document.getElementById('gender_type').dispatchEvent(new Event('input'))
                            "
                        >
                            Pria
                        </li>
                        <li
                            class="cursor-pointer px-4 py-3.5 hover:bg-gray-100"
                            x-on:click="
                                genderType = 'Wanita'
                                showList = false
                                document.getElementById('gender_type').value = 'Wanita'
                                document.getElementById('gender_type').dispatchEvent(new Event('input'))
                            "
                        >
                            Wanita
                        </li>
                    </ul>
                </label>
            </menu>
            <button class="w-full rounded-xl bg-blue-ui py-3.5 text-base font-semibold text-white">
                Tambah Peserta
            </button>
        </fieldset>
    </form>

    <form
        x-data="{
            selectedImport: @entangle('selectedImport'),
        }"
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/30 backdrop-blur-md"
        wire:submit="addSelectedParticipant"
        x-bind:class="{
            'hidden': ! showModalImportParticipants,
            'grid': showModalImportParticipants,
        }"
        x-show="showModalImportParticipants"
    >
        <fieldset class="w-full max-w-4xl space-y-8 rounded-[20px] bg-white p-10 shadow">
            <hgroup class="flex w-full flex-row items-center justify-between">
                <h3 class="text-nowrap text-3xl font-bold">Import Data Peserta Baru</h3>
                <p
                    class="text-nowrap rounded-full border border-blue-ui px-2.5 py-1.5 text-xs font-medium text-blue-ui"
                >
                    Jumlah Peserta: {{ $this->participant_counter }}/{{ $this->purchased_test->total_voucher }}
                </p>
            </hgroup>

            <table class="flex w-full select-none flex-col">
                <thead class="flex w-full flex-col bg-[#D9ECFB] p-0">
                    <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                        <th class="p-0 text-left text-base font-medium capitalize text-gray-500">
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
                                    class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                    x-bind:class="{ 'peer-checked:hidden': !selectedImport.includes(true) && selectedImport.includes(false) }"
                                />
                                <x-icon-check
                                    stroke-width="3"
                                    class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                    x-bind:class="{ 'peer-checked:hidden': selectedImport.includes(false) }"
                                />
                            </label>
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-medium capitalize text-gray-500"
                        >
                            Nama Peserta
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-medium capitalize text-gray-500"
                        >
                            Email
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
                    </tr>
                </thead>
                <tbody class="flex w-full flex-col">
                    @if ($this->extracted_data)
                        @foreach ($this->extracted_data as $key => $item)
                            <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                                <td class="text-left">
                                    <label for="check-row-{{ $key }}" class="cursor-pointer pr-1">
                                        <input
                                            id="check-row-{{ $key }}"
                                            type="checkbox"
                                            class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                            x-bind:checked="selectedImport[{{ $key }}]"
                                            wire:change="selectParticipantByRowId({{ $key }})"
                                        />
                                    </label>
                                </td>
                                <td
                                    class="line-clamp-2 min-w-40 max-w-40 text-left text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item->name }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-normal lowercase text-gray-800"
                                >
                                    {{ $item->email }}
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
                    wire:target="addSelectedParticipant"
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

    <blockquote class="col-span-12">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            {{ $this->purchased_test->name }}
        </h2>

        <menu class="mt-6 flex items-start gap-x-16">
            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    Jadwal Tes
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between text-sm">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-calendar-check-2 />
                            {{ $this->dateService->getFormattedDates($purchased_test->start_date) }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-clock-5 />
                            {{ $this->dateService->getFormattedTimes($purchased_test->start_date, $purchased_test->end_date) }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-file-check-2 />
                            Kode Tes : {{ $this->purchased_test->code }}
                        </li>
                    </ul>
                    <x-badge class="px-2.5 py-1.5 text-xs" name="Shift {{ $purchased_test->shift }}" />
                </div>
            </li>

            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    Klien
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between text-sm">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-badge-check />
                            ID : {{ $this->purchased_test->company_id }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-badge-check />
                            {{ $this->purchased_test->company_name }}
                        </li>
                    </ul>
                </div>
            </li>
            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    Voucher
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between text-sm">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-calendar-clock />
                            Berlaku sampai :
                            {{ $this->dateService->getFormattedDates($purchased_test->end_date) }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-users />
                            {{ $this->purchased_test->total_voucher }}
                            Peserta
                        </li>
                    </ul>
                </div>
            </li>
        </menu>
    </blockquote>

    <hr class="col-span-12" />

    @if (empty($this->participant_data))
        <article class="col-span-12 mt-5 grid grid-cols-12 gap-x-4 px-8">
            <label
                for="new-participants-data-import"
                class="col-span-4 flex aspect-[80/72] cursor-pointer select-none flex-col items-center justify-center overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#E1EFFD_100%)] p-8 text-blue-ui drop-shadow-sm"
            >
                <input
                    id="new-participants-data-import"
                    type="file"
                    class="hidden"
                    accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                    wire:model="file"
                    wire:change.debounce.750="extractData"
                    x-on:change="showModalImportParticipants = true"
                />
                <x-icon-new-participants-data-import class="h-32 w-32" />
                <fieldset
                    class="transition-300 mt-11 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    Import Data Peserta baru
                </fieldset>
            </label>

            <button
                x-on:click="showModalInputParticipants = true"
                class="col-span-4 flex aspect-[80/72] cursor-pointer select-none flex-col items-center justify-center overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#E1EFFD_100%)] p-8 text-blue-ui drop-shadow-sm"
            >
                <x-icon-send-to-registered-user class="h-36 w-36" />
                <fieldset
                    class="transition-300 mt-8 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    Kirim ke Pengguna Terdaftar
                </fieldset>
            </button>

            <button
                x-on:click="showModalInputParticipants = true"
                class="col-span-4 flex aspect-[80/72] cursor-pointer select-none flex-col items-center justify-center overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#E1EFFD_100%)] p-8 text-blue-ui drop-shadow-sm"
            >
                <x-icon-new-participants-data-input class="h-32 w-32" />
                <fieldset
                    class="transition-300 mt-11 rounded-lg bg-blue-ui px-4 py-3.5 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    Input Data Peserta baru
                </fieldset>
            </button>

            <a
                href="/private/downloadable/template-upload-data-distribusi-voucher.xlsx"
                class="transition-300 col-span-4 mt-6 flex flex-row items-center justify-center gap-2 bg-transparent px-3 py-2.5 text-input/semi-bold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
                download="Template Upload Data - Distribusi Voucher"
            >
                <x-icon-download class="size-3.5" />
                <span>Download Template</span>
            </a>
        </article>
    @endif

    @if (! empty($this->participant_data))
        <article
            x-data="{
                selectedItems: @entangle('selectedItems'),
            }"
            class="col-span-12 flex flex-col gap-y-8"
        >
            <hgroup class="flex w-full flex-row items-center justify-between">
                <div class="flex flex-row items-center gap-x-2.5">
                    <label
                        for="search-items"
                        class="flex w-fit max-w-60 items-center gap-x-1 border-b border-gray-200 px-4 py-2.5 text-gray-500"
                    >
                        <x-icon-search class="h-3.5 w-3.5" />
                        <input
                            id="search-items"
                            type="search"
                            placeholder="{{ __('Cari') }}"
                            class="w-full border-none bg-transparent p-0 font-medium focus:border-none focus:outline-none focus:ring-0"
                            wire:model.live="searchQuery"
                            {{-- wire:input="setRenderedItems" --}}
                            x-on:input="currentPage = 1"
                        />
                    </label>

                    <label class="relative select-none rounded-lg border bg-white shadow-text-input">
                        <button
                            class="flex w-full items-center gap-x-2 px-4 py-2.5 text-gray-500"
                            x-on:click="showDropdownFilterByStatus = !showDropdownFilterByStatus"
                        >
                            <span class="text-base font-medium" x-text="filterByStatus || 'Semua'"></span>

                            <x-icon-chevrons-up-down class="h-4 w-4" />
                        </button>

                        <ul
                            class="absolute left-0 top-12 z-20 hidden w-fit min-w-full rounded-lg border bg-white"
                            x-bind:class="{
                                'hidden': ! showDropdownFilterByStatus,
                                'block': showDropdownFilterByStatus,
                            }"
                            x-on:click.away="showDropdownFilterByStatus = false"
                            x-show="showDropdownFilterByStatus"
                        >
                            @foreach ($this->availableStatus as $key => $item)
                                <li
                                    class="inline-flex w-full cursor-pointer items-center justify-between gap-x-2 text-nowrap px-4 py-3.5 text-gray-500 hover:bg-slate-100"
                                    x-on:click="filterByStatus = '{{ $item }}'"
                                    {{-- wire:click="setRenderedItems" --}}
                                    x-text="'{{ $item }}' || 'Semua'"
                                ></li>
                            @endforeach
                        </ul>
                    </label>
                </div>

                <div class="flex select-none flex-row items-center gap-x-2">
                    <label
                        for="new-participants-data-import"
                        class="transition-300 cursor-pointer rounded-xl bg-blue-ui px-4 py-[14px] text-sm font-semibold text-white hover:bg-[#1774BD]"
                    >
                        <input
                            id="new-participants-data-import"
                            type="file"
                            class="hidden"
                            accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                            wire:model="imported_data"
                            wire:change.debounce.750="extractData"
                            x-on:change="showModalImportParticipants = true"
                        />
                        {{ __('Tambah Peserta') }}
                    </label>
                </div>
            </hgroup>

            <table class="flex w-full select-none flex-col">
                <thead class="flex w-full flex-col bg-[#D9ECFB] p-0">
                    <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                        <th class="p-0 text-left text-base font-medium capitalize text-gray-500">
                            <label
                                for="check-all"
                                class="relative grid aspect-square cursor-pointer place-items-center overflow-hidden rounded border border-gray-200 bg-white"
                            >
                                <input
                                    id="check-all"
                                    type="checkbox"
                                    class="peer cursor-pointer appearance-none border-0"
                                    {{--
    x-bind:checked="
    ! selectedItems.includes(false) ||
    (selectedItems.includes(true) && selectedItems.includes(false))
    "
--}}
                                    wire:input="selectAllParticipantByRowId"
                                />
                                <x-icon-minus
                                    stroke-width="4"
                                    class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                    x-bind:class="{ 'peer-checked:hidden': !selectedItems.includes(true) && selectedItems.includes(false) }"
                                />
                                <x-icon-check
                                    stroke-width="3"
                                    class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-slightly-dark-blue-ui p-[2px] text-white peer-checked:block"
                                    x-bind:class="{ 'peer-checked:hidden': selectedItems.includes(false) }"
                                />
                            </label>
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-medium capitalize text-gray-500"
                        >
                            Nama Peserta
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-medium capitalize text-gray-500"
                        >
                            Email
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-medium capitalize text-gray-500"
                        >
                            Gender
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-medium capitalize text-gray-500"
                        >
                            Usia
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-center text-base font-medium capitalize text-gray-500"
                        >
                            Kode Voucher
                        </th>
                        <th
                            class="line-clamp-1 min-w-40 max-w-40 text-center text-base font-medium capitalize text-gray-500"
                        >
                            Status
                        </th>
                        <th
                            class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-medium capitalize text-gray-500"
                        >
                            Action
                        </th>
                    </tr>
                </thead>

                <tbody class="flex w-full flex-col">
                    @foreach ($this->participant_data as $key => $participant)
                        <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                            <td class="text-left">
                                <label for="check-row-{{ $key }}" class="cursor-pointer pr-1">
                                    <input
                                        id="check-row-{{ $key }}"
                                        type="checkbox"
                                        class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                        x-bind:checked="selectedItems[{{ $key }}]"
                                        wire:change="selectParticipantByRowId({{ $key }})"
                                    />
                                </label>
                            </td>
                            <td
                                class="line-clamp-2 min-w-40 max-w-40 text-left text-base font-normal capitalize text-gray-800"
                            >
                                {{ $participant->name ?: 'N/A' }}
                            </td>
                            <td
                                class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-normal lowercase text-gray-800"
                            >
                                {{ $participant->email ?: 'N/A' }}
                            </td>
                            <td
                                class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-normal capitalize text-gray-800"
                            >
                                {{ $participant->gender ?: 'N/A' }}
                            </td>
                            <td
                                class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-normal capitalize text-gray-800"
                            >
                                {{ $participant->birthdate ?: 'N/A' }}
                            </td>
                            <td
                                class="line-clamp-1 min-w-40 max-w-40 text-center text-base font-normal capitalize text-gray-800"
                            >
                                {{ $participant->voucher_code ?: 'N/A' }}
                            </td>
                            <td class="line-clamp-1 min-w-40 max-w-40 text-center">
                                {{ $participant->voucher_status === null ? 'Aktif' : $participant->voucher_status }}
                            </td>
                            <td class="line-clamp-1 min-w-24 max-w-24 text-center">
                                <x-icon-pencil-line class="mx-auto text-blue-ui" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <fieldset class="flex flex-row items-center gap-x-3">
                <button
                    class="transition-300 rounded-xl bg-[#DBEAFE] px-4 py-3.5 text-base font-semibold text-blue-800 hover:bg-[#A3C3F3]"
                >
                    Kirim Undangan tes
                </button>

                <button
                    class="transition-300 grid aspect-square place-items-center rounded-xl border border-red-500 bg-transparent p-4 text-red-500 hover:bg-red-200"
                    {{-- wire:click="deleteParticipant({{ json_encode(array_map(null, array_map(fn ($item) => $item->id, $this->rendered_items), $this->selectedItems)) }})" --}}
                >
                    <x-icon-trash-2 class="h-5 w-5 text-medium-red" />
                </button>
            </fieldset>
        </article>
    @else
    @endif
</section>

@script
    <script>
        $wire.on('alert-error', (event) => {
            window.alert(`${event.title}: \n${event.message}`);
        });
    </script>
@endscript
