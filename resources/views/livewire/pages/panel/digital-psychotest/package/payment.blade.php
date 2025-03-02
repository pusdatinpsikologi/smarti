<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use App\Services\DateService;
use App\Services\InvoiceService;
use App\Services\DigitalPsychotestService;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    #[Locked]
    public string $testId;

    private $dateService;
    private $invoiceService;
    private $digitalPsychotestService;
    public $test;
    public $duedate;
    public $invoice;
    public $breadcrumbs = [];
    public $isDetailModalOpen = false;

    public function boot(
        DigitalPsychotestService $digitalPsychotestService,
        DateService $dateService,
        InvoiceService $invoiceService,
    ) {
        $this->digitalPsychotestService = $digitalPsychotestService;
        $this->dateService = $dateService;
        $this->invoiceService = $invoiceService;
    }

    public function mount($id)
    {
        $this->testId = $id;

        $this->test = $this->digitalPsychotestService->getTestPackageDetailById($this->testId);

        if (Session::has('invoice_id')) {
            $invoice_id = Session::get('invoice_id');
            $this->invoice = $this->invoiceService->getInvoiceMetadataById($invoice_id);
            $this->duedate = $this->invoice->due_date;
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

    public function showScheduleDetailModal(string $scheduled_test_id)
    {
        $this->isDetailModalOpen = true;
        $this->scheduled_test = array_values(
            array_filter($this->test->list_scheduled_test, function ($item) use ($scheduled_test_id) {
                return $item->id === $scheduled_test_id;
            }),
        )[0];
        return $this->scheduled_test;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/digital-psychotest', navigate: true);
    }

    public function getScheduledDate($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    public function getScheduledTime($start_time, $end_time)
    {
        return $this->dateService->getFormattedTimes($start_time, $end_time);
    }

    public function checkPaymentProcedures()
    {
        $user_code = auth()->user()->code;
        $payment_method = strtolower($this->invoice->payment_method);
        $full_url = "https://www.infradigital.net/pay?biller_code=216633&bill_key=$user_code&pg=$payment_method#$payment_method";
        $this->dispatch('redirect to idn bills', $full_url);
    }

    public function checkPayment()
    {
        $this->redirectRoute('digital-psychotest/package/{id}/detail/status', $this->testId, navigate: true);
    }
};
?>

<section
    class="flex w-full flex-wrap gap-x-9 gap-y-12 p-5"
    x-data="{ isDetailModalOpen: $wire.entangle('isDetailModalOpen') }"
    :class="isDetailModalOpen && 'overflow-hidden max-h-screen'"
>
    <blockquote class="w-full">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 font-quicksand text-3xl font-bold text-black-ui">Proses Bayar</h2>

        <menu class="flex flex-row items-center justify-center gap-0">
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-blue-ui text-white">
                        <x-icon-check />
                    </span>
                    <hr class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">{{ __('Konfirmasi') }}</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-blue-ui text-white">
                        2
                    </span>
                    <hr class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Proses Bayar</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-gray-100 text-gray-800">
                        3
                    </span>
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">{{ __('Selesai') }}</p>
            </li>
        </menu>
    </blockquote>

    <article class="col-span-4">
        <figure class="overflow-clip rounded-xl">
            <picture>
                <source
                    media="(width >= 0px)"
                    srcset="
                        {{ $test->thumbnail === null || $test->thumbnail === '' ? '/private/companies/company_default_thumbnail.jpg' : $test->thumbnail }}
                    "
                />
                <img
                    class="h-fit w-[320px] object-cover"
                    src="{{ $test->thumbnail === null || $test->thumbnail === '' ? '/private/companies/company_default_thumbnail.jpg' : $test->thumbnail }}"
                    alt="Thumbnail - {{ $test->name }}"
                />
            </picture>
        </figure>

        <dl class="flex flex-col gap-y-4 p-5">
            <dt>
                <p class="font-semibold">{{ ucwords($test->name) }}</p>
            </dt>
            <dt class="text-secondary-gray">
                {!! $test->description !!}
            </dt>
            <div class="flex w-full items-center gap-x-4">
                <dt class="whitespace-nowrap text-sm font-normal">Jenis Tes</dt>
                <hr class="h-[1px] w-full bg-soft-grey" />
            </div>

            <ul class="flex flex-col">
                @foreach ($this->test->list_scheduled_test as $key => $scheduled_test)
                    <div
                        wire:click="showScheduleDetailModal('{{ $scheduled_test->id }}')"
                        class="transition-300 mb-[10px] w-full cursor-pointer overflow-hidden rounded-lg bg-white px-3 py-[5px] outline outline-[1px] outline-[#D4E5F5] hover:bg-gray-100"
                    >
                        <p class="mb-[5px] truncate text-sm font-medium">{{ $scheduled_test->name }}</p>
                        <div class="inline-flex items-center">
                            <x-icon-calendar-check-2 class="h-[13.3px] w-[13.3px]" />
                            <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                {{ $this->dateService->getFormattedDates($scheduled_test->start_time) }}
                            </p>
                        </div>
                        <div class="ms-[15px] inline-flex items-center">
                            <x-icon-clock-5 class="h-[13.3px] w-[13.3px]" />
                            <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                {{ $this->dateService->getFormattedTimes($scheduled_test->start_time, $scheduled_test->end_time) }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </ul>

            <div>
                <dt class="font-semibold">Total Waktu</dt>
                <dd>± {{ $test->total_duration }} menit</dd>
            </div>
        </dl>
    </article>

    <article
        id="detail-modal"
        class="absolute left-0 top-0 z-10 hidden h-screen w-full place-items-center bg-black/30"
        x-bind:class="{ 'hidden': ! isDetailModalOpen, 'grid': isDetailModalOpen }"
        x-show="isDetailModalOpen"
    >
        @if (! empty($this->scheduled_test))
            <div
                class="grid w-[calc(100%-48px)] max-w-screen-lg grid-cols-12 gap-x-8 rounded-[20px] bg-white px-6 py-5 drop-shadow-sm"
                x-on:click.away="isDetailModalOpen = !isDetailModalOpen"
            >
                <div class="col-span-4">
                    <figure class="overflow-clip rounded-xl">
                        <picture>
                            <source media="(width >= 0px)" srcset="{{ $this->scheduled_test->thumbnail }}" />
                            <img
                                src="{{ $this->scheduled_test->thumbnail }}"
                                alt="Thumbnail - $this->scheduled_test->name"
                            />
                        </picture>
                    </figure>

                    <dl class="flex flex-col gap-y-4 p-5">
                        <dt class="font-semibold">Subtest</dt>

                        <ul class="flex flex-col">
                            @foreach ($this->scheduled_test->subtests as $key => $subtest)
                                <li
                                    class="!my-0 inline-flex items-center gap-x-2 text-wrap border-b px-4 py-2 text-sm"
                                    wire:key="{{ $subtest->id }}"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                    {{ $subtest->name }}
                                </li>
                            @endforeach
                        </ul>

                        <div class="flex flex-col gap-2">
                            <dt class="font-semibold">Total Waktu</dt>

                            <dd class="text-sm">{{ $scheduled_test->duration }} menit</dd>
                        </div>
                    </dl>
                </div>

                <div class="col-span-8">
                    <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
                        {{ $scheduled_test->name }}
                    </h2>

                    <div class="flex flex-col gap-y-5">
                        <h4 class="mt-6 inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
                            {{ __('Detail Tes') }}
                            <hr class="w-full" />
                        </h4>
                        <p class="text-sm text-gray-500">
                            {{ $scheduled_test->description }}
                        </p>
                        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
                            {{ __('Jadwal Tes') }}
                            <hr class="w-full" />
                        </h4>
                        <blockquote class="inline-flex gap-x-5 text-sm">
                            <p class="inline-flex items-center">
                                <x-icon-calendar-check class="h-4 w-4" />
                                <span class="ml-2">
                                    {{ $this->getScheduledDate($scheduled_test->start_time) }}
                                </span>
                            </p>
                            <p class="inline-flex items-center">
                                <x-icon-clock-5 class="h-4 w-4" />
                                <span class="ml-2">
                                    {{ $this->getScheduledTime($scheduled_test->start_time, $scheduled_test->end_time) }}
                                </span>
                            </p>
                        </blockquote>

                        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
                            {{ __('Teknis Pelaksanaan') }}
                            <hr class="w-full" />
                        </h4>
                        <x-technical-implementation class="text-sm" />
                    </div>
                </div>
            </div>
        @endif
    </article>

    <article class="h-fit flex-1 overflow-hidden rounded-xl border bg-white shadow-text-input">
        <p class="w-full text-center font-quicksand text-2xl font-medium">
            <br />
            <span>Mohon Lakukan Pembayaran Sebelum:</span>
            <br />
            <time class="text-3xl font-bold text-blue-ui" id="duedate-counter"></time>
        </p>

        <dl class="mt-5 select-none">
            <menu
                x-data="{ showDetail: false }"
                class="-mt-px max-h-14 overflow-y-hidden border-y transition-[max-height] duration-700 ease-in-out"
            >
                <dt class="flex w-full items-center text-nowrap px-5 py-4 text-base font-semibold">
                    <p>Detail Transaksi</p>

                    <span
                        class="relative ml-auto grid h-4 w-4 cursor-pointer place-items-center font-normal text-blue-ui"
                        x-on:click="
                            showDetail = ! showDetail
                            const parentMenu = $el.closest('menu')
                            const contentDiv = parentMenu.querySelector('div')
                            const headerHeight = $el.closest('dt').offsetHeight
                            const contentHeight = contentDiv.offsetHeight

                            parentMenu.style.maxHeight = showDetail
                                ? `${headerHeight + contentHeight}px`
                                : `${headerHeight}px`
                        "
                    >
                        <i
                            class="absolute h-0 w-2.5 rotate-90 rounded-full border border-blue-ui transition-transform duration-300 ease-in-out"
                            x-bind:class="{ 'hidden': showDetail }"
                        ></i>
                        <i
                            class="absolute h-0 w-2.5 rotate-0 rounded-full border border-blue-ui transition-transform duration-300 ease-in-out"
                        ></i>
                    </span>
                </dt>

                <div>
                    <ul class="-mt-[2px] space-y-5 border-t bg-slate-50 px-5 py-8">
                        <li class="flex items-center gap-x-2.5 text-base font-normal">
                            <dd class="min-w-40 text-gray-500">
                                <p class="text-xs font-normal">Total Harga</p>
                                <strong class="text-lg font-bold">
                                    <span>
                                        @currency($invoice->amount)
                                    </span>
                                </strong>
                            </dd>
                            <dd class="min-w-40 text-gray-500">
                                <p class="text-xs font-normal">Nomor Transaksi</p>
                                <strong class="text-lg font-bold">{{ $invoice->transaction_code }}</strong>
                            </dd>
                        </li>
                        <li class="flex items-center gap-x-2.5 text-base font-normal">
                            <dd class="min-w-40 text-gray-500">
                                <p class="text-xs font-normal">Metode Pembayaran</p>
                                <strong class="text-lg font-bold">{{ $invoice->payment_method }}</strong>
                            </dd>
                            <dd class="min-w-40 text-gray-500">
                                <p class="text-xs font-normal">Akun Virtual</p>
                                <strong class="text-lg font-bold">{{ $invoice->virtual_account_number }}</strong>
                            </dd>
                        </li>
                    </ul>
                </div>
            </menu>

            <menu
                x-data="{ showDetail: false }"
                class="relative -mt-px max-h-14 overflow-y-hidden border-y transition-[max-height] duration-700 ease-in-out"
            >
                <dt class="flex w-full items-center text-nowrap px-5 py-4 text-base font-semibold">
                    <p>Cara Bayar</p>

                    <span
                        class="relative ml-auto grid h-4 w-4 cursor-pointer place-items-center font-normal text-blue-ui"
                        x-on:click="
                            showDetail = ! showDetail
                            const parentMenu = $el.closest('menu')
                            const contentDiv = parentMenu.querySelector('div')
                            const headerHeight = $el.closest('dt').offsetHeight
                            const contentHeight = contentDiv.offsetHeight

                            parentMenu.style.maxHeight = showDetail
                                ? `${headerHeight + contentHeight}px`
                                : `${headerHeight}px`
                        "
                    >
                        <i
                            class="absolute h-0 w-2.5 rotate-90 rounded-full border border-blue-ui transition-transform duration-300 ease-in-out"
                            x-bind:class="{ 'hidden': showDetail }"
                        ></i>
                        <i
                            class="absolute h-0 w-2.5 rotate-0 rounded-full border border-blue-ui transition-transform duration-300 ease-in-out"
                        ></i>
                    </span>
                </dt>

                <div class="-mt-[2px] flex items-center justify-center space-y-5 border-t bg-slate-50 px-5 py-8">
                    <x-buttons.primary-button
                        wire:click.prevent="checkPaymentProcedures"
                        class="transition-300 bg-blue-ui px-4 py-3.5 text-sm text-white hover:bg-slightly-dark-blue-ui"
                    >
                        Cek Cara Bayar
                    </x-buttons.primary-button>
                </div>
            </menu>
        </dl>

        <div class="p-5">
            <x-buttons.primary-button
                wire:click="checkPayment"
                class="transition-300 bg-blue-ui px-4 py-3.5 text-sm text-white hover:bg-slightly-dark-blue-ui"
            >
                Cek Status Pembayaran
            </x-buttons.primary-button>
        </div>
    </article>
</section>

@script
    <script>
        if ($wire.duedate !== null) {
            const deadline = new Date($wire.duedate);

            function updateCountdown() {
                const now = new Date();
                const timeRemaining = deadline - now;

                if (timeRemaining > 0) {
                    const totalHours = Math.floor(timeRemaining / (1000 * 60 * 60));
                    const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

                    document.getElementById('duedate-counter').textContent =
                        `${totalHours.toString().padStart(2, '0')}:` +
                        `${minutes.toString().padStart(2, '0')}:` +
                        `${seconds.toString().padStart(2, '0')}`;
                } else {
                    document.getElementById('duedate-counter').textContent = '00:00:00';
                    clearInterval(timer);
                }
            }

            const timer = setInterval(updateCountdown, 1000);
            updateCountdown();
        }

        Livewire.on('redirect to idn bills', (url) => {
            window.open(url, '_blank');
        });
    </script>
@endscript
