<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Livewire\Forms\ParticipantFilling;

use App\Services\VoucherService;
use Knackline\ExcelTo\ExcelTo;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $voucherService;

    #[Locked]
    public string $purchased_test_id;
    public $availableStatus = [''];
    public $currentPage = 1;

    public $selectedItems = [];
    public $checkedAll = false;
    public $checkedSome = false;
    public $searchQuery = '';
    public $itemsPerPage = 1;
    public $filterByStatus = '';
    public $showModalImportParticipants = false;
    public $showModalInputParticipants = false;

    public $filtered_items;
    public $rendered_items;

    public $purchased_test;

    public ParticipantFilling $form;

    public $participant_data = [
        'id' => '',
        'full_name' => '',
        'email_address' => '',
        'gender_type' => '',
        'birth_date' => '',
        'age' => '',
        'voucher_id' => '',
        'voucher_code' => '',
        'voucher_status' => '',
    ];

    public $imported_data = null;

    public $extracted_data = [];

    public function boot()
    {
        $this->voucherService = new VoucherService();
    }

    public function mount($id)
    {
        $this->purchased_test_id = $id;

        $this->purchased_test =
            Session::get('purchasedTest') ??
            $this->voucherService->getVoucherDetailByPurchasedTest(
                $this->purchased_test_id,
            );

        $this->createAvailableStatus();
        $this->setRenderedItems();
    }

    public function backToPreviousPage()
    {
        $this->redirectRoute('vouchers', navigate: true);
    }

    public function removeCurrentUpdatedDataHandler()
    {
        $this->imported_data = null;
        $this->participant_data = null;
    }

    public function uploadXlsxDataHandler()
    {
        $this->imported_data = ExcelTo::json(
            $this->imported_data->getRealPath(),
        );
    }

    public function postDataHandler()
    {
        foreach ($this->extracted_data as $data) {
            $this->participant_data = array_merge(
                $this->participant_data,
                $data,
            );

            if ($this->assignVoucherToUser()) {
                $data = array_merge($data, $this->participant_data);
                array_push($this->purchased_test->users, (object) $data);

                // $this->saveAction();
                $this->clearInputForm();
                $this->setRenderedItems();
            } else {
                $this->throwAlertError(
                    'Failed to input new participant',
                    'No more voucher available',
                );
            }
        }
    }

    public function extractData()
    {
        $this->extracted_data = [];

        switch (
            pathinfo($this->imported_data->getRealPath(), PATHINFO_EXTENSION)
        ) {
            case 'xlsx':
                $this->uploadXlsxDataHandler();
                break;
            default:
                $this->throwAlertError(
                    'Failed to import data:',
                    'File type not allowed. Allowed File Type: xlsx',
                );
                $this->showModalImportParticipants = false;
                return;
        }

        // $inputted_participant = $this->form->validated();
        // $this->participant_data = array_merge(
        // $this->participant_data,
        // $inputted_participant,
        // );

        // if ($this->participant_data['birth_date'] !== '') {
        //     $user_birth_date = DateTime::createFromFormat(
        //         'Y-m-d',
        //         $this->participant_data['birth_date'],
        //     );

        //     $this->participant_data['age'] = (new DateTime())->diff(
        //         $user_birth_date,
        //     )->y;
        // }

        // if ($this->assignVoucherToUser()) {
        //     array_push(
        //         $this->purchased_test->users,
        //         (object) $this->participant_data,
        //     );

        //     $this->saveAction();
        //     $this->clearInputForm();
        //     $this->setRenderedItems();
        // } else {
        //     $this->throwAlertError(
        //         'Failed to input new participant',
        //         'No more voucher available',
        //     );
        // }

        foreach (json_decode($this->imported_data) as $key => $data) {
            $data = (array) $data;
            $data = array_values($data);

            $this->participant_data['full_name'] = $data[0];
            $this->participant_data['email_address'] = $data[1];
            $this->participant_data['gender_type'] = $data[2];
            $this->participant_data['birth_date'] = str_replace(
                '/',
                '-',
                $data[3],
            );

            $this->addUserAge('d-m-Y');

            array_push($this->extracted_data, $this->participant_data);

            // if ($this->assignVoucherToUser()) {
            //     array_push(
            //         $this->purchased_test->users,
            //         (object) $this->participant_data,
            //     );

            //     $this->saveAction();
            //     $this->clearInputForm();
            //     $this->setRenderedItems();
            // } else {
            //     $this->throwAlertError(
            //         'Failed to input new participant',
            //         'No more voucher available',
            //     );
            // }

            // $key === 2 && dd($this->participant_data);
        }
    }

    public function createAvailableStatus()
    {
        $availableStatus = [];
        foreach ($this->purchased_test->vouchers as $key => $voucher) {
            if (
                $voucher->status &&
                ! in_array($voucher->status, $availableStatus)
            ) {
                array_push($availableStatus, $voucher->status);
            }
        }

        $this->availableStatus = array_merge(
            $this->availableStatus,
            $availableStatus,
        );
    }

    public function updateSelected($id)
    {
        $this->selectedItems[$id] = ! $this->selectedItems[$id];
        $this->checkedAll = ! in_array(false, $this->selectedItems);
        $this->checkedSome =
            in_array(true, $this->selectedItems) &&
            in_array(false, $this->selectedItems);
    }

    public function findObjectById($array, $id)
    {
        $filteredArray = array_filter($array, function ($object) use ($id) {
            if ($object->user) {
                return $object->user->id === $id;
            }
        });

        return ! empty($filteredArray) ? array_shift($filteredArray) : null;
    }

    public function deleteUser($list)
    {
        $deletedId = [];
        foreach ($list as $item) {
            if ($item[1]) {
                array_push($deletedId, $item[0]);
            }
        }
        foreach ($deletedId as $id) {
            $selected_voucher = $this->findObjectById(
                $this->purchased_test->vouchers,
                $id,
            );
            if ($selected_voucher) {
                $this->findObjectById(
                    $this->purchased_test->vouchers,
                    $id,
                )->user = null;
                $this->saveAction();
            }
            $this->purchased_test->users = array_filter(
                $this->purchased_test->users,
                function ($user) use ($id) {
                    return $user->id !== $id;
                },
            );
        }

        $this->createAvailableStatus();
        $this->setRenderedItems();
    }

    public function addUser()
    {
        $this->addParticipantData();
        $this->addUserAge();
        $this->showModalImportParticipants = false;
        $this->showModalInputParticipants = false;

        dd($this->participant_data);

        if ($this->assignVoucherToUser()) {
            array_push(
                $this->purchased_test->users,
                (object) $this->participant_data,
            );

            $this->saveAction();
            $this->clearInputForm();
            $this->setRenderedItems();
        } else {
            $this->throwAlertError(
                'Failed to input new participant',
                'No more voucher available',
            );
        }
    }

    private function addParticipantData()
    {
        $inputted_participant = $this->form->validated();
        $this->participant_data = array_merge(
            $this->participant_data,
            $inputted_participant,
        );
    }

    public function setRenderedItems()
    {
        $this->filtered_items = array_filter(
            $this->purchased_test->users,
            function ($user) {
                $should_filter = $this->filterByStatus !== '';
                $matching_status =
                    $user->voucher_status === $this->filterByStatus;
                $matching_search = str_contains(
                    strtolower($user->full_name),
                    strtolower($this->searchQuery),
                );

                if ($should_filter) {
                    return $matching_status && $matching_search;
                } else {
                    return $matching_search;
                }
            },
        );

        $this->rendered_items = array_slice(
            $this->filtered_items,
            ($this->currentPage - 1) * $this->itemsPerPage,
            $this->itemsPerPage,
        );

        $this->setSelectedItems();
    }

    private function setSelectedItems()
    {
        $this->selectedItems = array_fill(
            0,
            count($this->rendered_items),
            false,
        );
        $this->checkedAll = false;
        $this->checkedSome = false;
    }

    private function addUserAge(string $format = 'Y-m-d')
    {
        if ($this->participant_data['birth_date'] !== '') {
            $user_birth_date = DateTime::createFromFormat(
                $format,
                $this->participant_data['birth_date'],
            );

            $this->participant_data['age'] = (new DateTime())->diff(
                $user_birth_date,
            )->y;
        }
    }

    private function getFirstUnusedVoucher($vouchers)
    {
        foreach ($vouchers as $voucher) {
            if ($voucher->user === null) {
                return $voucher;
            }
        }
        return null;
    }

    private function assignVoucherToUser()
    {
        $voucher = $this->getFirstUnusedVoucher(
            $this->purchased_test->vouchers,
        );

        if ($voucher) {
            $this->participant_data['id'] = uniqid();
            $this->participant_data['voucher_id'] = $voucher->id;
            $this->participant_data['voucher_code'] = $voucher->code;
            $this->participant_data['voucher_status'] = $voucher->status;

            $voucher->user = (object) $this->participant_data;

            return true;
        }
    }

    private function saveAction()
    {
        Session::put('purchasedTest', $this->purchased_test);
    }

    private function clearInputForm()
    {
        $this->participant_data = [
            'id' => '',
            'full_name' => '',
            'email_address' => '',
            'gender_type' => '',
            'birth_date' => '',
            'age' => '',
            'voucher_id' => '',
            'voucher_code' => '',
            'voucher_status' => '',
        ];

        $this->form->clearInputFilling();
    }

    private function throwAlertError(string $title = '', string $message = '')
    {
        $this->dispatch('alert-error', title: $title, message: $message);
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
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/30 backdrop-blur-md"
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
                    <x-input-error
                        :messages="$errors->get('form.full_name')"
                        class="mt-2"
                    />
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
                    <x-input-error
                        :messages="$errors->get('form.email_address')"
                        class="mt-2"
                    />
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
                    <x-input-error
                        :messages="$errors->get('form.birth_date')"
                        class="mt-2"
                    />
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
                    <input
                        id="gender_type"
                        wire:model="form.gender_type"
                        type="hidden"
                    />
                    <x-input-error
                        :messages="$errors->get('form.gender_type')"
                        class="mt-2"
                    />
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
            <button
                class="w-full rounded-xl bg-blue-ui py-3.5 text-base font-semibold text-white"
            >
                Tambah Peserta
            </button>
        </fieldset>
    </form>

    <form
        class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/30 backdrop-blur-md"
        wire:submit=""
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
                <h3 class="text-nowrap text-3xl font-bold">
                    Import Data Peserta Baru
                </h3>
                <p
                    class="text-nowrap rounded-full border border-blue-ui px-2.5 py-1.5 text-xs font-medium text-blue-ui"
                >
                    Jumlah Peserta:
                    0/{{ count($this->purchased_test->vouchers) }}
                </p>
            </hgroup>

            <table class="flex w-full select-none flex-col">
                <thead class="flex w-full flex-col bg-[#D9ECFB] p-0">
                    <tr
                        class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white"
                    >
                        <th
                            class="p-0 text-left text-base font-medium capitalize text-gray-500"
                        >
                            <label
                                for="check-all"
                                class="relative grid aspect-square cursor-pointer place-items-center overflow-hidden rounded border border-gray-200 bg-white"
                            >
                                <input
                                    id="check-all"
                                    type="checkbox"
                                    class="peer invisible cursor-pointer appearance-none border-0"
                                />
                                <x-icon-minus
                                    stroke-width="4"
                                    class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-blue-600 p-[2px] text-white peer-checked:block"
                                />
                                <x-icon-check
                                    stroke-width="3"
                                    class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-blue-600 p-[2px] text-white peer-checked:block"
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
                            <tr
                                class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white"
                            >
                                <td class="text-left">
                                    <label
                                        for="check-row-{{ $key }}"
                                        class="cursor-pointer pr-1"
                                    >
                                        <input
                                            id="check-row-{{ $key }}"
                                            type="checkbox"
                                            class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                        />
                                    </label>
                                </td>
                                <td
                                    class="line-clamp-2 min-w-40 max-w-40 text-left text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item['full_name'] }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-normal lowercase text-gray-800"
                                >
                                    {{ $item['email_address'] }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item['gender_type'] }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-center text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $item['birth_date'] }}
                                </td>
                            </tr>
                        @endforeach
                    @else
                        @foreach (range(1, 4) as $key => $item)
                            <tr
                                class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white"
                            >
                                <td class="text-left">
                                    <label
                                        for="check-row-{{ $key }}"
                                        class="cursor-pointer pr-1"
                                    >
                                        <input
                                            id="check-row-{{ $key }}"
                                            type="checkbox"
                                            class="cursor-pointer rounded border-gray-200 focus:ring-0"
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
                    wire:click.debounce.1="postDataHandler"
                    x-on:click="showModalImportParticipants = false"
                    class="cursor-pointer rounded-xl bg-blue-ui px-4 py-3.5 text-base font-semibold text-white"
                >
                    Tambah Data Peserta
                </button>

                <button
                    class="cursor-pointer rounded-xl bg-transparent px-4 py-3.5 text-base font-semibold text-gray-500"
                >
                    Batal
                </button>
            </menu>
        </fieldset>
    </form>

    <blockquote class="col-span-12">
        <hgroup class="inline-flex items-center gap-x-4">
            <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
                <x-icon-clipboard />
                <span
                    class="cursor-pointer text-sm font-medium"
                    wire:click="backToPreviousPage"
                >
                    {{ __('Voucher') }}
                </span>
            </div>
            <x-icon-chevron-right />
            <span class="text-sm font-semibold text-black-ui">
                {{ __('Distribusi') }}
            </span>
        </hgroup>

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            {{ $this->purchased_test->name }}
        </h2>

        <menu class="mt-6 flex items-start gap-x-16">
            <li class="flex-1 space-y-4">
                <h6
                    class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800"
                >
                    Jadwal Tes
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-calendar-check-2 />
                            {{ $this->purchased_test->start_date }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-clock-5 />
                            {{ $this->purchased_test->schedule }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-file-check-2 />
                            Kode Tes : {{ $this->purchased_test->code }}
                        </li>
                    </ul>
                    <span
                        class="text-nowrap rounded-full border border-badge-outline-blue px-2.5 py-1.5 text-xs font-medium text-badge-blue"
                    >
                        {{ $this->purchased_test->shift }}
                    </span>
                </div>
            </li>
            <li class="flex-1 space-y-4">
                <h6
                    class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800"
                >
                    Klien
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-calendar-check-2 />
                            ID : {{ $this->purchased_test->company_id }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-clock-5 />
                            PT. {{ $this->purchased_test->company_name }}
                        </li>
                    </ul>
                </div>
            </li>
            <li class="flex-1 space-y-4">
                <h6
                    class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800"
                >
                    Voucher
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-calendar-clock />
                            Berlaku sampai :
                            {{ $this->purchased_test->end_date ?? '30 Agustus 2024' }}
                        </li>
                        <li class="flex items-center gap-x-2 text-blue-ui">
                            <x-icon-users />
                            {{ count($this->rendered_items) }}/{{ count($this->purchased_test->vouchers) }}
                            Peserta
                        </li>
                    </ul>
                </div>
            </li>
        </menu>
    </blockquote>

    <hr class="col-span-12" />

    @if ($this->purchased_test->users)
        <article
            x-data="{
                defaults: Array.from({ length: {{ count($this->rendered_items) }} }).map(
                    (_, index) => false,
                ),
                selected: @entangle('selectedItems'),
                // selected: Array.from({ length: {{ count($this->rendered_items) }} }).map(
                //     (_, index) => false,
                // ),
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
                            wire:input="setRenderedItems"
                            x-on:input="currentPage = 1"
                        />
                    </label>

                    <label
                        class="relative w-20 select-none rounded-lg border bg-white shadow-text-input"
                    >
                        <button
                            class="flex w-full items-center justify-between gap-x-2 px-4 py-2.5 text-gray-500"
                            x-on:click="showDropdownItemsPerPage = !showDropdownItemsPerPage"
                        >
                            <span
                                class="textgr text-base font-medium"
                                x-text="itemsPerPage"
                            ></span>

                            <x-icon-chevrons-up-down class="h-4 w-4" />
                        </button>

                        <ul
                            class="absolute left-0 top-12 z-20 hidden w-fit min-w-full rounded-lg border bg-white"
                            x-bind:class="{
                                'hidden': ! showDropdownItemsPerPage,
                                'block': showDropdownItemsPerPage,
                            }"
                            x-on:click.away="showDropdownItemsPerPage = false"
                            x-show="showDropdownItemsPerPage"
                        >
                            @foreach (array_fill(0, 5, null) as $key => $item)
                                <li
                                    class="inline-flex w-full cursor-pointer items-center justify-between gap-x-2 px-4 py-3.5 text-gray-500 hover:bg-slate-100"
                                    x-on:click="
                                        itemsPerPage = {{ ($key + 1) * 1 }}
                                        currentPage =
                                            currentPage > {{ ceil(count($this->filtered_items) / (($key + 1) * 1)) }}
                                                ? {{ ceil(count($this->filtered_items) / (($key + 1) * 1)) }}
                                                : currentPage
                                    "
                                    wire:click.debounce.1="setRenderedItems"
                                >
                                    {{ ($key + 1) * 1 }}
                                    <x-icon-check
                                        x-bind:hidden="itemsPerPage !== {{ ($key + 1) * 1 }}"
                                    />
                                </li>
                            @endforeach
                        </ul>
                    </label>

                    <label
                        class="relative select-none rounded-lg border bg-white shadow-text-input"
                    >
                        <button
                            class="flex w-full items-center gap-x-2 px-4 py-2.5 text-gray-500"
                            x-on:click="showDropdownFilterByStatus = !showDropdownFilterByStatus"
                        >
                            <span
                                class="textgr text-base font-medium"
                                x-text="filterByStatus || 'Semua'"
                            ></span>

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
                                    wire:click="setRenderedItems"
                                    x-text="'{{ $item }}' || 'Semua'"
                                ></li>
                            @endforeach
                        </ul>
                    </label>
                </div>

                <div class="flex select-none flex-row items-center gap-x-2">
                    <label
                        for="new-participants-data-import"
                        class="cursor-pointer rounded-xl bg-blue-ui px-4 py-3.5 text-base font-semibold text-white"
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
                        Import Data Peserta baru
                    </label>
                    <button
                        x-on:click="showModalInputParticipants = true"
                        class="cursor-pointer rounded-xl bg-yellow-ui px-4 py-3.5 text-base font-semibold text-[#483E00]"
                    >
                        Input Data Peserta baru
                    </button>
                </div>
            </hgroup>

            @if ($this->rendered_items)
                <table
                    x-data="{
                        checkAll: @entangle('checkedAll'),
                        checkSome: @entangle('checkedSome'),
                    }"
                    class="flex w-full select-none flex-col"
                >
                    <thead class="flex w-full flex-col bg-[#D9ECFB] p-0">
                        <tr
                            class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white"
                        >
                            <th
                                class="p-0 text-left text-base font-medium capitalize text-gray-500"
                            >
                                <label
                                    for="check-all"
                                    class="relative grid aspect-square cursor-pointer place-items-center overflow-hidden rounded border border-gray-200 bg-white"
                                >
                                    <input
                                        id="check-all"
                                        type="checkbox"
                                        class="peer invisible cursor-pointer appearance-none border-0"
                                        x-on:change="
                                            if (checkAll) {
                                                selected = Array.from({ length: {{ count($this->rendered_items) }} }).map(
                                                    (_, index) => false,
                                                )
                                            } else {
                                                selected = Array.from({ length: {{ count($this->rendered_items) }} }).map(
                                                    (_, index) => true,
                                                )
                                            }
                                            checkAll = ! selected.includes(false)
                                            checkSome = selected.includes(true) && selected.includes(false)
                                        "
                                        x-bind:checked="checkAll || checkSome"
                                    />
                                    <x-icon-minus
                                        stroke-width="4"
                                        class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-blue-600 p-[2px] text-white peer-checked:block"
                                        x-bind:class="{
                                        'peer-checked:hidden': !checkSome
                                    }"
                                    />
                                    <x-icon-check
                                        stroke-width="3"
                                        class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-blue-600 p-[2px] text-white peer-checked:block"
                                        x-bind:class="{
                                        'peer-checked:hidden': !checkAll
                                    }"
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
                        @foreach ($this->rendered_items as $key => $user)
                            <tr
                                class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white"
                            >
                                <td class="text-left">
                                    <label
                                        for="check-row-{{ $key }}"
                                        class="cursor-pointer pr-1"
                                    >
                                        <input
                                            id="check-row-{{ $key }}"
                                            type="checkbox"
                                            class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                            x-bind:checked="selected[{{ $key }}]"
                                            x-on:change="
                                                // selected[{{ $key }}] = ! selected[{{ $key }}]
                                                // checkAll = ! selected.includes(false)
                                                // checkSome = selected.includes(true) && selected.includes(false)
                                            "
                                            wire:change="updateSelected({{ $key }})"
                                        />
                                    </label>
                                </td>
                                <td
                                    class="line-clamp-2 min-w-40 max-w-40 text-left text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $user->full_name ?: 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-normal lowercase text-gray-800"
                                >
                                    {{ $user->email_address ?: 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-normal capitalize text-gray-800"
                                >
                                    {{ substr($user->gender_type, 0, 1) ?: 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $user->age ?: 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-center text-base font-normal capitalize text-gray-800"
                                >
                                    {{ $user->voucher_code ?: 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 text-center"
                                >
                                    {{ $user->voucher_status ?: 'N/A' }}
                                </td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 text-center"
                                >
                                    <x-icon-pencil-line class="mx-auto" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="w-full text-center">
                    data not found with current specified filter
                </div>
            @endif

            <fieldset class="flex flex-row items-center gap-x-3">
                <button
                    class="rounded-xl bg-[#DBEAFE] px-4 py-3.5 text-base font-semibold text-blue-800"
                >
                    Kirim Undangan tes
                </button>

                <button
                    class="grid aspect-square place-items-center rounded-xl border border-red-500 bg-transparent p-4 text-red-500"
                    wire:click="deleteUser({{ json_encode(array_map(null, array_map(fn ($item) => $item->id, $this->rendered_items), $this->selectedItems)) }})"
                >
                    <x-icon-trash-2 class="h-5 w-5" />
                </button>
            </fieldset>

            <menu
                class="flex w-full select-none flex-row items-center justify-center gap-x-2.5 font-medium"
            >
                <li class="flex items-center">
                    <button
                        class="cursor-pointer p-1 disabled:opacity-50"
                        x-on:click="currentPage = 1"
                        x-bind:disabled="currentPage <= 1"
                        wire:click.debounce.1="setRenderedItems"
                    >
                        <x-icon-chevrons-left />
                    </button>
                    <button
                        class="cursor-pointer p-1 hover:underline disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:no-underline"
                        x-on:click="
                            currentPage--
                        "
                        x-bind:disabled="currentPage <= 1"
                        wire:click="setRenderedItems"
                    >
                        Previous
                    </button>
                </li>

                @if (ceil(count($this->filtered_items) / $this->itemsPerPage) >= 5)
                    <li
                        class="grid h-10 w-10 cursor-pointer place-items-center rounded-full border border-transparent"
                        x-on:click="currentPage = 1"
                        wire:click="setRenderedItems"
                        x-bind:class="{
                            'bg-blue-500 text-white': currentPage === 1,
                        }"
                    >
                        1
                    </li>

                    <li
                        class="grid h-10 w-10 cursor-pointer place-items-center rounded-full border border-transparent"
                        x-on:click="
                            () => {
                                if (currentPage <= 2) {
                                    currentPage = 2
                                }
                            }
                        "
                        wire:click="setRenderedItems"
                        x-bind:class="{
                            'bg-blue-500 text-white': currentPage === 2,
                        }"
                    >
                        <span x-text="currentPage > 2 ? '•••' : '2'"></span>
                    </li>

                    <li
                        class="grid h-10 w-10 cursor-pointer place-items-center rounded-full border border-transparent"
                        x-on:click="currentPage = 3"
                        wire:click="setRenderedItems"
                        x-bind:class="{
                            'hidden': currentPage > 2,
                        }"
                    >
                        3
                    </li>

                    @foreach (range(1, ceil(count($this->filtered_items) / $this->itemsPerPage)) as $key => $number)
                        <li
                            class="grid h-10 w-10 cursor-pointer place-items-center rounded-full border border-transparent"
                            x-on:click="currentPage = {{ $number }}"
                            wire:click="setRenderedItems"
                            x-bind:class="{
                                'bg-blue-500 text-white': currentPage === {{ $number }},
                                'hidden':
                                    {{ $number }} > currentPage ||
                                    {{ $number }} < currentPage ||
                                    currentPage < 3 ||
                                    currentPage >
                                        {{ ceil(count($this->filtered_items) / $this->itemsPerPage) - 2 }},
                            }"
                        >
                            {{ $number }}
                        </li>
                    @endforeach

                    <li
                        class="grid h-10 w-10 cursor-pointer place-items-center rounded-full border border-transparent"
                        x-on:click="
                            currentPage =
                                {{ ceil(count($this->filtered_items) / $this->itemsPerPage) - 2 }}
                        "
                        wire:click="setRenderedItems"
                        x-bind:class="{
                            'hidden':
                                currentPage <
                                {{ ceil(count($this->filtered_items) / $this->itemsPerPage) - 1 }},
                        }"
                    >
                        {{ ceil(count($this->filtered_items) / $this->itemsPerPage) - 2 }}
                    </li>

                    <li
                        class="grid h-10 w-10 cursor-pointer place-items-center rounded-full border border-transparent"
                        x-on:click="
                            () => {
                                if (
                                    currentPage >=
                                    {{ ceil(count($this->filtered_items) / $this->itemsPerPage) - 2 }}
                                ) {
                                    currentPage =
                                        {{ ceil(count($this->filtered_items) / $this->itemsPerPage) - 1 }}
                                }
                            }
                        "
                        wire:click="setRenderedItems"
                        x-bind:class="{
                            'bg-blue-500 text-white':
                                currentPage ===
                                {{ ceil(count($this->filtered_items) / $this->itemsPerPage) - 1 }},
                        }"
                    >
                        {{ $this->currentPage < ceil(count($this->filtered_items) / $this->itemsPerPage) - 2 ? '•••' : ceil(count($this->filtered_items) / $this->itemsPerPage) - 1 }}
                    </li>

                    <li
                        class="grid h-10 w-10 cursor-pointer place-items-center rounded-full border border-transparent"
                        x-on:click="currentPage = {{ ceil(count($this->filtered_items) / $this->itemsPerPage) }}"
                        wire:click="setRenderedItems"
                        x-bind:class="{
                            'bg-blue-500 text-white':
                                currentPage ===
                                {{ ceil(count($this->filtered_items) / $this->itemsPerPage) }},
                        }"
                    >
                        {{ ceil(count($this->filtered_items) / $this->itemsPerPage) }}
                    </li>
                @else
                    @foreach (range(1, ceil(count($this->filtered_items) / $this->itemsPerPage)) as $key => $number)
                        <li
                            class="grid h-10 w-10 cursor-pointer place-items-center rounded-full border border-transparent"
                            x-on:click="currentPage = {{ $number }}"
                            wire:click="setRenderedItems"
                            x-bind:class="{
                                'bg-blue-500 text-white': currentPage === {{ $number }},
                            }"
                        >
                            {{ $number }}
                        </li>
                    @endforeach
                @endif

                <li class="flex items-center">
                    <button
                        class="cursor-pointer p-1 hover:underline disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:no-underline"
                        x-on:click="
                            currentPage++
                        "
                        x-bind:disabled="itemsPerPage * currentPage >= {{ count($this->filtered_items) }}"
                        wire:click="setRenderedItems"
                    >
                        Next
                    </button>
                    <button
                        class="cursor-pointer p-1 disabled:opacity-50"
                        x-on:click="currentPage = {{ ceil(count($this->filtered_items) / $this->itemsPerPage) }}"
                        x-bind:disabled="currentPage >= {{ ceil(count($this->filtered_items) / $this->itemsPerPage) }}"
                        wire:click.debounce.1="setRenderedItems"
                    >
                        <x-icon-chevrons-right />
                    </button>
                </li>
            </menu>
        </article>
    @else
        <article class="col-span-12 flex items-center justify-center gap-x-11">
            <form
                class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/30 backdrop-blur-md"
                wire:submit=""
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
                    <hgroup
                        class="flex w-full flex-row items-center justify-between"
                    >
                        <h3 class="text-nowrap text-3xl font-bold">
                            Import Data Peserta Baru
                        </h3>
                        <p
                            class="text-nowrap rounded-full border border-blue-ui px-2.5 py-1.5 text-xs font-medium text-blue-ui"
                        >
                            Jumlah Peserta:
                            0/{{ count($this->purchased_test->vouchers) }}
                        </p>
                    </hgroup>

                    <table class="flex w-full select-none flex-col">
                        <thead class="flex w-full flex-col bg-[#D9ECFB] p-0">
                            <tr
                                class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white"
                            >
                                <th
                                    class="p-0 text-left text-base font-medium capitalize text-gray-500"
                                >
                                    <label
                                        for="check-all"
                                        class="relative grid aspect-square cursor-pointer place-items-center overflow-hidden rounded border border-gray-200 bg-white"
                                    >
                                        <input
                                            id="check-all"
                                            type="checkbox"
                                            class="peer invisible cursor-pointer appearance-none border-0"
                                        />
                                        <x-icon-minus
                                            stroke-width="4"
                                            class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-blue-600 p-[2px] text-white peer-checked:block"
                                        />
                                        <x-icon-check
                                            stroke-width="3"
                                            class="absolute left-1/2 top-1/2 hidden h-4 w-4 -translate-x-1/2 -translate-y-1/2 bg-blue-600 p-[2px] text-white peer-checked:block"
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
                                    <tr
                                        class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white"
                                    >
                                        <td class="text-left">
                                            <label
                                                for="check-row-{{ $key }}"
                                                class="cursor-pointer pr-1"
                                            >
                                                <input
                                                    id="check-row-{{ $key }}"
                                                    type="checkbox"
                                                    class="cursor-pointer rounded border-gray-200 focus:ring-0"
                                                />
                                            </label>
                                        </td>
                                        <td
                                            class="line-clamp-2 min-w-40 max-w-40 text-left text-base font-normal capitalize text-gray-800"
                                        >
                                            {{ $item['full_name'] }}
                                        </td>
                                        <td
                                            class="line-clamp-1 min-w-40 max-w-40 text-left text-base font-normal lowercase text-gray-800"
                                        >
                                            {{ $item['email_address'] }}
                                        </td>
                                        <td
                                            class="line-clamp-1 min-w-24 max-w-24 text-center text-base font-normal capitalize text-gray-800"
                                        >
                                            {{ $item['gender_type'] }}
                                        </td>
                                        <td
                                            class="line-clamp-1 min-w-40 max-w-40 text-center text-base font-normal capitalize text-gray-800"
                                        >
                                            {{ $item['birth_date'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                @foreach (range(1, 4) as $key => $item)
                                    <tr
                                        class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white"
                                    >
                                        <td class="text-left">
                                            <label
                                                for="check-row-{{ $key }}"
                                                class="cursor-pointer pr-1"
                                            >
                                                <input
                                                    id="check-row-{{ $key }}"
                                                    type="checkbox"
                                                    class="cursor-pointer rounded border-gray-200 focus:ring-0"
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
                            wire:click.debounce.1="postDataHandler"
                            x-on:click="showModalImportParticipants = false"
                            class="cursor-pointer rounded-xl bg-blue-ui px-4 py-3.5 text-base font-semibold text-white"
                        >
                            Tambah Data Peserta
                        </button>

                        <button
                            class="cursor-pointer rounded-xl bg-transparent px-4 py-3.5 text-base font-semibold text-gray-500"
                        >
                            Batal
                        </button>
                    </menu>
                </fieldset>
            </form>
            <!-- <button wire:click="extractData">Click Me!</button> -->
            <label
                for="new-participants-data-import"
                class="mt-20 flex h-72 w-80 cursor-pointer select-none flex-col items-center justify-end overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#E1EFFD_100%)] p-8 drop-shadow-sm"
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
                <x-icon-new-participants-data-import />
                <fieldset
                    class="mt-11 rounded-lg bg-blue-ui px-4 py-3.5 font-semibold text-white"
                >
                    Import Data Peserta baru
                </fieldset>
            </label>

            <button
                x-on:click="showModalInputParticipants = true"
                class="mt-20 flex h-72 w-80 cursor-pointer select-none flex-col items-center justify-end overflow-hidden rounded-xl border bg-[radial-gradient(50%_50%_at_50%_50%,#FFFFFF_0%,#FBFDE1_100%)] p-8 drop-shadow-sm"
            >
                <x-icon-new-participants-data-input />
                <fieldset
                    class="mt-11 rounded-lg bg-yellow-ui px-4 py-3.5 font-semibold text-[#483E00]"
                >
                    Input Data Peserta baru
                </fieldset>
            </button>
        </article>
    @endif
</section>

@script
    <script>
        $wire.on('alert-error', (event) => {
            window.alert(`${event.title}: \n${event.message}`);
        });
    </script>
@endscript
