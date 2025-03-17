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
        $this->test = $this->digitalPsychotestService->getTestDetailById($this->testId);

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
        $this->redirectRoute('digital-psychotest/{id}/detail/status', $this->testId, navigate: true);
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

        <h2 class="leading mt-3 font-quicksand text-3xl font-bold text-black-ui">{{ __('Proses Bayar') }}</h2>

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
                <p class="mt-2 text-sm font-normal text-gray-800">{{ __('Proses Bayar') }}</p>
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

    <article class="w-fit">
        <div class="flex w-80 flex-col overflow-hidden rounded-lg" wire:key="{{ $test->id }}">
            <div class="h-[200px] w-full">
                <img src="{{ $test->thumbnail }}" alt="thumbnail test" class="h-full w-full object-cover" />
            </div>

            <div class="flex flex-1 flex-col gap-y-[16px] p-[20px]">
                <div class="flex justify-between">
                    <div>
                        <h1 class="text-base font-semibold">
                            {{ $test->name }}
                        </h1>
                        <p class="text-sm font-normal text-secondary-gray">
                            {{ __('Kode Tes') }} : {{ $test->code }}
                        </p>
                    </div>
                    <div>
                        <x-bookmark-svg
                            stroke="#1982D2"
                            fill="{{ $test->is_favorite ? '#1982D2' : 'none' }}"
                            width="20px"
                            height="20px"
                        />
                    </div>
                </div>
                <div class="flex w-full items-center gap-x-4">
                    <p class="text-xs font-normal">{{ __('Subtes') }}</p>
                    <hr class="h-[1px] w-full bg-soft-grey" />
                </div>

                <div>
                    @foreach ($test->subtests as $subtest)
                        <ul
                            wire:key="subtest-{{ $subtest->id }}"
                            class="mb-2 h-fit list-disc text-[#1F2937] *:text-sm *:font-medium marker:text-secondary-gray"
                        >
                            <li class="mb-2 ml-8">{{ $subtest->name }}</li>
                        </ul>
                    @endforeach
                </div>

                <div class="flex w-full items-center gap-x-4">
                    <p class="whitespace-nowrap text-xs font-normal">Jadwal</p>
                    <hr class="h-[1px] w-full bg-soft-grey" />
                </div>

                <div class="flex h-[48px] w-full items-center justify-between">
                    <div class="">
                        <div class="mb-[8px] flex">
                            <x-icon-calendar-check-2 />
                            <p class="ms-[8px] text-sm font-medium">
                                {{ $this->getScheduledDate($test->start_time) }}
                            </p>
                        </div>
                        <div class="flex">
                            <x-icon-clock-5 class="h-[16px] w-[16px]" />

                            <p class="ms-[8px] text-sm font-medium">
                                {{ $this->getScheduledTime($test->start_time, $test->end_time) }}
                            </p>
                        </div>
                    </div>
                </div>

                <hr class="h-[1px] w-full bg-gray-200" />

                <div class="flex flex-1 items-end justify-between gap-2 font-bold">
                    <button
                        x-on:click="isDetailModalOpen = !isDetailModalOpen"
                        class="transition-300 h-[46px] w-[102px] rounded-md border border-blue-ui bg-transparent text-[15px] font-semibold text-blue-ui hover:bg-blue-200"
                    >
                        {{ __('Detail Tes') }}
                    </button>
                </div>
            </div>
        </div>
    </article>

    <article
        id="detail-modal"
        class="absolute left-0 top-0 z-10 hidden h-screen w-full place-items-center bg-black/40"
        x-bind:class="{ 'hidden': ! isDetailModalOpen, 'grid': isDetailModalOpen }"
        x-show="isDetailModalOpen"
    >
        <div
            class="grid w-[calc(100%-48px)] max-w-screen-lg grid-cols-12 gap-x-8 rounded-[20px] bg-white px-6 py-5 drop-shadow-sm"
            x-on:click.away="isDetailModalOpen = !isDetailModalOpen"
        >
            <div class="col-span-4">
                <figure class="overflow-clip rounded-xl">
                    <picture>
                        <source media="(width >= 0px)" srcset="{{ $this->test->thumbnail }}" />
                        <img src="{{ $this->test->thumbnail }}" alt="Thumbnail - Test Intelegensi (IQ)" />
                    </picture>
                </figure>

                <dl class="flex flex-col gap-y-4 p-5">
                    <dt class="font-semibold">Subtest</dt>

                    <ul class="flex flex-col">
                        @foreach ($this->test->subtests as $key => $subtest)
                            <li
                                class="!my-0 inline-flex items-center gap-x-2 text-wrap border-b px-4 py-2 text-sm"
                                wire:key="{{ $subtest->id }}"
                            >
                                <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                {{ $subtest->name }}
                            </li>
                        @endforeach
                    </ul>

                    <div>
                        <dt class="font-semibold">{{ __('Total Waktu') }}</dt>
                        <dd>± {{ $test->duration }} {{ __('Menit') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="col-span-8">
                <h2 class="leading mt-3 font-quicksand text-3xl font-bold text-black-ui">
                    {{ $test->name }}
                </h2>

                <div class="flex flex-col gap-y-5">
                    <h4 class="mt-6 inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
                        {{ __('Detail Tes') }}
                        <hr class="w-full" />
                    </h4>
                    <p class="text-[15px] text-gray-500">
                        {{ $test->description }}
                    </p>
                    <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-[15px] text-lg font-medium">
                        {{ __('Jadwal Tes') }}
                        <hr class="w-full" />
                    </h4>
                    <blockquote class="inline-flex gap-x-5 text-[15px]">
                        <p class="inline-flex items-center">
                            <x-icon-calendar-check class="h-4 w-4" />
                            <span class="ml-2">
                                {{ $this->getScheduledDate($test->start_time) }}
                            </span>
                        </p>
                        <p class="inline-flex items-center">
                            <x-icon-clock-5 class="h-4 w-4" />
                            <span class="ml-2">{{ $this->getScheduledTime($test->start_time, $test->end_time) }}</span>
                        </p>
                    </blockquote>

                    <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
                        {{ __('Teknis Pelaksanaan') }}
                        <hr class="w-full" />
                    </h4>
                    <x-technical-implementation class="text-[15px]" />
                </div>
            </div>
        </div>
    </article>

    <article class="h-fit flex-1 overflow-hidden rounded-xl border bg-white shadow-text-input">
        <p class="w-full text-center font-quicksand text-2xl font-medium">
            <br />
            <span>{{ __('Mohon Lakukan Pembayaran Sebelum') }}:</span>
            <br />
            <time class="text-3xl font-bold text-blue-ui" id="duedate-counter"></time>
        </p>

        <dl class="mt-5 select-none">
            <menu
                x-data="{ showDetail: false }"
                class="-mt-px max-h-14 overflow-y-hidden border-y transition-[max-height] duration-700 ease-in-out"
            >
                <dt class="flex w-full items-center text-nowrap px-5 py-4 text-base font-semibold">
                    <p>{{ __('Detail Transaksi') }}</p>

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
                                <p class="text-xs font-normal">{{ __('Total Harga') }}</p>
                                <strong class="text-lg font-bold">
                                    <span>
                                        @currency($invoice->amount)
                                    </span>
                                </strong>
                            </dd>
                            <dd class="min-w-40 text-gray-500">
                                <p class="text-xs font-normal">{{ __('Nomor Transaksi') }}</p>
                                <strong class="text-lg font-bold">{{ $invoice->transaction_code }}</strong>
                            </dd>
                        </li>
                        <li class="flex items-center gap-x-2.5 text-base font-normal">
                            <dd class="min-w-40 text-gray-500">
                                <p class="text-xs font-normal">{{ __('Metode Pembayaran') }}</p>
                                <strong class="text-lg font-bold">{{ $invoice->payment_method }}</strong>
                            </dd>
                            <dd class="min-w-40 text-gray-500">
                                <p class="text-xs font-normal">{{ __('Akun Virtual') }}</p>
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
                    <p>{{ __('Cara Bayar') }}</p>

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
                        {{ __('Cek Cara Bayar') }}
                    </x-buttons.primary-button>
                </div>
            </menu>
        </dl>

        <div class="p-5">
            <x-buttons.primary-button
                wire:click="checkPayment"
                class="transition-300 bg-blue-ui px-4 py-3.5 text-sm text-white hover:bg-slightly-dark-blue-ui"
            >
                {{ __('Cek Status Pembayaran') }}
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
                    document.getElementById('countdown').textContent = '00:00:00';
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
