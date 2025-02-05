<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Services\InvoiceService;
use App\Services\TestPaymentService;
use App\Services\DateService;
use Barryvdh\DomPDF\Facade\Pdf;

new #[Layout('layouts.app')] class extends Component {
    private $invoiceService;
    private $testPaymentService;
    private $dateService;

    public string $invoice_id;
    public array $breadcrumbs = [];
    public $image_error_message;
    public $image;
    public $existing_image;

    public $invoice;

    public function boot()
    {
        $this->invoiceService = new InvoiceService();
        $this->dateService = new DateService();
        $this->testPaymentService = new TestPaymentService();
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
        $this->existing_image = $this->invoice->proof_of_payment;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/invoices', navigate: true);
    }

    #[On('the thumbnail is not empty')]
    public function uploadedImageTemporary($thumbnail)
    {
        $this->image = $thumbnail;
    }

    public function updateInvoices()
    {
        if ($this->image === null && $this->existing_image === '') {
            $this->image_error_message = 'Silahkan isi';
            return false;
        }

        if ($this->image !== null) {
            $this->dispatch('please upload proof of payment image');
        }

        $this->image = $this->image === null ? $this->existing_image : $this->image;

        $this->testPaymentService->updatePaymentStatus($this->invoice_id, $this->image);
        $this->dispatch('show-toast-success', title: 'Detail Invoice', description: 'Detail Invoice berhasil diupdate');
        $this->dispatch('update invoice success');
    }

    public function generateInvoice()
    {
        $purchased_test_item_mapped = array_map(function ($item) {
            $item->start_test = $this->dateService->getFormattedDates($item->start_date);
            $item->scheduled_date = $this->dateService->getFormattedTimes($item->start_date, $item->end_date);
            $item->total_price = $item->price * $item->quantity;
            return $item;
        }, $this->invoice->purchased_test_item ?? []);

        $payment_date_formatted = $this->dateService->getFormattedDates($this->invoice?->payment_date);

        $invoice_data = [
            'buyer_name' => $this->invoice->buyer_name,
            'package_name' => $this->invoice->package_name ?? '',
            'company_name' => $this->invoice->company_name ?? '',
            'transaction_date' => date_format(new DateTime($this->invoice->transaction_date), 'd/m/Y'),
            'transaction_code' => $this->invoice->transaction_code,
            'transaction_number' => $this->invoice->transaction_number,
            'payment_method' => $this->invoice->payment_method ?? '',
            'payment_date' => $this->invoice->payment_date === null ? '-' : $payment_date_formatted,
            'status' => $this->invoice->status === 'provisioned' ? 'Belum Lunas' : 'Lunas',
            'purchased_test_item' => $purchased_test_item_mapped,
            'ppn' => ($this->invoice->basic_price * $this->invoice->quantity) / 10,
            'total_price' => $this->invoice->amount + $this->invoice->admin_fee,
            'admin_fee' => $this->invoice->admin_fee,
            'quantity' => $this->invoice->quantity,
            'basic_price' => $this->invoice->basic_price,
            'amount' => $this->invoice->amount,
        ];

        if ($this->invoice->package_test_id === null) {
            $pdf = Pdf::loadView('invoice', ['invoice_data' => $invoice_data]);
            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->stream();
            }, 'Invoice-Single-Test.pdf');
        }

        if ($this->invoice->package_test_id !== null) {
            $pdf = Pdf::loadView('invoice-test-package', ['invoice_data' => $invoice_data]);
            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->stream();
            }, 'Invoice-Test-Package.pdf');
        }
    }
};
?>

<div class="m-8">
    <div class="flex flex-col gap-4">
        <div class="flex flex-col gap-[11px]">
            <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
            <h2 class="font-quicksand text-3xl font-bold">Detail Invoice</h2>
        </div>

        <x-toast-success />
        <hr />

        <div class="flex flex-col gap-10">
            <div class="flex justify-between">
                <div class="my-auto">
                    <span class="text-lg font-semibold">Nomor Invoice : {{ $this->invoice->transaction_number }}</span>
                </div>
                <x-buttons.primary-button
                    wire:click="generateInvoice"
                    class="transition-300 flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] bg-transparent px-3 py-3 text-sm text-blue-ui hover:bg-blue-200"
                >
                    <x-icon-download class="size-5" />

                    {{ __('Download Invoice') }}
                </x-buttons.primary-button>
            </div>

            <div class="flex flex-col gap-[30px]">
                <div class="flex w-full flex-wrap gap-40">
                    <div class="flex flex-col justify-start">
                        <span class="text-sm font-medium text-secondary-gray">Nama Pembeli</span>
                        <span>
                            @if (isset($this->invoice->buyer_name))
                                {{ $this->invoice->buyer_name }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-secondary-gray">Perusahaan</span>

                        @if (isset($this->invoice->company_code) && isset($this->invoice->company_name))
                            <span>{{ $this->invoice->company_code }} - {{ $this->invoice->company_name }}</span>
                        @else
                            -
                        @endif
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
                    <div>
                        @if ($this->invoice->package_test_id !== null)
                            <span class="text-sm text-secondary-gray">Nama Paket:</span>
                            <span class="text-sm font-semibold">{{ $this->invoice->package_name }}</span>
                        @endif

                        @if ($this->invoice->package_test_id === null)
                            <span class="text-lg font-bold">
                                @foreach ($this->invoice->purchased_test_item as $item)
                                    {{ $item->name }}
                                @endforeach
                            </span>
                        @endif
                    </div>

                    <div class="flex gap-8">
                        <div>
                            <span class="text-sm font-medium text-secondary-gray">Jenis Paket:</span>
                            <span class="text-sm font-semibold">
                                {{ $this->invoice->package_test_id === null ? __('Non Paket') : __('Paket') }}
                            </span>
                        </div>
                    </div>

                    @if ($this->invoice->package_test_id !== null)
                        <div class="flex flex-col gap-2 px-4">
                            <ul class="list-disc space-y-3">
                                @foreach ($this->invoice->purchased_test_item as $item)
                                    <li class="text-sm text-light-grey">
                                        <span class="text-black">
                                            {{ $item->name }} -
                                            <span class="font-bold">@currency($item->price)</span>
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div>
                        <hr class="border-[#A7C9EB]" />
                    </div>

                    <div class="flex flex-col gap-[15px]">
                        <span class="text-lg font-semibold">Rincian</span>
                        <div class="flex flex-wrap gap-40">
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-secondary-gray">Metode Pembayaran</span>

                                @if (isset($this->invoice->payment_method))
                                    <span class="text-sm">{{ $this->invoice->payment_method }}</span>
                                @else
                                    -
                                @endif
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-secondary-gray">Akun Virtual</span>

                                @if (isset($this->invoice->virtual_account_number))
                                    <span class="text-sm">{{ $this->invoice->virtual_account_number }}</span>
                                @else
                                    -
                                @endif
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-secondary-gray">Update Terakhir</span>
                                <span class="text-sm">
                                    {{ $this->dateService->getFormattedDates($this->invoice->updated_date, 'd MMM Y') }}
                                </span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-secondary-gray">Status Pembayaran</span>
                                <span
                                    @class([
                                        'text-sm',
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
                                    @if (isset($this->invoice->quantity))
                                        <span>{{ $this->invoice->quantity }}</span>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                            <div class="flex justify-between border-b-[1px] p-4">
                                <div>
                                    <span class="text-[15px]">Harga Tes</span>
                                </div>
                                <div class="text-right">
                                    @if (isset($this->invoice->basic_price))
                                        <span>@currency($this->invoice->basic_price)</span>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                            <div class="flex justify-between border-b-[1px] p-4">
                                <div>
                                    <span class="text-[15px]">Ppn 10%</span>
                                </div>
                                <div class="text-right">
                                    @if (isset($this->invoice->basic_price))
                                        <span>
                                            @currency(($this->invoice->basic_price * $this->invoice->quantity) / 10)
                                        </span>
                                    @else
                                        -
                                    @endif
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

                    @if ($this->invoice->type === 'offline' || $this->invoice->payment_method === 'TRANSFER/TUNAI')
                        <div class="flex flex-col gap-2">
                            <label for="image-uploader" class="flex flex-1 flex-col gap-1 font-semibold">
                                {{ __('Upload Bukti Pembayaran') }}
                                <livewire:components.image-uploader
                                    :image="$image"
                                    :withPreview="true"
                                    :is_use_exsiting_image="true"
                                    :existing_image="$existing_image"
                                />
                            </label>
                            @if ($image_error_message !== '')
                                <p class="text-sm text-red-600 dark:text-red-400">
                                    {{ $image_error_message }}
                                </p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if ($this->invoice->type === 'offline' || $this->invoice->payment_method === 'TRANSFER/TUNAI')
            <div>
                <x-buttons.primary-button
                    type="button"
                    wire:click="updateInvoices"
                    class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Ubah Status Pembayaran') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="backToPreviousPage"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        @endif

        @if ($this->invoice->type === 'online' && $this->invoice->payment_method !== 'TRANSFER/TUNAI')
            <div>
                <x-buttons.primary-button
                    class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="backToPreviousPage"
                >
                    {{ __('Kembali') }}
                </x-buttons.primary-button>
            </div>
        @endif
    </div>
</div>

@script
    <script>
        Livewire.on('update invoice success', () => {
            setTimeout(() => {
                if ($wire) {
                    $wire.backToPreviousPage();
                }
            }, 2000);
        });
    </script>
@endscript
