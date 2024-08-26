<?php

use Livewire\Volt\Component;
use App\Imports\UsersImport;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Spatie\LivewireFilepond\WithFilePond;
use APP\Services\DateService;

use App\Services\VoucherService;

new #[Layout('layouts.app')] class extends Component {
    use WithFilePond;

    private $voucherService;
    private $dateService;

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

    #[Validate('required|mimes:xlsx,xls,csv|max:2048')]
    public $file;

    public $users;
    public bool $showTable;

    public function boot()
    {
        $this->voucherService = new VoucherService();
        $this->dateService = new DateService();
    }

    public function mount($id)
    {
        $this->purchased_test_id = $id;

        $this->purchased_test = $this->voucherService->getVoucherDetailByPurchasedTest(
            $this->purchased_test_id,
        );

        $this->reedemed_voucher = $this->purchased_test->redeemed_voucher;
        $this->total_voucher = $this->purchased_test->total_voucher;

        $this->file = null;
        $this->users = [];
        $this->showTable = false;
    }

    public function downloadTemplate()
    {
        return Storage::disk('public')->download('User-Template.xlsx');
    }

    public function previewListOfUsers()
    {
        $this->validate();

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

    public function sendVoucher()
    {
        if (Session::has('purchased_test')) {
            $purchased_test = Session::get('purchased_test');
            $purchased_test->users = array_merge(
                $purchased_test->users,
                $this->users,
            );
            Session::put(['purchased_test' => $purchased_test]);

            $this->redirectRoute(
                'vouchers/{id}/detail',
                $this->purchased_test_id,
                navigate: true,
            );
        }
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

        <x-preline-tab>
            <button
                type="button"
                class="active inline-flex items-center gap-x-2 whitespace-nowrap border-b-2 border-transparent px-1 py-4 text-sm text-gray-500 hover:text-blue-600 focus:text-blue-600 focus:outline-none disabled:pointer-events-none disabled:opacity-50 hs-tab-active:border-blue-600 hs-tab-active:font-semibold hs-tab-active:text-blue-600 dark:text-neutral-400 dark:hover:text-blue-500"
                id="tab-import"
                aria-selected="true"
                data-hs-tab="#tabs-with-underline-1"
                aria-controls="tabs-with-underline-1"
                role="tab"
            >
                {{ __('Import Data Peserta Baru') }}
            </button>
            <button
                type="button"
                class="inline-flex items-center gap-x-2 whitespace-nowrap border-b-2 border-transparent px-1 py-4 text-sm text-gray-500 hover:text-blue-600 focus:text-blue-600 focus:outline-none disabled:pointer-events-none disabled:opacity-50 hs-tab-active:border-blue-600 hs-tab-active:font-semibold hs-tab-active:text-blue-600 dark:text-neutral-400 dark:hover:text-blue-500"
                id="tab-new-user"
                aria-selected="false"
                data-hs-tab="#tabs-with-underline-2"
                aria-controls="tabs-with-underline-2"
                role="tab"
            >
                {{ __('Isi Data Peserta Baru') }}
            </button>
        </x-preline-tab>

        <div class="mt-3">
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
                            <x-filepond::upload wire:model="file" multiple />

                            @error('file')
                                <span class="error text-sm text-red-500">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                        <x-secondary-button
                            class="w-full px-4 py-[14px] text-xs"
                            wire:click="previewListOfUsers"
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

                                <div class="flex items-center justify-center">
                                    <x-primary-button
                                        type="button"
                                        class="px-4 py-[14px] text-white"
                                        wire:click="sendVoucher"
                                    >
                                        {{ __('Kirim Voucher') }}
                                    </x-primary-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div
                id="tabs-with-underline-2"
                class="hidden"
                role="tabpanel"
                aria-labelledby="tab-new-user"
            >
                <p class="text-gray-500 dark:text-neutral-400"></p>
            </div>
        </div>
    </div>
</div>
