<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Services\InvoiceService;
use App\Services\DateService;

new #[Layout('layouts.app')] class extends Component {
    private $invoiceService;
    private $dateService;

    public string $invoice_id;
    public array $breadcrumbs = [];
    public $image;

    public $invoice;

    public function boot()
    {
        $this->invoiceService = new InvoiceService();
        $this->dateService = new DateService();
    }

    public function mount($id)
    {
        $this->invoice_id = $id;
        $this->breadcrumbs = [
            (object) [
                'name' => 'Transaksi',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Invoice',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
        $this->invoice = $this->invoiceService->getInvoiceById($this->invoice_id);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/invoices', navigate: true);
    }

    public function updateInvoices()
    {
        $this->redirectIntended('/invoices', navigate: true);
    }
};
?>

<div class="m-8">
    <div class="flex flex-col gap-[26px]">
        <div class="flex flex-col gap-[11px]">
            <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
            <h2 class="font-quicksand text-3xl font-bold">Detail Invoice</h2>
        </div>

        <hr />

        <div class="flex flex-col gap-5">
            <div>
                <span class="text-lg font-semibold">Nomor Invoice : {{ $this->invoice->transaction_number }}</span>
            </div>

            <div class="flex flex-col gap-[30px]">
                <div class="flex w-full flex-wrap gap-40">
                    <div class="flex flex-col justify-start">
                        <span class="text-sm font-medium text-secondary-gray">Nama Pembeli</span>
                        <span>{{ $this->invoice->buyer_name }}</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-secondary-gray">Perusahaan</span>
                        <span>{{ $this->invoice->company_code }} - {{ $this->invoice->company_name }}</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-secondary-gray">Nomor Transaksi</span>
                        <span>{{ $this->invoice->transaction_code }}</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-secondary-gray">Tanggal Transaksi</span>
                        <span>{{ date_format(new DateTime($this->invoice->transaction_date), 'd/m/Y') }}</span>
                    </div>
                </div>
                <div class="flex flex-col gap-[15px] rounded-2xl border border-light-blue bg-[#D9ECFB] p-[30px]">
                    <div class="flex flex-col gap-5">
                        <div>
                            <span class="text-xl font-bold">{{ $this->invoice->purchased_test_item->name }}</span>
                        </div>
                        <div class="flex gap-8">
                            <div>
                                <span class="text-sm font-medium text-secondary-gray">Kode Tes:</span>
                                <span>{{ $this->invoice->purchased_test_item->code }}</span>
                            </div>
                            <div>
                                <span class="text-sm font-medium text-secondary-gray">Jenis Paket:</span>
                                <span>
                                    {{ $this->invoice->package_test_id === null ? __('Non Paket') : __('Paket') }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <hr class="border-[#A7C9EB]" />
                        </div>

                        <div class="flex flex-col gap-[15px]">
                            <span class="text-lg font-semibold">Rincian</span>
                            <div class="flex flex-wrap gap-40">
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-secondary-gray">Metode Pembayaran</span>
                                    <span>{{ $this->invoice->payment_method }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-secondary-gray">Akun Virtual</span>
                                    <span>{{ $this->invoice->virtual_account_number }}</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-secondary-gray">Update Terakhir</span>
                                    <span>
                                        {{ $this->dateService->getFormattedDates($this->invoice->updated_date, 'd MMM Y') }}
                                    </span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-secondary-gray">Status Pembayaran</span>
                                    <span
                                        @class([
                                            'font-bold text-tertiary-red' => $this->invoice->status === 'provisioned',
                                            'font-bold text-dark-green' => $this->invoice->status === 'paid',
                                        ])
                                    >
                                        {{ $this->invoice->status }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-[15px]">
                            <div class="rounded-xl border border-soft-grey bg-white">
                                <div class="flex justify-between border-b-[1px] px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <span class="text-[15px]">Jumlah</span>
                                    </div>
                                    <div>
                                        <span>{{ $this->invoice->quantity }}</span>
                                    </div>
                                </div>
                                <div class="flex justify-between border-b-[1px] p-4">
                                    <div>
                                        <span class="text-[15px]">Harga Tes</span>
                                    </div>
                                    <div class="text-right">
                                        <span>@currency($this->invoice->basic_price)</span>
                                    </div>
                                </div>
                                <div class="flex justify-between border-b-[1px] p-4">
                                    <div>
                                        <span class="text-[15px]">Ppn 10%</span>
                                    </div>
                                    <div class="text-right">
                                        <span>@currency($this->invoice->basic_price / 10)</span>
                                    </div>
                                </div>
                                <div class="flex justify-between border-b-[1px] px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <span class="text-[15px]">Diskon</span>
                                    </div>
                                    <div>
                                        <span>@currency(0)</span>
                                    </div>
                                </div>
                                <div class="flex justify-between p-4 font-bold">
                                    <div>
                                        <span class="text-[15px]">Total Bayar</span>
                                    </div>
                                    <div>
                                        <span class="font-bold text-blue-ui">
                                            @currency($this->invoice->amount)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="image-uploader" class="flex flex-1 flex-col gap-1 font-semibold">
                                {{ __('Upload Bukti Pembayaran') }}
                                <livewire:components.image-uploader :image="$image" />
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-buttons.primary-button
            type="button"
            wire:click="updateInvoices"
            class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
        >
            Otomatis
        </x-buttons.primary-button>
    </div>
</div>
