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
    public $PractitionerRoles;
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
    public $isDetailModalOpen = false;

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
        $this->test = $this->digitalPsychotestService->getTestPackageDetailById($this->testId);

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

        $this->B2BRoles = $this->userPermissionService->checkUserRole(['B2B Admin', 'B2B User']);
        $this->PractitionerRoles = $this->userPermissionService->checkUserRole(['Practitioner']);
        $this->quantity = 1;
        $this->initialFirstAmount = $this->test->price + $this->test->price / 10;
        $this->totalAmount = $this->initialFirstAmount;
        $this->list_of_banks = [
            'Mandiri' => 'mandiri',
            'BSI' => 'bsm',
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
        $list_of_scheduled_test_ids = [];
        foreach ($this->test->list_scheduled_test as $scheduled_test) {
            $list_of_scheduled_test_ids[] = $scheduled_test->id;
        }

        if ((int) $this->test->price > 0 && $this->selected_merchant !== 'Transfer/Tunai') {
            $purchased_test_response = $this->purchasedTestService->createPurchasedTestWithPackage(
                $this->test->parent_test_package_id,
                $list_of_scheduled_test_ids,
                $this->quantity,
                $this->selected_merchant,
                $this->totalAmount,
                $this->test->name,
                $this->selected_merchant,
            );

            if ($purchased_test_response === 'Payment Failed!') {
                $this->dispatch('payment failed');
                return;
            }

            $this->redirectRoute('digital-psychotest/package/{id}/detail/payment', $this->testId, navigate: true);
        }

        if ((int) $this->test->price > 0 && $this->selected_merchant === 'Transfer/Tunai') {
            $this->purchasedTestService->createPurchasedTestPackageWithManualTransfer(
                $this->test->parent_test_package_id,
                $list_of_scheduled_test_ids,
                $this->quantity,
                $this->totalAmount,
                $this->test->name,
            );
            $this->redirectRoute(
                'digital-psychotest/package/{id}/detail/manual-payment',
                $this->testId,
                navigate: true,
            );
        }

        if ((int) $this->test->price === 0) {
            $this->purchasedTestService->createPurchasedTestWithPackageFree(
                $this->test->parent_test_package_id,
                $list_of_scheduled_test_ids,
                $this->quantity,
                $this->test->name,
            );
            return $this->redirectRoute('digital-psychotest/package/{id}/detail/status', $this->testId, navigate: true);
        }
    }
};
?>

<section
    class="flex w-full flex-wrap gap-x-9 gap-y-16 p-5"
    x-data="{ isDetailModalOpen: $wire.entangle('isDetailModalOpen') }"
    :class="isDetailModalOpen && 'overflow-hidden max-h-screen'"
>
    <blockquote class="w-full">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 font-quicksand text-3xl font-bold text-black-ui">{{ __('Konfirmasi') }}</h2>

        <menu class="flex flex-row items-center justify-center gap-0">
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-blue-ui text-white">
                        1
                    </span>
                    <hr class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">{{ __('Konfirmasi') }}</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-gray-100 text-gray-800">
                        2
                    </span>
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">{{ __('Pembayaran') }}</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                    <span class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-gray-100 text-gray-800">
                        3
                    </span>
                    <hr class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">{{ __('Selesai') }}</p>
            </li>
        </menu>
    </blockquote>

    <div class="flex flex-1 gap-10">
        <div class="w-[400px] max-w-[400px]">
            <figure class="overflow-clip rounded-xl">
                <picture>
                    <source
                        media="(width >= 0px)"
                        srcset="
                            {{ $test->thumbnail === null || $test->thumbnail === '' ? '/private/companies/company_default_thumbnail.jpg' : $test->thumbnail }}
                        "
                    />
                    <img
                        class="ronded-xl h-fit w-full object-cover"
                        src="{{ $test->thumbnail === null || $test->thumbnail === '' ? '/private/companies/company_default_thumbnail.jpg' : $test->thumbnail }}"
                        alt="Thumbnail - {{ $test->name }}"
                    />
                </picture>
            </figure>

            <dl class="flex flex-col flex-wrap gap-y-4 p-5">
                <dt>
                    <p class="font-semibold">{{ ucwords($test->name) }}</p>
                </dt>
                <dt class="text-secondary-gray">
                    {!! substr($test->description, 0, 100) !!}
                </dt>
                <div class="flex w-full items-center gap-x-4">
                    <dt class="whitespace-nowrap text-sm font-normal">{{ __('Jenis Tes') }}</dt>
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
                    <dt class="font-semibold">{{ __('Total Waktu') }}</dt>
                    <dd>± {{ $test->total_duration }} {{ __('Menit') }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex-1">
            <p class="text-base font-medium">{{ __('Rincian') }}</p>
            <ul class="my-4 divide-y overflow-hidden rounded-xl border">
                <li class="flex justify-between bg-white px-4 py-3 text-base font-medium">
                    {{ __('Jumlah') }}
                    <div class="flex gap-4">
                        @if (! empty($B2BRoles) || ! empty($PractitionerRoles))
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
                        @endif

                        <span>{{ $quantity }}</span>

                        @if (! empty($B2BRoles) || ! empty($PractitionerRoles))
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
                    {{ __('Harga') }}
                    <span>@currency($test->price)</span>
                </li>
                <li class="flex justify-between bg-white px-4 py-3 text-base font-medium">
                    {{ __('Ppn') }} 10%
                    <span>@currency($test->price / 10)</span>
                </li>
                <li class="flex justify-between bg-slate-50 px-4 py-3 text-base font-bold">
                    {{ __('Total Bayar') }}
                    <span class="text-xl text-blue-ui">
                        @currency($totalAmount)
                    </span>
                </li>
            </ul>

            @if ($test->price > 0)
                <div class="flex flex-col gap-2">
                    <p class="text-base font-medium">{{ __('Pilih Pembayaran') }}</p>
                    <div class="flex gap-4">
                        <div class="flex-1 rounded-md border bg-white px-4 py-3.5 shadow-text-input">
                            @if ($selected_merchant == null)
                                <span class="text-secondary-gray">{{ __('Belum dipilih') }}</span>
                            @endif

                            @if ($selected_merchant != null)
                                <span>{{ __('Akun Virtual') }} - {{ $selected_merchant }}</span>
                            @endif
                        </div>
                        <div class="m-auto flex items-center justify-center">
                            <x-buttons.primary-button
                                wire:click="choosePaymentMethod"
                                class="h-fit w-fit rounded-lg border border-blue-ui bg-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                            >
                                {{ __('Pilih Metode') }}
                            </x-buttons.primary-button>
                        </div>
                    </div>
                </div>
            @endif

            <div class="ml-auto mt-7 flex w-fit items-center gap-x-2">
                <button
                    x-on:click="history.back()"
                    class="transition-300 block rounded-lg px-6 py-2 font-semibold text-gray-500 hover:bg-gray-200"
                >
                    {{ __('Batal') }}
                </button>
                <x-buttons.primary-button
                    disabled="{{$selected_merchant == null && $test->price === 0}}"
                    class="block bg-blue-ui px-6 py-2 text-white hover:bg-slightly-dark-blue-ui"
                    type="button"
                    wire:click="pay"
                    wire:loading.attr="disabled"
                >
                    {{ __('Bayar') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>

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
                        <dt class="font-semibold">{{ __('Subtes') }}</dt>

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
                            <dt class="font-semibold">{{ __('Total Waktu') }}</dt>

                            <dd class="text-sm">{{ $scheduled_test->duration }} {{ __('Menit') }}</dd>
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

    @if ($this->toggleModal)
        <div class="absolute bottom-0 left-0 right-0 top-0 flex h-auto w-full items-center justify-center bg-black/30">
            <div
                class="thin-scrollbar flex h-auto w-[70%] max-w-[70%] flex-col gap-5 overflow-auto rounded-xl bg-white px-[50px] py-10"
                onclick="event.stopPropagation()"
            >
                <p class="text-center font-quicksand text-2xl font-bold">
                    {{ __('Pilih Metode Pembayaran') }}
                </p>
                <div class="flex flex-col gap-[30px]">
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

                                <div
                                    wire:click="setMerchant('Transfer/Tunai')"
                                    class="transition-300 flex h-[112px] w-[152px] max-w-[152px] cursor-pointer items-center justify-center rounded-xl border-2 border-[#EBF0EE] bg-[#FCFCFC] px-5 py-5 hover:border-blue-ui hover:bg-blue-100"
                                >
                                    {{ __('Transfer/Tunai') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <livewire:components.chat-drawer />
</section>

@script
    <script>
        Livewire.on('payment failed', () => {
            alert('Tes tidak dapat dibeli.');
        });
    </script>
@endscript
