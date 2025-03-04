<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Services\CompanyService;
use App\Services\TestPaymentService;
use App\Services\PurchasedTestServices;
use App\DTO\Invoices\CreateInvoiceOffline;

new #[Layout('layouts.app')] class extends Component {
    private $companyService;
    private $testPaymentService;
    private $purchasedTestService;

    public $invoice_number;
    public $invoice_date = '';
    public $buyer_name = '';
    public $single_test_name = '';

    public array $breadcrumbs = [];
    public $list_scheduled_test = null;
    public array $list_of_company = [];
    public array $list_test_package = [];
    public $list_scheduled_test_based_test_package = null;
    public $payment_details = null;

    public $selected_company;
    public $selected_test_package;
    public $selected_test;

    public $quantity;
    public $initialFirstAmount;
    public $totalAmount;

    public function boot()
    {
        $this->companyService = new CompanyService();
        $this->testPaymentService = new TestPaymentService();
        $this->purchasedTestService = new PurchasedTestServices();
    }

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => __('Transaction'),
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => __('Invois'),
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->invoice_number = $this->testPaymentService->generateInvoiceCode();

        $this->list_of_company = $this->companyService->getListOfCompany();
        $this->selected_company = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->selected_test_package = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->selected_test = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'scheduled-test-selectbox',
        ];

        $this->quantity = 1;
        $this->initialFirstAmount = 0;
        $this->totalAmount = 0;
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'company-selectbox') {
            $this->selected_company = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $all_scheduled_test = $this->purchasedTestService->getListOfScheduledTestByCompanyId(
                $this->selected_company->id,
            );

            if (empty($all_scheduled_test)) {
                $this->dispatch(
                    'show-toast-error',
                    title: __('Tes Tersedia'),
                    description: __('Belum ada Tes untuk perusahaan ini'),
                );
                $this->list_test_package = [];
                $this->list_scheduled_test_based_test_package = null;
                $this->payment_details = null;
                $this->quantity = 1;
                $this->initialFirstAmount = 0;
                $this->totalAmount = 0;
            }

            if (! empty($all_scheduled_test)) {
                $this->list_test_package = $this->purchasedTestService->getListOfScheduledTestByCompanyId(
                    $option_id,
                )->list_scheduled_test_package;
            }

            $this->selected_test_package = (object) [
                'id' => '',
                'name' => __('Pilih'),
            ];
        }

        if ($selectbox_id === 'scheduled-test-package-selectbox') {
            $this->selected_test_package = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            if ($option_id === 'non-package') {
                $this->list_scheduled_test = $this->purchasedTestService->getListOfScheduledTestByCompanyId(
                    $this->selected_company->id,
                )->list_scheduled_single;

                $this->list_scheduled_test_based_test_package = null;
            }

            if ($option_id !== 'non-package') {
                $this->list_scheduled_test_based_test_package = array_values(
                    array_filter($this->list_test_package, function ($item) use ($option_id) {
                        return $item->id === $option_id;
                    }),
                )[0]->list_scheduled_test;

                $this->payment_details = array_values(
                    array_filter($this->list_test_package, function ($item) use ($option_id) {
                        return $item->id === $option_id;
                    }),
                )[0];

                $this->selected_test = (object) [
                    'id' => '',
                    'name' => __('Pilih'),
                    'type' => 'scheduled-test-selectbox',
                ];

                $this->initialFirstAmount =
                    $this->payment_details->basic_price + $this->payment_details->basic_price / 10;
                $this->totalAmount = $this->initialFirstAmount;
            }
        }

        if ($selectbox_id === 'scheduled-test-selectbox') {
            $this->selected_test = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->payment_details = array_values(
                array_filter($this->list_scheduled_test, function ($item) use ($option_id) {
                    return $item->id === $option_id;
                }),
            )[0];

            $this->single_test_name = $this->payment_details->name;

            $this->initialFirstAmount = $this->payment_details->basic_price + $this->payment_details->basic_price / 10;
            $this->totalAmount = $this->initialFirstAmount;
        }
    }

    public function addQuantity()
    {
        $this->quantity++;
        $this->totalAmount = $this->initialFirstAmount * $this->quantity;
    }

    public function minusQuantity()
    {
        if ($this->quantity === 1) {
            return;
        }

        $this->totalAmount -= $this->initialFirstAmount;
        $this->quantity--;
    }

    public function allInputIsNotValid()
    {
        if ($this->invoice_date === '' || $this->buyer_name === '' || $this->payment_details === null) {
            return false;
        }

        return true;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/invoices', navigate: true);
    }

    public function createInvoice()
    {
        $new_invoice = new CreateInvoiceOffline(
            $this->selected_test_package->id !== 'non-package' ? $this->selected_test_package->id : null,
            $this->list_scheduled_test_based_test_package !== null
                ? $this->list_scheduled_test_based_test_package
                : $this->selected_test->id,
            $this->quantity,
            $this->totalAmount,
            $this->selected_test_package->id !== 'non-package'
                ? $this->selected_test_package->name
                : $this->single_test_name,
            $this->invoice_number,
            $this->invoice_date,
            $this->buyer_name,
            $this->selected_company->id,
        );

        if ($this->selected_test_package->id !== 'non-package') {
            $this->testPaymentService->createAllInvoiceOfflineForTestPackage($new_invoice);
        } else {
            $this->testPaymentService->createInvoiceOfflineForSingleTest($new_invoice);
        }

        $this->dispatch('show-toast-success', title: __('Invois Baru'), description: __('Invois berhasil dibuat'));
        $this->dispatch('new invoice created');
    }
}; ?>

<div class="m-8">
    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-[11px]">
            <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
            <h2 class="font-quicksand text-3xl font-bold">{{ __('Buat Invois') }}</h2>
        </div>

        <x-toast-error />
        <x-toast-success />

        <div class="flex flex-col gap-5">
            <div>
                <span class="text-lg font-semibold">{{ __('Nomor Invois') }} : {{ $this->invoice_number }}</span>

                <div class="pt-2">
                    <hr />
                </div>
            </div>

            <form class="flex flex-col gap-[30px]">
                <div class="flex gap-5">
                    <div class="flex w-[500px] flex-col">
                        <x-forms.input-label
                            for="invoice_date"
                            :value="__('Tanggal Transaksi')"
                            class="font-semibold"
                        />
                        <x-forms.text-input
                            wire:model.live="invoice_date"
                            type="date"
                            id="invoice_date"
                            name="invoice_date"
                            class="mt-1 block w-full"
                        />
                    </div>

                    <div class="flex w-full flex-col gap-1">
                        <x-forms.input-label :value="__('Perusahaan')" class="font-semibold" />
                        <livewire:components.selectbox
                            id="company"
                            :data_source="$list_of_company"
                            :selected_option="$selected_company->name"
                        />
                    </div>

                    <div class="w-full flex-col gap-1">
                        <x-forms.input-label for="buyer_name" :value="__('Pembeli')" class="font-semibold" />
                        <x-forms.text-input
                            wire:model.live="buyer_name"
                            id="buyer_name"
                            name="buyer_name"
                            type="text"
                            class="mt-1 block w-full"
                        />
                    </div>
                </div>

                <div class="flex flex-col gap-[15px] rounded-2xl border border-light-blue bg-[#D9ECFB] p-[30px]">
                    <div class="flex flex-col gap-[10px]">
                        <span class="font-semibold">Item</span>
                        <hr class="border-[#A7C9EB]" />
                    </div>

                    <div class="flex gap-5">
                        <div class="flex w-full flex-col gap-1">
                            <x-forms.input-label :value="__('Paket Tes')" class="font-semibold" />
                            <livewire:components.selectbox
                                :data_source="$list_test_package"
                                :selected_option="$selected_test_package->name"
                                :disabled="$selected_company->id === '' || count($this->list_test_package) === 0"
                            />

                            <x-forms.input-error class="mt-2" :messages="$errors->get('profile.email')" />
                        </div>

                        @if ($this->selected_test_package->name === __('Non Paket') && $this->list_scheduled_test !== null)
                            <div class="flex w-full flex-col gap-1">
                                <x-forms.input-label :value="__('Tes')" class="font-semibold" />
                                <div x-data="{ isSelectBoxOpen: false }">
                                    <div
                                        x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                        class="{{ $selected_company->id === '' || count($this->list_test_package) === 0 ? 'pointer-events-none bg-medium-gray' : 'cursor-pointer bg-white' }} relative flex h-[47px] items-center justify-between gap-2 rounded-lg border px-4 text-sm font-medium text-secondary-gray"
                                    >
                                        <p>{{ $selected_test->name }}</p>

                                        <ul
                                            class="medium-scrollbar absolute left-0 top-[45px] z-40 flex h-fit max-h-60 w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                            x-show="isSelectBoxOpen"
                                        >
                                            @foreach ($list_scheduled_test as $item)
                                                <div
                                                    class="transition-300 flex cursor-pointer gap-2 rounded-lg hover:bg-medium-gray"
                                                    wire:click="setOption('{{ $item->name }} - @currency($item->basic_price)', '{{ $item->id }}', '{{ $item->type }}')"
                                                >
                                                    <li class="flex items-center justify-center gap-2 px-3 py-1">
                                                        {{ $item->name }} -
                                                        @currency($item->basic_price)
                                                    </li>
                                                </div>
                                            @endforeach
                                        </ul>
                                        <x-icon-chevrons-up-down class="h-4 w-4" />
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($this->list_scheduled_test_based_test_package !== null)
                        <div class="pl-4">
                            <ul class="list-disc space-y-3">
                                @foreach ($this->list_scheduled_test_based_test_package as $scheduled_test)
                                    <li class="text-sm text-light-grey">
                                        <span class="text-black">
                                            {{ $scheduled_test->name }} -
                                            <span class="font-bold">@currency($scheduled_test->basic_price)</span>
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <hr class="border-[#A7C9EB]" />

                    @if (($this->selected_test_package->id !== '' && $this->selected_test_package->id !== 'non-package') || $this->selected_test->id !== '')
                        <div class="flex flex-col gap-[15px]">
                            <span class="font-semibold">{{ __('Rincian') }}</span>
                            <div class="rounded-xl border border-soft-grey bg-white text-sm">
                                <div class="flex justify-between border-b-[1px] px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <span>{{ __('Jumlah') }}</span>
                                    </div>
                                    <div
                                        class="flex w-[110px] justify-between rounded-lg border border-soft-grey py-2 pl-[10px] pr-[6px]"
                                    >
                                        <div class="flex items-center justify-center">
                                            <span>{{ $quantity }}</span>
                                        </div>
                                        <div class="flex gap-[6px]">
                                            <div
                                                @class([
                                                    'rounded-lg border border-soft-grey p-1 shadow-sm',
                                                    'cursor-pointer ' => $quantity > 1,
                                                    'cursor-not-allowed' => $quantity === 1,
                                                ])
                                                wire:click="minusQuantity"
                                            >
                                                <x-icon-minus-counter />
                                            </div>
                                            <div
                                                wire:click="addQuantity"
                                                class="cursor-pointer rounded-lg border border-soft-grey p-1 shadow-sm"
                                            >
                                                <x-icon-plus-counter />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex justify-between border-b-[1px] p-4">
                                    <div>
                                        <span>{{ __('Harga Tes') }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span>
                                            @currency($this->payment_details->basic_price)
                                        </span>
                                    </div>
                                </div>
                                <div class="flex justify-between border-b-[1px] p-4">
                                    <div>
                                        <span>Ppn 10%</span>
                                    </div>
                                    <div class="text-right">
                                        <span>
                                            @currency($this->payment_details->basic_price / 10)
                                        </span>
                                    </div>
                                </div>
                                <div class="flex justify-between border-b-[1px] px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <span>{{ __('Diskon') }}</span>
                                    </div>
                                    <div
                                        class="w-[140px] justify-between rounded-lg border border-soft-grey py-2 pl-[10px] pr-[6px] text-right"
                                    >
                                        <span>@currency($this->totalAmount)</span>
                                    </div>
                                </div>
                                <div class="flex justify-between p-4 font-bold">
                                    <div>
                                        <span>{{ __('Total Bayar') }}</span>
                                    </div>
                                    <div>
                                        <span class="font-bold text-blue-ui">
                                            @currency($this->totalAmount)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div>
                    <x-buttons.primary-button
                        type="button"
                        wire:click="createInvoice"
                        :disabled="$this->allInputIsNotValid() === false"
                        @class([
                            ' px-4 py-3 rounded-lg text-[15px] font-semibold',
                            'bg-blue-ui text-white' => $this->allInputIsNotValid() === true,
                            'bg-medium-gray text-medium-grey' => $this->allInputIsNotValid() === false,
                        ])
                    >
                        {{ __('Simpan') }}
                    </x-buttons.primary-button>

                    <x-buttons.primary-button
                        type="button"
                        class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                        wire:click="backToPreviousPage"
                    >
                        {{ __('Batal') }}
                    </x-buttons.primary-button>
                </div>
            </form>
        </div>
    </div>
</div>

@script
    <script>
        Livewire.on('new invoice created', () => {
            setTimeout(() => {
                $wire.$call('backToPreviousPage');
            }, 2000);
        });
    </script>
@endscript
