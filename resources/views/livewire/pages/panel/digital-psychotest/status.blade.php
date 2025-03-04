<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use App\Services\DigitalPsychotestService;
use App\Services\UserPermissionsService;
use App\Services\DateService;
use App\Services\InvoiceService;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    #[Locked]
    public string $testId;

    private $digitalPsychotestService;
    private $userPermissionService;
    private $invoiceService;
    private $dateService;

    public $test;
    public $invoice;
    public $breadcrumbs = [];

    public function boot(DigitalPsychotestService $digitalPsychotestService, DateService $dateService)
    {
        $this->digitalPsychotestService = $digitalPsychotestService;
        $this->userPermissionService = new UserPermissionsService();
        $this->invoiceService = new InvoiceService();
        $this->dateService = $dateService;
    }

    public function mount($id)
    {
        $this->testId = $id;
        $this->test = $this->digitalPsychotestService->getTestDetailById($this->testId);

        if (Session::has('invoice_id')) {
            $invoice_id = Session::get('invoice_id');
            if ((int) $this->test->price === 0) {
                $this->invoice = $this->invoiceService->getInvoiceWithFreePayment($invoice_id);
            } else {
                $this->invoice = $this->invoiceService->getInvoiceWithPayment($invoice_id);
            }
        }

        $this->breadcrumbs = [
            (object) [
                'name' => __('Tes Tersedia'),
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => __('Pembayaran'),
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    public function getFormattedPaymentDate($payment_date)
    {
        $formatted_date_time = new DateTime($payment_date);
        $formatted_date_time->modify('+7 hours');
        return $formatted_date_time->format('H:i:s');
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/digital-psychotest', navigate: true);
    }

    public function viewTest()
    {
        Session::forget('invoice_id');

        $is_B2B_admin = $this->userPermissionService->checkUserRole('B2B Admin');
        $is_practitioner = $this->userPermissionService->checkUserRole('Practitioner');

        $route_name = $is_B2B_admin || $is_practitioner ? 'monitoring' : 'my-test';

        $this->redirectRoute($route_name, navigate: true);
    }

    public function refreshPaymentStatus()
    {
        if (Session::has('invoice_id')) {
            $invoice_id = Session::get('invoice_id');
            $this->invoice = $this->invoiceService->getInvoiceWithPayment($invoice_id);
        }
    }
};
?>

<section
    x-data="{ isDetailModalOpen: false }"
    class="flex w-full flex-wrap gap-x-9 gap-y-12 p-5"
    :class="isDetailModalOpen && 'overflow-hidden max-h-screen'"
>
    <blockquote class="w-full">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 font-quicksand text-3xl font-bold text-black-ui">{{ __('Selesai') }}</h2>

        <menu class="flex flex-row items-center justify-center gap-0">
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-teal-500 text-white">
                        <x-icon-check />
                    </span>
                    <hr class="w-full border-teal-500 group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">{{ __('Konfirmasi') }}</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-teal-500 group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-teal-500 text-white">
                        <x-icon-check />
                    </span>
                    <hr class="w-full border-teal-500 group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">{{ __('Pembayaran') }}</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-teal-500 group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-teal-500 text-white">
                        <x-icon-check />
                    </span>
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">{{ __('Selesai') }}</p>
            </li>
        </menu>

        <article class="mt-12 flex w-full flex-col items-center text-center">
            <figure class="aspect-square w-20">
                <img src="/private/icons/payment-success.png" alt="" class="h-full w-full" />
            </figure>

            @if ($test->price_category === 'paid')
                <blockquote class="mt-8 text-center" wire:poll="refreshPaymentStatus">
                    <h5 class="text-xl">{{ __('Pembayaran Berhasil') }}</h5>
                    <h6 class="text-3xl font-semibold">
                        <span>
                            @if (isset($invoice->amount))
                                @currency($invoice->amount)
                            @else
                                @currency(0)
                            @endif
                        </span>
                    </h6>
                </blockquote>
            @endif

            @if ($test->price_category === 'free')
                <blockquote class="mt-8 text-center">
                    <h5 class="text-xl">{{ __('Pembayaran Berhasil') }}</h5>
                    <h6 class="text-3xl font-semibold">
                        <span>
                            @if (isset($invoice->amount))
                                @currency($invoice->amount)
                            @else
                                @currency(0)
                            @endif
                        </span>
                    </h6>
                </blockquote>
            @endif

            <span class="mt-6 rounded-full bg-[#C9DBE5] px-5 py-1.5 text-center">
                {{ __('Nomor Transaksi') }}: {{ $invoice->transaction_code }}
            </span>

            <div class="mt-9 w-full max-w-2xl flex-1 overflow-hidden rounded-xl border bg-white shadow-text-input">
                <ul>
                    <menu class="-mt-px max-h-none border-y">
                        <dt class="flex w-full items-center text-nowrap px-5 py-4 text-base font-semibold">
                            <p>{{ __('Detail Transaksi') }}</p>
                            <span class="relative ml-auto grid h-4 w-4 place-items-center font-normal text-blue-ui">
                                <i class="absolute h-0 w-2.5 rotate-0 rounded-full border border-blue-ui"></i>
                            </span>
                        </dt>

                        <ul class="space-y-5 border-y bg-slate-50 px-5 py-8 text-left">
                            <li class="flex items-center gap-x-2.5 text-base font-normal">
                                <dd class="min-w-40 text-gray-500">
                                    <p class="text-xs font-normal">{{ __('Tanggal Pembayaran') }}</p>
                                    <strong class="text-lg font-bold">
                                        @if (isset($invoice->payment_date))
                                            {{ $this->dateService->getFormattedDates($invoice->payment_date) }}
                                        @else
                                            -
                                        @endif
                                    </strong>
                                </dd>
                                <dd class="min-w-40 text-gray-500">
                                    <p class="text-xs font-normal">{{ __('Waktu Transaksi') }}</p>
                                    <strong class="text-lg font-bold">
                                        @if (isset($invoice->payment_date))
                                            {{ $this->getFormattedPaymentDate($this->invoice->payment_date) }}
                                        @else
                                            -
                                        @endif
                                    </strong>
                                </dd>
                                <dd class="min-w-40 text-gray-500">
                                    <p class="text-xs font-normal">{{ __('Metode Pembayaran') }}</p>
                                    <strong class="text-lg font-bold">
                                        @if (isset($invoice->payment_method))
                                            {{ $invoice->payment_method }}
                                        @else
                                            -
                                        @endif
                                    </strong>
                                </dd>
                            </li>
                        </ul>
                    </menu>
                </ul>
            </div>

            <x-buttons.primary-button
                wire:click="viewTest"
                class="transtion-300 mt-7 bg-blue-ui px-4 py-3.5 text-sm text-white hover:bg-slightly-dark-blue-ui"
            >
                {{ __('Lihat Tes Anda') }}
            </x-buttons.primary-button>
        </article>
    </blockquote>
    <livewire:components.chat-drawer />
</section>
