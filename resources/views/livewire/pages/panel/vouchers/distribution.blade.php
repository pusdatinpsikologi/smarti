<?php

use Livewire\Volt\Component;
use App\Imports\UsersImport;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Spatie\LivewireFilepond\WithFilePond;
use App\Services\DateService;
use App\Services\RandomizeService;
use Illuminate\Support\Facades\Notification;
use App\Notifications\TestInvitationForGuests;
use Illuminate\Support\Facades\Log;

use App\Services\VoucherService;

new #[Layout('layouts.app')] class extends Component {
    use WithFilePond;

    private $voucherService;
    private $dateService;
    private $randomizeService;

    #[Locked]
    public string $purchased_test_id;

    public $purchased_test = [];
    public $reedemed_voucher;
    public $total_voucher;
    public $header_table_name = [
        'Email',
        'Nama',
        'Jenis Kelamin',
        'Tanggal Lahir',
    ];

    public $name;
    public $email;

    public $file;

    public $users;
    public bool $showTable = false;
    public $participants;
    public $voucher_code;
    public $active_tab = 1;

    public function boot()
    {
        $this->voucherService = new VoucherService();
        $this->dateService = new DateService();
        $this->randomizeService = new RandomizeService();
    }

    public function mount($id)
    {
        $this->purchased_test_id = $id;

        $this->purchased_test = $this->voucherService->getVoucherDetailByPurchasedTest(
            $this->purchased_test_id,
        );

        $this->reedemed_voucher = $this->purchased_test->redeemed_voucher;
        $this->total_voucher = $this->purchased_test->total_voucher;
        $this->voucher_code = $this->purchased_test->vouchers[0]->code;

        $this->file = null;
        $this->users = [];

        if (Session::has('participants')) {
            $this->participants = Session::get('participants');
        }
    }

    public function rules()
    {
        return [
            'file' => 'required|mimes:xlsx,xls,csv|max:2048',
            'name' => 'required|string|min:1',
            'email' => 'required|string|min:1|email',
        ];
    }

    public function downloadTemplate()
    {
        return Storage::disk('public')->download('User-Template.xlsx');
    }

    public function previewListOfUser()
    {
        $this->validateOnly('file');

        $userCollections = (new UsersImport())->toCollection($this->file);
        $this->users = collect($userCollections[0])
            ->skip(1)
            ->map(function ($item) {
                return (object) [
                    'email' => $item[0],
                    'name' => $item[1],
                    'gender' => $item[2],
                    'birthdate' => $item[3],
                ];
            })
            ->all();

        $this->showTable = true;

        $this->users = array_values($this->users);
        $this->users = array_map(function ($user) {
            $user->birthdate = $this->dateService->getFormattedBirthdate(
                $user->birthdate,
            );

            return $user;
        }, $this->users);

        return $this->users;
    }

    public function sendEmailToParticipant($participants)
    {
        foreach ($participants as $participant) {
            Log::info('Attempting to send email to: ' . $participant->email);
            $token = $this->randomizeService->setUniqueCode(6);
            $voucher_code = $this->purchased_test->vouchers[0]->code;

            Notification::route('mail', $participant->email)->notify(
                new TestInvitationForGuests(
                    $participant->email,
                    $participant->name,
                    $this->purchased_test->name,
                    $this->purchased_test->start_date,
                    $this->purchased_test->shift,
                    $this->purchased_test->schedule,
                    $this->purchased_test->company_name,
                    url(
                        'guest/register?name=' .
                            $participant->name .
                            '&email=' .
                            $participant->email .
                            '&token=' .
                            $token .
                            '&test_id=' .
                            $this->purchased_test_id .
                            '&voucher_code=' .
                            $voucher_code,
                    ),
                    $token,
                ),
            );
            Log::info('Email sent to: ' . $participant->email);
        }
    }

    public function sendVoucherViaImportData()
    {
        if (Session::has('purchased_test')) {
            $purchased_test = Session::get('purchased_test');
            $purchased_test->users = array_merge(
                $purchased_test->users,
                $this->users,
            );

            $this->sendEmailToParticipant($this->users);

            Session::put(['purchased_test' => $purchased_test]);

            $this->redirectRoute(
                'vouchers/{id}/detail',
                $this->purchased_test_id,
                navigate: true,
            );
        }
    }

    public function addParticipant()
    {
        $this->validateOnly('name');
        $this->validateOnly('email');

        $new_participant = (object) [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if (Session::has('participants')) {
            $this->participants = Session::get('participants');
            $this->participants = array_merge($this->participants, [
                $new_participant,
            ]);
            Session::put(['participants' => $this->participants]);
        } else {
            Session::put('participants', [$new_participant]);
            $this->participants = Session::get('participants');
        }

        $this->reset(['name', 'email']);
    }

    public function sendVoucherViaFillData()
    {
        if (Session::has('purchased_test')) {
            $purchased_test = Session::get('purchased_test');
            $purchased_test->users = array_merge(
                $purchased_test->users,
                $this->participants,
            );

            $this->sendEmailToParticipant($this->participants);

            Session::put(['purchased_test' => $purchased_test]);

            $this->redirectRoute(
                'vouchers/{id}/detail',
                $this->purchased_test_id,
                navigate: true,
            );
        }
    }

    public function moveToTabImportUser()
    {
        $this->active_tab = 1;
        $this->resetValidation();
    }

    public function moveToTabFillUser()
    {
        $this->active_tab = 2;
        if (Session::has('participants')) {
            $this->participants = Session::forget('participants');
        }
        $this->resetValidation();
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Distribusi Voucher</h2>
    <div class="flex flex-col gap-4 p-8">
        <p class="text-xl">
            {{ $this->reedemed_voucher }} / {{ $this->total_voucher }}
            {{ __('Voucher') }}
        </p>

        <p class="text-sm">Distribusikan voucher ke:</p>

        <div
            x-data="{ activeTab: $wire.entangle('active_tab') }"
            class="w-full rounded-lg bg-white shadow-md dark:bg-neutral-800"
        >
            <div class="border-b border-gray-200 px-4 dark:border-neutral-700">
                <nav
                    class="flex gap-x-10"
                    aria-label="Tabs"
                    data-tablist
                    aria-orientation="horizontal"
                >
                    <button
                        @click="$wire.moveToTabImportUser"
                        :class="{'border-blue-600 text-blue-600 font-semibold': activeTab === 1}"
                        type="button"
                        class="inline-flex items-center gap-x-2 whitespace-nowrap border-b-2 border-transparent px-1 py-4 text-sm text-gray-500 hover:text-blue-600 focus:text-blue-600 focus:outline-none disabled:pointer-events-none disabled:opacity-50 dark:text-neutral-400 dark:hover:text-blue-500 dark:focus:text-blue-500"
                        id="basic-tabs-item-1"
                        aria-selected="true"
                        data-hs-tab="#basic-tabs-1"
                        aria-controls="basic-tabs-1"
                        role="tab"
                    >
                        Import Data Peserta Baru
                    </button>
                    <button
                        @click="$wire.moveToTabFillUser"
                        :class="{'border-blue-600 text-blue-600 font-semibold': activeTab === 2}"
                        type="button"
                        class="inline-flex items-center gap-x-2 whitespace-nowrap border-b-2 border-transparent px-1 py-4 text-sm text-gray-500 hover:text-blue-600 focus:text-blue-600 focus:outline-none disabled:pointer-events-none disabled:opacity-50 dark:text-neutral-400 dark:hover:text-blue-500 dark:focus:text-blue-500"
                        id="basic-tabs-item-2"
                        aria-selected="false"
                        data-hs-tab="#basic-tabs-2"
                        aria-controls="basic-tabs-2"
                        role="tab"
                    >
                        Isi Data Peserta Baru
                    </button>
                </nav>
            </div>

            <div class="mt-3 p-4">
                <div
                    x-show="activeTab === 1"
                    id="basic-tabs-1"
                    role="tabpanel"
                    aria-labelledby="basic-tabs-item-1"
                >
                    <div
                        id="tabs-with-underline-1"
                        role="tabpanel"
                        aria-labelledby="tab-import"
                    >
                        <div class="flex flex-col gap-4">
                            <div class="flex justify-end">
                                <x-secondary-button
                                    class="px-4 py-[14px] text-xs"
                                    wire:click="downloadTemplate"
                                >
                                    {{ __('Download Template') }}
                                </x-secondary-button>
                            </div>

                            <div class="flex flex-col gap-4">
                                <div>
                                    <x-filepond::upload
                                        wire:model="file"
                                        multiple
                                    />

                                    @error('file')
                                        <span
                                            class="error text-sm text-red-500"
                                        >
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <x-secondary-button
                                    class="w-full px-4 py-[14px] text-xs"
                                    wire:click="previewListOfUser"
                                >
                                    {{ __('Preview Data') }}
                                </x-secondary-button>

                                <div
                                    x-data="{ showTable: $wire.entangle('showTable') }"
                                >
                                    <div
                                        x-show="showTable"
                                        class="flex flex-col gap-4"
                                    >
                                        <x-preline-basic-table
                                            :header_table_name="$header_table_name"
                                        >
                                            @foreach ($users as $user)
                                                <tbody
                                                    class="divide-y divide-gray-200 dark:divide-neutral-700"
                                                >
                                                    <tr>
                                                        <td
                                                            class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200"
                                                        >
                                                            {{ $user->email }}
                                                        </td>
                                                        <td
                                                            class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200"
                                                        >
                                                            {{ $user->name }}
                                                        </td>
                                                        <td
                                                            class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200"
                                                        >
                                                            {{ $user->gender }}
                                                        </td>
                                                        <td
                                                            class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200"
                                                        >
                                                            {{ $user->birthdate }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            @endforeach
                                        </x-preline-basic-table>

                                        <div
                                            class="flex items-center justify-center"
                                        >
                                            <x-primary-button
                                                type="button"
                                                class="px-4 py-[14px] text-white"
                                                wire:click="sendVoucherViaImportData"
                                            >
                                                {{ __('Kirim Voucher') }}
                                            </x-primary-button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    x-show="activeTab === 2"
                    id="basic-tabs-2"
                    role="tabpanel"
                    aria-labelledby="basic-tabs-item-2"
                >
                    <div class="flex flex-col gap-4">
                        <div class="flex flex-col gap-1">
                            <x-forms.input-label
                                for="name"
                                :value="__('Nama Lengkap')"
                                class="font-semibold"
                            />
                            <x-forms.text-input
                                wire:model="name"
                                id="name"
                                name="name"
                                type="text"
                                class="mt-1 block w-full"
                                required
                                autofocus
                                autocomplete="name"
                            />
                            <x-input-error
                                class="mt-2"
                                :messages="$errors->get('name')"
                            />
                        </div>
                        <div class="flex flex-col gap-1">
                            <x-forms.input-label
                                for="name"
                                :value="__('Email')"
                                class="font-semibold"
                            />
                            <x-forms.text-input
                                wire:model="email"
                                id="email"
                                name="email"
                                type="email"
                                class="mt-1 block w-full"
                                required
                                autofocus
                                autocomplete="email"
                            />
                            <x-input-error
                                class="mt-2"
                                :messages="$errors->get('email')"
                            />
                        </div>
                        <div class="flex items-center justify-center">
                            <x-primary-button
                                type="button"
                                class="px-4 py-[14px] text-sm text-white"
                                wire:click="addParticipant"
                            >
                                {{ __('Tambah') }}
                            </x-primary-button>
                        </div>

                        @if ($participants !== null)
                            <x-preline-basic-table
                                :header_table_name="['No', 'Kode Voucher', 'Email', 'Nama']"
                            >
                                @foreach ($participants as $participant)
                                    <tbody
                                        class="divide-y divide-gray-200 dark:divide-neutral-700"
                                    >
                                        <tr>
                                            <td
                                                class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200"
                                            >
                                                {{ $loop->index + 1 }}
                                            </td>
                                            <td
                                                class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200"
                                            >
                                                {{ $voucher_code }}
                                            </td>
                                            <td
                                                class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200"
                                            >
                                                {{ $participant->email }}
                                            </td>
                                            <td
                                                class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200"
                                            >
                                                {{ $participant->name }}
                                            </td>
                                        </tr>
                                    </tbody>
                                @endforeach
                            </x-preline-basic-table>
                            <div class="flex items-center justify-center">
                                <x-primary-button
                                    type="button"
                                    class="px-4 py-[14px] text-sm text-white"
                                    wire:click="sendVoucherViaFillData"
                                >
                                    {{ __('Kirim Voucher') }}
                                </x-primary-button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
