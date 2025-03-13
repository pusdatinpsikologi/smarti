<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Services\InvoiceService;
use App\Exports\InvoicesExport;
use Maatwebsite\Excel\Facades\Excel;

new #[Layout('layouts.app')] class extends Component {
    private $invoiceService;
    public $itemsPerPage = 5;
    public $currentPage = 1;
    public $filter_number = [5, 10, 15, 20, 30, 50];

    public $query_params;
    public $scheduled_test;
    public $current_invoice_status;
    public array $invoice_status = [];
    public $selected_invoice_status;

    public $selected_filter_number;

    public $invoices;

    public function boot()
    {
        $this->invoiceService = new InvoiceService();
    }

    public function mount()
    {
        $this->invoice_status = [
            (object) [
                'id' => 'provisioned',
                'name' => __('Belum Lunas'),
                'type' => 'invoice-status',
            ],
            (object) [
                'id' => 'paid',
                'name' => __('Lunas'),
                'type' => 'invoice-status',
            ],
            (object) [
                'id' => '',
                'name' => __('Semua'),
                'type' => 'invoice-status',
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

        $this->selected_invoice_status = (object) [
            'id' => '',
            'name' => __('Semua'),
            'type' => 'invoice-status',
        ];

        $this->selected_filter_number = (object) [
            'id' => 5,
            'name' => '5',
            'type' => 'filter-number',
        ];

        $this->invoices = $this->invoiceService->getAllInvoices($this->currentPage, $this->itemsPerPage);
        $this->scheduled_test = $this->invoiceService->getAllScheduledTest();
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
            $this->invoices = $this->invoiceService->getAllInvoices(
                $this->currentPage,
                $this->itemsPerPage,
                $this->query_params,
                $this->current_invoice_status,
            );
        }

        if ($selectbox_id === 'invoice-status') {
            $this->selected_invoice_status = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->current_invoice_status = $option_id;

            $this->invoices = $this->invoiceService->getAllInvoices(
                $this->currentPage,
                $this->itemsPerPage,
                $this->query_params,
                $option_id === '' ? null : $option_id,
            );
        }
    }

    #[On('search something')]
    function search(string $query)
    {
        $this->query_params = $query;
        $this->invoices = $this->invoiceService->getAllInvoices(
            $this->currentPage,
            $this->itemsPerPage,
            $query,
            $this->selected_invoice_status->id === '' ? null : $this->selected_invoice_status->id,
        );
    }

    public function goToInvoiceCreatePage()
    {
        $this->redirectRoute('invoices/create', navigate: true);
    }

    public function gotoInvoiceDetailPage(string $id)
    {
        $this->redirectRoute('invoices/{id}/detail', $id, navigate: true);
    }

    public function export()
    {
        return Excel::download(new InvoicesExport(), 'invoices.xlsx');
    }

    public function getInvoiceStatus($invoice)
    {
        if ($invoice->status === 'provisioned') {
            return __('Belum Lunas');
        }

        if ($invoice->status === 'paid') {
            return __('Lunas');
        }

        if ($invoice->status === 'conditional payment') {
            return __('Lunas Bersyarat');
        }

        if ($invoice->status === 'deleted') {
            return __('Batal');
        }
    }

    #[On('paginate item')]
    public function setPage($page)
    {
        $this->currentPage = $page;
        $this->invoices = $this->invoiceService->getAllInvoices($this->currentPage, $this->itemsPerPage);
    }

    public function setBackgroundColorRow($invoice)
    {
        if ($invoice->status === 'deleted') {
            return 'hover:bg-soft-red';
        }

        if ($invoice->status === 'paid') {
            return 'hover:bg-smooth-green';
        }

        if ($invoice->status === 'provisioned') {
            return 'hover:bg-soft-yellow';
        }
    }
};
?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">{{ __('Tagihan') }}</h2>

    <div class="flex flex-col gap-[30px] p-8">
        <div class="flex justify-between">
            <div class="flex gap-[10px]" x-data="{
                isDropdownOpen: false,
            }">
                <livewire:components.search placeholder="{{ __('Cari Nomor Tagihan') }}" />

                <livewire:components.selectbox
                    :data_source="$filter_number"
                    :selected_option="$selected_filter_number->name"
                />

                <div class="w-36">
                    <livewire:components.selectbox
                        :data_source="$invoice_status"
                        :selected_option="$selected_invoice_status->name"
                    />
                </div>
            </div>
            <div class="flex gap-2">
                <x-buttons.primary-button
                    type="button"
                    disabled="{{$this->scheduled_test === false}}"
                    wire:click="goToInvoiceCreatePage"
                    class="transition-300 rounded-lg bg-blue-ui px-4 py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Buat Tagihan') }}
                </x-buttons.primary-button>
                <x-buttons.primary-button
                    disabled="{{$this->invoices->total === 0}}"
                    class="transition-300 bg-yellow-ui px-4 py-3 text-sm font-semibold hover:bg-yellow-400"
                    wire:click="export"
                >
                    {{ __('Ekspor Data') }}
                </x-buttons.primary-button>
            </div>
        </div>

        @if ($this->invoices->total === 0)
            <div class="flex flex-1 flex-col items-center gap-y-[50px] py-[10px]">
                <p class="font-normal text-secondary-gray">{{ __('Belum ada data Transaksi') }}</p>
                <x-icon-empty-invoices />
            </div>
        @endif

        @if ($this->invoices->total > 0)
            <div>
                <div class="overflow-x-auto">
                    <table class="min-w-full max-w-full text-[15px] font-medium">
                        <thead class="bg-[#D9ECFB] normal-case">
                            <tr>
                                <th class="min-w-[110px] py-4 pl-4 text-start font-medium text-secondary-gray">
                                    {{ __('Nomor Tagihan') }}
                                </th>
                                <th class="min-w-[283px] pl-4 text-start font-medium text-secondary-gray">
                                    {{ __('Item') }}
                                </th>
                                <th class="min-w-[150px] pl-2 text-start font-medium text-secondary-gray">
                                    {{ __('Nominal') }}
                                </th>
                                <th class="min-w-[200px] pl-4 text-start font-medium text-secondary-gray">
                                    {{ __('Perusahaan') }}
                                </th>
                                <th class="min-w-[200px] pl-4 text-start font-medium text-secondary-gray">
                                    {{ __('Tanggal Bayar') }}
                                </th>
                                <th class="min-w-[100px] pl-4 text-start font-medium text-secondary-gray">
                                    {{ __('Metode') }}
                                </th>
                                <th class="pl-4 text-start font-medium text-secondary-gray">{{ __('Status') }}</th>
                            </tr>
                        </thead>

                        <tbody class="min-w-fit">
                            @foreach ($this->invoices->list as $invoice)
                                <tr
                                    wire:key="{{ $invoice->id }}"
                                    wire:click="gotoInvoiceDetailPage('{{ $invoice->id }}')"
                                    class="{{ $this->setBackgroundColorRow($invoice) }} transition-300 cursor-pointer border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white"
                                >
                                    <td class="px-4 py-4">
                                        {{ $invoice->transaction_number }}
                                    </td>
                                    <td class="px-4 py-4">
                                        @if ($invoice->purchased_test_item !== null)
                                            {{ $invoice->purchased_test_item[0]->name }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-2 py-4">
                                        @currency($invoice->amount)
                                    </td>
                                    <td class="px-4 py-4">
                                        {{ $invoice->company_name === null ? '-' : $invoice->company_name }}
                                    </td>
                                    <td class="px-4 py-4">
                                        @if ($invoice->payment_date !== null)
                                            {{ date_format(new DateTime($invoice->payment_date), 'd/m/y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-4">
                                        {{ $invoice->payment_method === null ? '-' : $invoice->payment_method }}
                                    </td>
                                    <td class="py-4 pl-4 pr-16">
                                        <div
                                            @class([
                                                'w-[150px] rounded-[40px] border px-4 py-1 text-center',
                                                'border-yellow-ui bg-[#FFF9D1]' => $invoice->status === 'provisioned',
                                                'border-tertiary-green bg-smooth-green' => $invoice->status === 'paid' || $invoice->status === 'conditional payment',
                                                'border-solid-red bg-soft-red' => $invoice->status === 'deleted',
                                            ])
                                        >
                                            <span
                                                @class([
                                                    'text-sm',
                                                    'text-[#9E8C14]' => $invoice->status === 'provisioned',
                                                    'text-tertiary-green' => $invoice->status === 'paid' || $invoice->status === 'conditional payment',
                                                    'text-solid-red' => $invoice->status === 'deleted',
                                                ])
                                            >
                                                {{ $this->getInvoiceStatus($invoice) }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <livewire:components.pagination
                    :total-page="$this->invoices->total"
                    :current-page="$this->currentPage"
                    :items-per-page="$this->itemsPerPage"
                />
            </div>
        @endif
    </div>
</div>
