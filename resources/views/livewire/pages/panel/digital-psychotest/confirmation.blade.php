<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use App\Services\DateService;
use App\Services\UserPermissionsService;
use App\Services\PurchasedTestServices;
use App\Services\DigitalPsychotestService;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    #[Locked]
    public string $testId;

    private $userPermissionService;
    private $dateService;
    public $B2BRoles;
    private $digitalPsychotestService;
    private $purchasedTestService;

    public $test;
    public $quantity;
    public $initialFirstAmount;
    public $totalAmount;
    public $toggleModal;
    public $breadcrumbs = [];
    public $list_of_banks;
    public $list_of_applications;
    public $selected_merchant = null;

    public function boot(
        DigitalPsychotestService $digitalPsychotestService,
        DateService $dateService,
        UserPermissionsService $userPermissionService,
        PurchasedTestServices $purchasedTestService,
    ) {
        $this->digitalPsychotestService = $digitalPsychotestService;
        $this->dateService = $dateService;
        $this->userPermissionService = $userPermissionService;
        $this->purchasedTestService = $purchasedTestService;
    }

    public function mount($id)
    {
        $this->testId = $id;
        $this->test = $this->digitalPsychotestService->getTestDetailById($this->testId);

        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes Tersedia',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Pembayaran',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->B2BRoles = $this->userPermissionService->checkUserRole(['B2B Admin', 'B2B User']);
        $this->quantity = 1;
        $this->initialFirstAmount = $this->test->price + $this->test->price / 10;
        $this->totalAmount = $this->initialFirstAmount;
        $this->list_of_banks = [
            'Mandiri' => 'mandiri',
            'BSI' => 'bsi',
            'BCA' => 'bca',
            'Danamon' => 'danamon',
            'BNI' => 'bni',
            'BRI' => 'bri',
        ];
        $this->list_of_applications = [
            'GOPAY' => 'gopay',
            'Tokopedia' => 'tokped',
            'DANA' => 'dana',
            'BliBli' => 'blibli',
            'LINK AJA' => 'linkaja',
            'Bayarind' => 'bayarind',
            'KASPRO' => 'kaspro',
            'Mobile Pulsa' => 'mobilepulsa',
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

    public function choosePaymentMethod()
    {
        $this->toggleModal = true;
    }

    public function setMerchant($merchant)
    {
        $this->selected_merchant = $merchant;
        $this->toggleModal = false;
    }

    public function pay()
    {
        $purchased_test_response = $this->purchasedTestService->createPurchasedTest(
            $this->testId,
            $this->quantity,
            $this->selected_merchant,
            $this->totalAmount,
        );

        if ($purchased_test_response === 'Payment Failed!') {
            $this->dispatch('payment failed');
            return;
        }

        $this->redirectRoute('digital-psychotest/{id}/detail/payment', $this->testId, navigate: true);
    }
};
?>

<section
    x-data="{ isDetailModalOpen: false }"
    class="flex w-full flex-wrap gap-x-9 gap-y-16 p-5"
    :class="isDetailModalOpen && 'overflow-hidden max-h-screen'"
>
    <blockquote class="w-full">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 font-quicksand text-3xl font-bold text-black-ui">Konfirmasi</h2>

        <menu class="flex flex-row items-center justify-center gap-0">
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-blue-ui text-white">
                        1
                    </span>
                    <hr class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Konfirmasi</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-gray-100 text-gray-800">
                        2
                    </span>
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Pembayaran</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-gray-100 text-gray-800">
                        3
                    </span>
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Selesai</p>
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
                        <p class="text-sm font-normal text-secondary-gray">Kode Tes : {{ $test->code }}</p>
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
                    <p class="whitespace-nowrap text-xs font-normal">Subtes</p>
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
                        class="h-[46px] w-[102px] rounded-md border border-blue-ui bg-transparent text-[15px] font-semibold text-blue-ui"
                    >
                        Detil Tes
                    </button>
                </div>
            </div>
        </div>
    </article>

    <article
        id="detail-modal"
        class="absolute left-0 top-0 z-10 hidden h-screen w-full place-items-center bg-black/30 backdrop-blur-md"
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
                        <dt class="font-semibold">Total Waktu</dt>
                        <dd class="text-sm">{{ $test->duration }} menit</dd>
                    </div>
                </dl>
            </div>

            <div class="col-span-8">
                <h2 class="leading mt-3 font-quicksand text-3xl font-bold text-black-ui">
                    {{ $test->name }}
                </h2>

                <div class="flex flex-col gap-y-5">
                    <h4 class="mt-6 inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
                        Detil Tes
                        <hr class="w-full" />
                    </h4>
                    <p class="text-[15px] text-gray-500">
                        {{ $test->description }}
                    </p>
                    <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
                        Jadwal Tes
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
                        Teknis Pelaksanaan
                        <hr class="w-full" />
                    </h4>

                    <x-technical-implementation class="text-[15px]" />
                </div>
            </div>
        </div>
    </article>

    <article class="flex-1">
        <p class="text-base font-medium">Rincian</p>
        <ul class="my-4 divide-y overflow-hidden rounded-xl border">
            <li class="flex justify-between bg-white px-4 py-3 text-base font-medium">
                Jumlah
                <div class="flex gap-4">
                    @if (! empty($B2BRoles))
                        <div
                            class="cursor-pointer rounded-lg border border-soft-grey p-1 shadow-sm"
                            wire:click="minusQuantity"
                        >
                            <x-icon-minus-counter />
                        </div>
                    @endif

                    <span>{{ $quantity }}</span>

                    @if (! empty($B2BRoles))
                        <div
                            class="cursor-pointer rounded-lg border border-soft-grey p-1 shadow-sm"
                            wire:click="addQuantity"
                        >
                            <x-icon-plus-counter />
                        </div>
                    @endif
                </div>
            </li>
            <li class="flex justify-between bg-white px-4 py-3 text-base font-medium">
                Harga
                <span>@currency($test->price)</span>
            </li>
            <li class="flex justify-between bg-white px-4 py-3 text-base font-medium">
                Ppn 10%
                <span>@currency($test->price / 10)</span>
            </li>
            <li class="flex justify-between bg-slate-50 px-4 py-3 text-base font-bold">
                Total Bayar
                <span class="text-xl text-blue-ui">
                    @currency($totalAmount)
                </span>
            </li>
        </ul>

        <div class="flex flex-col gap-2">
            <p class="text-base font-medium">Pilih Pembayaran</p>
            <div class="flex gap-4">
                <div class="flex-1 rounded-md border bg-white px-4 py-3.5 shadow-text-input">
                    @if ($selected_merchant == null)
                        <span class="text-secondary-gray">Belum dipilih</span>
                    @endif

                    @if ($selected_merchant != null)
                        <span>Akun Virtual - {{ $selected_merchant }}</span>
                    @endif
                </div>
                <div class="m-auto flex items-center justify-center">
                    <x-buttons.primary-button
                        wire:click="choosePaymentMethod"
                        class="h-fit w-fit rounded-lg border border-blue-ui bg-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                    >
                        Pilih Metode
                    </x-buttons.primary-button>
                </div>
            </div>
        </div>

        <div class="ml-auto mt-7 flex w-fit items-center gap-x-2">
            <button
                x-on:click="history.back()"
                class="transition-300 block rounded-lg px-6 py-3.5 font-semibold text-gray-500 hover:bg-gray-200"
            >
                Batal
            </button>
            <x-buttons.primary-button
                disabled="{{$selected_merchant == null}}"
                class="block bg-blue-ui px-6 py-3.5 text-white hover:bg-blue-600"
                type="button"
                wire:click="pay"
            >
                Bayar
            </x-buttons.primary-button>
        </div>
    </article>

    @if ($this->toggleModal)
        <div
            class="absolute bottom-0 left-0 right-0 top-0 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-0"
        >
            <div
                class="rouded-xl thin-scrollbar flex h-[75%] w-[70%] max-w-[70%] flex-col gap-5 overflow-auto rounded-xl bg-white px-[50px] py-10"
                onclick="event.stopPropagation()"
            >
                <p class="text-center font-quicksand text-2xl font-bold">
                    {{ __('Pilih Metode Pembayaran') }}
                </p>
                <div class="flex flex-col gap-[30px]">
                    <div class="flex gap-5">
                        <div class="flex flex-col gap-1">
                            <p>QR Code</p>
                            <div
                                wire:click="setMerchant('QRIS')"
                                class="transition-300 flex h-[112px] w-[152px] max-w-[152px] cursor-pointer items-center justify-center rounded-xl border-2 border-[#EBF0EE] bg-[#FCFCFC] px-5 py-5 hover:border-blue-ui hover:bg-blue-100"
                            >
                                <x-icon-qris class="h-40 w-40" />
                            </div>
                        </div>
                        <div class="flex flex-col gap-1">
                            <p>Retail</p>
                            <div class="flex gap-3">
                                <div
                                    wire:click="setMerchant('Indomart')"
                                    class="transition-300 flex h-[112px] w-[152px] max-w-[152px] cursor-pointer items-center justify-center rounded-xl border-2 border-[#EBF0EE] bg-[#FCFCFC] px-5 py-5 hover:border-blue-ui hover:bg-blue-100"
                                >
                                    <x-icon-indomart class="h-40 w-40" value="indomart" />
                                </div>
                                <div
                                    wire:click="setMerchant('Alfamart')"
                                    class="transition-300 flex h-[112px] w-[152px] max-w-[152px] cursor-pointer items-center justify-center rounded-xl border-2 border-[#EBF0EE] bg-[#FCFCFC] px-5 py-5 hover:border-blue-ui hover:bg-blue-100"
                                >
                                    <x-icon-alfamart class="h-40 w-40" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-5">
                        <div class="flex flex-col flex-wrap gap-1">
                            <p>Bank</p>
                            <div class="flex flex-wrap gap-3">
                                @foreach ($list_of_banks as $key => $bank)
                                    <div
                                        wire:key="{{ $key }}"
                                        wire:click="setMerchant('{{ $key }}')"
                                        class="transition-300 flex h-[112px] w-[152px] max-w-[152px] cursor-pointer items-center justify-center rounded-xl border-2 border-[#EBF0EE] bg-[#FCFCFC] px-5 py-5 hover:border-blue-ui hover:bg-blue-100"
                                    >
                                        <x-dynamic-component :component="'icon-' . $bank" class="h-40 w-40" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-5">
                        <div class="flex flex-col flex-wrap gap-1">
                            <p>Aplikasi</p>
                            <div class="flex flex-wrap gap-3">
                                @foreach ($list_of_applications as $key => $application)
                                    <div
                                        wire:key="{{ $key }}"
                                        wire:click="setMerchant('{{ $key }}')"
                                        class="transition-300 flex h-[112px] w-[152px] max-w-[152px] cursor-pointer items-center justify-center rounded-xl border-2 border-[#EBF0EE] bg-[#FCFCFC] px-5 py-5 hover:border-blue-ui hover:bg-blue-100"
                                    >
                                        <x-dynamic-component :component="'icon-' . $application" class="h-40 w-40" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</section>

@script
    <script>
        Livewire.on('payment failed', () => {
            alert('Tes tidak dapat dibeli.');
        });
    </script>
@endscript
