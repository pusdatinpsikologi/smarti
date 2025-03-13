<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use App\Services\InvoiceService;
use App\Services\TestPaymentService;
use App\Services\DateService;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $invoiceService;
    private $testPaymentService;
    private $dateService;

    public string $invoice_id;
    public array $breadcrumbs = [];

    public $showImageValidationMessage;

    public $invoice;
    public $isConfirmationModalOpen = false;
    public $warning_message = '';
    public $isDeleteModalOpen = false;
    public $proof_of_payment_index = 0;

    #[Validate(['proof_of_payments.*' => 'image|max:2048'])]
    public $proof_of_payments = [];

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
                'name' => __('Transaksi'),
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => __('Tagihan'),
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
        $this->invoice = $this->invoiceService->getInvoiceById($this->invoice_id);

        if (! empty($this->invoice->proof_of_payment)) {
            $this->proof_of_payments = $this->invoice->proof_of_payment;
        } else {
            $this->proof_of_payments[] = null;
        }
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/invoices', navigate: true);
    }

    public function addProofOfPayment()
    {
        $this->proof_of_payments[] = null;
    }

    public function removeProofOfPayment($index)
    {
        if ($this->proof_of_payments[$index] === null) {
            unset($this->proof_of_payments[$index]);
            $this->proof_of_payments = array_values($this->proof_of_payments);
        }

        if ($this->proof_of_payments[$index] !== null) {
            $this->proof_of_payment_index = $index;
            $this->isDeleteModalOpen = true;
        }
    }

    public function removeImageValidation()
    {
        $this->showImageValidationMessage = false;
    }

    public function showImageValidation()
    {
        $this->dispatch(
            'show-toast-error',
            title: __('File'),
            description: __('Ukuran File terlalu besar, maksimum 2MB'),
        );
    }

    public function showWarningModal()
    {
        if ($this->invoice->status !== 'paid') {
            if ($this->proof_of_payments !== null) {
                foreach ($this->proof_of_payments as $proof) {
                    if ($proof === null) {
                        $this->showImageValidationMessage = true;
                        return false;
                    }
                }
            }
        }
        $invoice_status = $this->invoice->status;
        $invoice_status_text = $this->invoice->status === 'provisioned' ? 'Lunas Bersyarat?' : 'Lunas?';
        $this->warning_message = "Apakah anda ingin mengubah Status Pembayaran menjadi $invoice_status_text";
        $this->isConfirmationModalOpen = true;
    }

    #[On('confirm')]
    public function confirm(bool|string $confirm, string $data)
    {
        if ($confirm === 'close') {
            $this->isConfirmationModalOpen = false;
            return;
        }

        if ($data === 'save before paid') {
            if ($confirm === true) {
                if ($this->invoice->status === 'provisioned') {
                    $this->updateInvoices('conditional payment');
                    $this->isConfirmationModalOpen = false;
                }

                if ($this->invoice->status === 'conditional payment') {
                    $this->updateInvoices('paid');
                    $this->isConfirmationModalOpen = false;
                }
            }

            if ($confirm === false) {
                if ($this->invoice->status === 'provisioned') {
                    $this->updateInvoices('paid');
                    $this->isConfirmationModalOpen = false;
                }

                if ($this->invoice->status === 'conditional payment') {
                    $this->isConfirmationModalOpen = false;
                }
            }
        }
    }

    #[On('delete')]
    public function deleteDocument($title, $data, $close)
    {
        if (! $close) {
            unset($this->proof_of_payments[$this->proof_of_payment_index]);
            $this->proof_of_payments = array_values($this->proof_of_payments);
            $this->dispatch(
                'show-toast-success',
                title: __('Hapus Dokumen'),
                description: __('Dokumen berhasil dihapus'),
            );
        }
        $this->isDeleteModalOpen = false;
    }

    public function getInvoiceStatus(string $status)
    {
        if ($status === 'provisioned') {
            return __('Belum Lunas');
        }
        if ($status === 'paid') {
            return __('Lunas');
        }
        if ($status === 'conditional payment') {
            return __('Lunas Bersyarat');
        }
        if ($status === 'deleted') {
            return __('Batal');
        }
    }

    public function updateInvoices(string $invoice_status)
    {
        if ($this->proof_of_payments !== null) {
            $mapped_proof_of_payments = array_map(function ($proof) {
                if (! is_string($proof)) {
                    $proof->storeAs('private/invoices', $proof->getClientOriginalName());
                    return '/private/invoices/' . $proof->getClientOriginalName();
                }

                if (is_string($proof)) {
                    return $proof;
                }
            }, $this->proof_of_payments);
        }

        $this->testPaymentService->updatePaymentStatus($this->invoice_id, $mapped_proof_of_payments, $invoice_status);
        $this->dispatch(
            'show-toast-success',
            title: __('Detail Tagihan'),
            description: __('Data Tagihan berhasil diubah'),
        );
        $this->dispatch('update invoice success');
    }

    public function downloadDocument($document)
    {
        return redirect()->route('secure.download.invoices', [
            'filename' => basename($document),
        ]);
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
        <div class="flex flex-col gap-5">
            <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
            <h2 class="font-quicksand text-3xl font-bold">{{ __('Detail Tagihan') }}</h2>
        </div>

        <x-toast-success />
        <x-toast-error />

        <hr />

        <div class="flex flex-col gap-10">
            <div class="flex justify-between">
                <div class="my-auto">
                    <span class="text-lg font-semibold">
                        {{ __('Nomor Tagihan') }} : {{ $this->invoice->transaction_number }}
                    </span>
                </div>
                @if ($this->invoice->status !== 'deleted')
                    <x-buttons.primary-button
                        wire:click="generateInvoice"
                        class="transition-300 flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] bg-transparent px-3 py-3 text-sm text-blue-ui hover:bg-blue-200"
                    >
                        <x-icon-download class="size-5" />

                        {{ __('Unduh Tagihan') }}
                    </x-buttons.primary-button>
                @endif
            </div>

            <div class="flex flex-col gap-[30px]">
                <div class="flex w-full flex-wrap gap-40">
                    <div class="flex flex-col justify-start">
                        <span class="text-sm font-medium text-secondary-gray">{{ __('Nama Pembeli') }}</span>
                        <span>
                            @if (isset($this->invoice->buyer_name))
                                {{ $this->invoice->buyer_name }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-secondary-gray">{{ __('Perusahaan') }}</span>

                        @if (isset($this->invoice->company_code) && isset($this->invoice->company_name))
                            <span>{{ $this->invoice->company_code }} - {{ $this->invoice->company_name }}</span>
                        @else
                            -
                        @endif
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-secondary-gray">{{ __('Nomor Transaksi') }}</span>
                        <span>{{ $this->invoice->transaction_code }}</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-medium text-secondary-gray">{{ __('Tanggal Transaksi') }}</span>
                        <span>{{ date_format(new DateTime($this->invoice->transaction_date), 'd/m/Y') }}</span>
                    </div>
                </div>

                <div class="flex flex-col gap-[15px] rounded-2xl border border-light-blue bg-[#D9ECFB] p-[30px]">
                    <div>
                        @if ($this->invoice->package_test_id !== null)
                            <span class="text-sm text-secondary-gray">{{ __('Nama Paket') }}:</span>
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
                            <span class="text-sm font-medium text-secondary-gray">{{ __('Jenis Paket') }}:</span>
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
                        <span class="text-lg font-semibold">{{ __('Rincian') }}</span>
                        <div class="flex flex-wrap gap-40">
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-secondary-gray">
                                    {{ __('Metode Pembayaran') }}
                                </span>

                                @if (isset($this->invoice->payment_method))
                                    <span class="text-sm">
                                        {{ $this->invoice->payment_method }}
                                    </span>
                                @else
                                    -
                                @endif
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-secondary-gray">{{ __('Akun Virtual') }}</span>

                                @if (isset($this->invoice->virtual_account_number))
                                    <span class="text-sm">{{ $this->invoice->virtual_account_number }}</span>
                                @else
                                    -
                                @endif
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-secondary-gray">
                                    {{ __('Update Terakhir') }}
                                </span>
                                <span class="text-sm">
                                    {{ $this->dateService->getFormattedDates($this->invoice->updated_date, 'd MMM Y') }}
                                </span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-sm font-medium text-secondary-gray">
                                    {{ __('Status Pembayaran') }}
                                </span>
                                <span
                                    @class([
                                        'text-sm font-bold',
                                        'text-tertiary-red' => $this->invoice->status === 'provisioned' || $this->invoice->status === 'deleted',
                                        'text-dark-green' => $this->invoice->status === 'paid' || $this->invoice->status === 'conditional payment',
                                    ])
                                >
                                    {{ $this->getInvoiceStatus($this->invoice->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-[15px]">
                        <div class="rounded-xl border border-soft-grey bg-white">
                            <div class="flex justify-between border-b-[1px] px-4 py-2">
                                <div class="flex items-center justify-center">
                                    <span class="text-[15px]">{{ __('Jumlah') }}</span>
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
                                    <span class="text-[15px]">{{ __('Harga Tes') }}</span>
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
                                    <span class="text-[15px]">{{ __('Diskon') }}</span>
                                </div>
                                <div>
                                    <span>@currency(0)</span>
                                </div>
                            </div>
                            <div class="flex justify-between p-4 font-bold">
                                <div>
                                    <span class="text-[15px]">{{ __('Total Bayar') }}</span>
                                </div>
                                <div>
                                    <span class="font-bold text-blue-ui">
                                        @currency($this->invoice->amount)
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (($this->invoice->type === 'offline' || $this->invoice->payment_method === 'TRANSFER/TUNAI') && $this->invoice->status !== 'deleted')
                        @foreach ($proof_of_payments as $index => $proof)
                            <div class="flex gap-4">
                                <label
                                    x-on:livewire-upload-error="$wire.showImageValidation()"
                                    x-on:livewire-upload-finish="$wire.removeImageValidation()"
                                    for="image-uploader-{{ $index }}"
                                    class="flex w-full flex-col justify-between"
                                >
                                    <input
                                        id="image-uploader-{{ $index }}"
                                        name="image-uploader-{{ $index }}"
                                        type="file"
                                        hidden
                                        class="hidden"
                                        {{ $this->invoice->status === 'paid' ? 'disabled' : '' }}
                                        accept="image/jpg, image/jpeg, image/png"
                                        wire:model="proof_of_payments.{{ $index }}"
                                    />

                                    <div class="flex gap-5">
                                        <div
                                            class="mt-1 flex w-full flex-1 cursor-pointer gap-x-5 rounded-xl border bg-slate-50 p-5"
                                        >
                                            <div
                                                class="flex h-60 w-[341px] shrink-0 items-center justify-center rounded-lg bg-[#D9ECFB]"
                                            >
                                                @if ($this->proof_of_payments[$index])
                                                    <figure class="h-full w-full p-2">
                                                        <img
                                                            src="{{ is_string($this->proof_of_payments[$index]) ? $this->proof_of_payments[$index] : $this->proof_of_payments[$index]->temporaryUrl() }}"
                                                            alt="Image Preview"
                                                            class="h-full w-full rounded-lg object-cover"
                                                        />
                                                    </figure>
                                                @else
                                                    <x-icon-development-modular />
                                                @endif
                                            </div>

                                            <div
                                                class="flex h-60 flex-1 items-center justify-center rounded-lg border border-dashed border-gray-200 bg-white"
                                            >
                                                <div class="flex h-full flex-col items-center justify-center">
                                                    <figure class="w-[70px]">
                                                        <x-icon-three-cover-image />
                                                    </figure>
                                                    <p class="mt-5 font-medium text-gray-800">
                                                        <span class="font-semibold text-blue-600">Browse File</span>
                                                    </p>
                                                    <p class="mt-1 text-sm font-medium text-gray-400">
                                                        Maximum size: 2MB
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                                <div class="m-auto">
                                    @if ($index === count($proof_of_payments) - 1)
                                        <div class="flex gap-4">
                                            @if ($this->invoice->status !== 'paid')
                                                <x-buttons.primary-button
                                                    wire:click="addProofOfPayment"
                                                    class="border-none bg-transparent"
                                                >
                                                    <x-icon-plus class="h-8 w-8 text-gray-700" />
                                                </x-buttons.primary-button>
                                            @endif

                                            @if ($proof_of_payments[$index] !== null && $this->invoice->status === 'paid')
                                                <x-icon-download
                                                    height="17"
                                                    wire:click="downloadDocument('{{ $proof_of_payments[$index] }}')"
                                                    class="transition-300 h-7 w-7 shrink-0 cursor-pointer text-blue-ui"
                                                />
                                            @endif
                                        </div>
                                    @else
                                        <div class="flex gap-4">
                                            @if ($this->invoice->status !== 'paid')
                                                <x-buttons.primary-button
                                                    wire:click.prevent="removeProofOfPayment({{ $index }})"
                                                    class="border-none bg-transparent"
                                                >
                                                    <x-icon-trash-2 class="h-7 w-7 text-solid-red" />
                                                </x-buttons.primary-button>
                                            @endif

                                            @if ($proof_of_payments[$index] !== null && $this->invoice->status === 'paid')
                                                <x-icon-download
                                                    height="17"
                                                    wire:click="downloadDocument('{{ $proof_of_payments[$index] }}')"
                                                    class="transition-300 h-7 w-7 shrink-0 cursor-pointer text-blue-ui"
                                                />
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        @if ($showImageValidationMessage)
                            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                                {{ __('Silahkan isi Bukti Pembayaran yang masih kosong') }}
                            </p>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        @if (($this->invoice->type === 'offline' || $this->invoice->payment_method === 'TRANSFER/TUNAI') && ($this->invoice->status !== 'paid' && $this->invoice->status !== 'deleted'))
            <div>
                <x-buttons.primary-button
                    type="button"
                    wire:click="showWarningModal"
                    class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ $this->invoice->status !== 'paid' ? __('Ubah Status Pembayaran') : __('Simpan Invoice') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="backToPreviousPage"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        @endif

        @if ($this->invoice->status === 'paid' || $this->invoice->status === 'deleted')
            <div>
                <x-buttons.primary-button
                    class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="backToPreviousPage"
                >
                    {{ __('Kembali') }}
                </x-buttons.primary-button>
            </div>
        @endif

        @if ($this->isConfirmationModalOpen)
            <livewire:components.confirmation-modal
                :message="$warning_message"
                negative_confirm_text="Tidak"
                data="save before paid"
            />
        @endif

        @if ($this->isDeleteModalOpen)
            <livewire:components.delete-modal title="Bukti Pembayaran" message="Dokumen" />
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
