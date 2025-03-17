<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Services\TestPaymentService;
use App\Services\DateService;
use App\Services\UserPermissionsService;

new #[Layout('layouts.app')] class extends Component {
    private $testPaymentService;
    private $dateService;
    private $userPermissionService;

    public $tab;
    public $tabSelected;
    public $B2B_roles;

    public $detailModalState = false;
    public $modalData = [];
    public $modalType = 'test_detail';

    public $list_of_test = [];
    public $list_of_paid_test = [];
    public $list_of_provisioned_test = [];
    public $isDetailModalOpen = false;

    public $scheduled_test;
    public function boot()
    {
        $this->testPaymentService = new TestPaymentService();
        $this->dateService = new DateService();
        $this->userPermissionService = new UserPermissionsService();
    }

    public function mount()
    {
        $this->B2B_roles = $this->userPermissionService->checkUserRole(['B2B Admin', 'B2B User']);

        $this->list_of_test = $this->B2B_roles
            ? $this->testPaymentService->getAllCompanyPurchasedTest()
            : $this->testPaymentService->getAllPurchasedTestUser();

        $this->list_of_paid_test = array_filter($this->list_of_test, function ($item) {
            return $item->status === 'paid';
        });

        $this->list_of_provisioned_test = array_filter($this->list_of_test, function ($item) {
            return $item->status === 'provisioned';
        });

        $this->tab = [
            (object) [
                'key' => 'all',
                'label' => __('Semua Tes'),
                'icon' => 'list-todo-white',
                'counter' => false,
            ],
            (object) [
                'key' => 'provisioned',
                'label' => __('Proses Bayar'),
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'total_data' => count($this->list_of_provisioned_test),
            ],
            (object) [
                'key' => 'paid',
                'label' => __('Lunas'),
                'icon' => 'check-square',
                'counter' => true,
                'counterColor' => '#CCFBF1',
                'textCounterColor' => '#115E59',
                'total_data' => count($this->list_of_paid_test),
            ],
        ];

        $this->tabSelected = $this->tab[0]->key;
    }

    public function getScheduledDates($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    public function getScheduledTimes($start_time, $end_time)
    {
        return $this->dateService->getFormattedTimes($start_time, $end_time);
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;

        if ($this->tabSelected === 'all') {
            $all_tests = $this->B2B_roles
                ? $this->testPaymentService->getAllCompanyPurchasedTest()
                : $this->testPaymentService->getAllPurchasedTestUser();

            $this->list_of_test = $all_tests;
        }

        if ($this->tabSelected === 'provisioned') {
            $all_tests = $this->B2B_roles
                ? $this->testPaymentService->getAllCompanyPurchasedTest()
                : $this->testPaymentService->getAllPurchasedTestUser();

            $filtered_tests = array_filter($all_tests, function ($item) {
                return $item->status === 'provisioned';
            });

            $this->list_of_test = $filtered_tests;
        }

        if ($this->tabSelected === 'paid') {
            $all_tests = $this->B2B_roles
                ? $this->testPaymentService->getAllCompanyPurchasedTest()
                : $this->testPaymentService->getAllPurchasedTestUser();

            $filtered_tests = array_filter($all_tests, function ($item) {
                return $item->status === 'paid';
            });

            $this->list_of_test = $filtered_tests;
        }
    }

    #[On('search something')]
    function search($query)
    {
        if ($this->tabSelected === 'all') {
            $all_tests = $this->B2B_roles
                ? $this->testPaymentService->getAllCompanyPurchasedTest()
                : $this->testPaymentService->getAllPurchasedTestUser();

            $filtered_tests = array_filter($all_tests, function ($item) use ($query) {
                return strpos(strtolower($item->name), strtolower($query)) !== false;
            });

            $this->list_of_test = $filtered_tests;

            $this->tab[0]->total_data = count($this->list_of_test);
        }

        if ($this->tabSelected === 'provisioned') {
            $all_tests = $this->B2B_roles
                ? $this->testPaymentService->getAllCompanyPurchasedTest()
                : $this->testPaymentService->getAllPurchasedTestUser();

            $filtered_tests = array_filter($all_tests, function ($item) use ($query) {
                return strpos(strtolower($item->name), strtolower($query)) !== false && $item->status === 'provisioned';
            });

            $this->list_of_test = $filtered_tests;

            $this->tab[1]->total_data = count($this->list_of_test);
        }

        if ($this->tabSelected === 'paid') {
            $all_tests = $this->B2B_roles
                ? $this->testPaymentService->getAllCompanyPurchasedTest()
                : $this->testPaymentService->getAllPurchasedTestUser();

            $filtered_tests = array_filter($all_tests, function ($item) use ($query) {
                return strpos(strtolower($item->name), strtolower($query)) !== false && $item->status === 'paid';
            });

            $this->list_of_test = $filtered_tests;

            $this->tab[2]->total_data = count($this->list_of_test);
        }
    }

    public function modalHandler($type = null, $transaction_code = null)
    {
        $this->detailModalState = ! $this->detailModalState;

        $this->modalType = $type;
        if (is_null($type)) {
            $this->modalType = $type;
            return;
        }

        array_filter($this->list_of_test, function ($item) use ($transaction_code) {
            if ($item->transaction_code === $transaction_code) {
                $this->modalData = $item;

                if (isset($item->list_purchased_test)) {
                    $this->modalData->total_duration = array_reduce(
                        $item->list_purchased_test,
                        function ($carry, $item) {
                            return $carry + $item->duration;
                        },
                        0,
                    );
                } else {
                    $this->modalData->total_duration = $item->duration;
                }
                $this->dispatch('show payment transaction modal', $item->due_date);
            }
        });
    }

    public function showScheduleDetailModal(string $scheduled_test_id)
    {
        $this->isDetailModalOpen = true;
        $this->scheduled_test = array_values(
            array_filter($this->modalData->list_purchased_test, function ($item) use ($scheduled_test_id) {
                return $item->id === $scheduled_test_id;
            }),
        )[0];
        return $this->scheduled_test;
    }

    public function getScheduledDate($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    public function getScheduledTime($start_time, $end_time)
    {
        return $this->dateService->getFormattedTimes($start_time, $end_time);
    }

    public function getPaymentStatus($item)
    {
        if ($item->status === 'provisioned') {
            return __('Menunggu Pembayaran');
        }
        if ($item->status === 'paid' || $item->status === 'conditional payment') {
            return __('Lunas');
        }
        if ($item->status === 'deleted') {
            return __('Batal');
        }
    }
};
?>

<div class="flex h-screen w-full flex-col overflow-y-auto pl-9 pr-[56px]">
    <h2 class="mb-6 pt-9 font-quicksand text-3xl font-bold">{{ __('Transaksi') }}</h2>
    <div class="flex h-auto w-full">
        <livewire:components.search placeholder="{{ __('Cari Nama Tes') }}" />
        <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
    </div>

    <div class="mt-10 flex w-full flex-1 flex-wrap gap-[30px] pb-5">
        @foreach ($this->list_of_test as $item)
            <div
                class="max-h-fit min-h-[500px] w-[316px] shrink-0 overflow-hidden rounded-lg border bg-white"
                wire:key="{{ $item->id }}"
            >
                <div
                    class="relative h-[200px] w-full bg-cover bg-center"
                    style="
                        background-image: url('{{ $item->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}');
                    "
                >
                    <x-badge
                        name="{{$this->getPaymentStatus($item)}}"
                        @class([
                            'absolute right-2 top-2',
                            'border-none bg-smooth-green text-tertiary-green py-1 pl-2 pr-3 text-sm' => $item->status === 'paid' || $item->status === 'conditional payment',
                            'border-none bg-soft-yellow py-1 pl-2 pr-3 text-sm text-medium-chocolate' => $item->status === 'provisioned',
                            'border-none bg-soft-red py-1 pl-2 pr-3 text-sm text-solid-red' => $item->status === 'deleted',
                        ])
                        isUseIcon
                    >
                        @if ($item->status === 'paid' || $item->status === 'conditional payment')
                            <x-icon-test-checklist class="m-auto h-4 w-4" />
                        @endif

                        @if ($item->status === 'provisioned')
                            <x-icon-hourglass class="m-auto h-4 w-4" />
                        @endif

                        @if ($item->status === 'deleted')
                            <x-icon-cross-red class="m-auto h-4 w-4" />
                        @endif
                    </x-badge>
                </div>
                <div class="flex w-full flex-col gap-y-4 p-5">
                    <div class="flex w-full items-center justify-between">
                        <p class="text-base font-semibold">{{ $item->name }}</p>
                        <x-bookmark-svg
                            width="20px"
                            height="20px"
                            fill="{{ $item->is_favorite ? '#1982D2' : '#FFFF' }}"
                            cursor="cursor-default"
                            stroke="#1982D2"
                        />
                    </div>

                    @if (! $item->is_package)
                        <div class="item flex w-full items-center gap-x-4">
                            <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                {{ __('Detail Transaksi') }}
                            </p>
                            <div class="h-[1px] w-full bg-slate-200"></div>
                        </div>

                        <div class="grid w-full grid-cols-2 gap-y-10 py-[10px]">
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                    {{ __('Jadwal Tes') }}
                                </p>
                                <p class="text-[13px] font-medium">
                                    @if (isset($item->start_time))
                                        {{ $this->dateService->getFormattedDates($item->start_time) }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                    {{ __('Waktu Pengerjaan') }}
                                </p>
                                <p class="text-[13px] font-medium">
                                    @if (isset($item->start_time))
                                        {{ $this->dateService->getFormattedTimes($item->start_time, $item->end_time) }}
                                    @else
                                        -
                                    @endif
                                </p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                    {{ __('Nomor Transaksi') }}
                                </p>
                                <p class="text-sm font-medium">{{ $item->transaction_code }}</p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                    {{ __('Tanggal Transaksi') }}
                                </p>
                                <p class="text-sm font-medium">
                                    {{ date_format(new DateTime($item->transaction_date), 'd/m/y') }}
                                </p>
                            </div>
                        </div>
                    @endif

                    @if ($item->is_package)
                        <p class="text-sm font-normal">
                            Paket Psikotest untuk {{ $item->name }} ini terdiri dari
                            {{ count($item->list_purchased_test) }} jenis tes.
                        </p>
                        @foreach ($item->list_purchased_test as $purchase_test)
                            <div
                                class="mb-[5px] w-full overflow-hidden rounded-lg bg-[#F7FBFF] px-3 py-[5px] outline-none outline outline-[#D4E5F5]"
                            >
                                <p class="mb-[5px] truncate text-sm font-medium">{{ $purchase_test->name }}</p>
                                <div class="inline-flex items-center">
                                    <x-icon-calendar-check-2 class="h-[13.3px] w-[13.3px]" />
                                    <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                        {{ $this->getScheduledDates($purchase_test->start_time) }}
                                    </p>
                                </div>
                                <div class="ms-[15px] inline-flex items-center">
                                    <x-icon-clock-5 class="h-[13.3px] w-[13.3px]" />
                                    <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                        {{ $this->getScheduledTimes($purchase_test->start_time, $purchase_test->end_time) }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <div class="h-[1px] w-full bg-soft-grey"></div>

                    <div class="flex w-full items-center justify-between">
                        <div>
                            <p class="text-xl font-semibold text-blue-ui">
                                @if (isset($item->amount))
                                    @currency($item->amount)
                                @else
                                    @currency(0)
                                @endif
                            </p>
                            <p class="text-[9px] italic text-secondary-gray">
                                {{ __('Termasuk Ppn 10%') }}
                            </p>
                        </div>

                        <x-buttons.primary-button
                            type="button"
                            wire:click="modalHandler('test_detail' , '{{ $item->transaction_code }}')"
                            class="transition-300 rounded-lg border border-blue-ui bg-transparent px-3 py-2 text-[14px] font-medium text-blue-ui hover:bg-blue-200"
                        >
                            {{ __('Detail Tes') }}
                        </x-buttons.primary-button>
                    </div>
                    <div class="h-[1px] w-full bg-soft-grey"></div>
                    <p
                        @class([
                            'w-full cursor-pointer text-center text-[12px] font-medium underline',
                        ])
                        wire:click="modalHandler('transaction_detail' , '{{ $item->transaction_code }}')"
                    >
                        {{ __('Detail Transaksi') }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    @if ($this->detailModalState)
        <div
            class="absolute left-0 z-20 flex h-screen w-full items-center justify-center bg-black/40"
            wire:click="modalHandler()"
        >
            <div
                class="thin-scrollbar flex h-fit w-[1024px] max-w-[1024px] gap-x-5 overflow-y-auto rounded-lg bg-white p-5"
                onclick="event.stopPropagation()"
            >
                <div class="flex h-full w-[330px] flex-col overflow-hidden rounded-lg">
                    <div
                        class="relative h-[200px] w-full bg-cover bg-center"
                        style="
                            background-image: url('{{ $this->modalData->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}');
                        "
                    ></div>
                    <div class="flex flex-1 flex-col gap-y-4 p-5">
                        @if ($this->modalType == 'transaction_detail')
                            @if (! $this->modalData->is_package)
                                <div>
                                    <h1 class="text-base font-semibold">{{ $this->modalData->name }}</h1>
                                    <p class="text-sm font-normal text-secondary-gray">
                                        {{ __('Kode Tes') }} : {{ $this->modalData->code }}
                                    </p>
                                </div>
                                <div class="flex w-full items-center gap-x-4">
                                    <p class="whitespace-nowrap text-xs font-normal">{{ __('Subtes') }}</p>
                                    <hr class="h-[1px] w-full bg-soft-grey" />
                                </div>
                                <div>
                                    @foreach ($this->modalData->subtests as $subtest)
                                        <ul
                                            wire:key="subtest-{{ $subtest->id }}"
                                            class="mb-2 h-fit list-disc text-[#1F2937] *:text-xs *:font-medium marker:text-secondary-gray"
                                        >
                                            <li class="mb-2 ml-8">{{ $subtest->name }}</li>
                                        </ul>
                                    @endforeach
                                </div>
                                <div class="flex w-full items-center gap-x-4">
                                    <p class="whitespace-nowrap text-xs font-normal">{{ __('Jadwal') }}</p>
                                    <hr class="h-[1px] w-full bg-soft-grey" />
                                </div>

                                <div class="flex w-full flex-col gap-y-2">
                                    <div class="flex gap-2">
                                        <x-icon-calendar-check-2 class="h-[16px] w-[16px]" />
                                        <p class="text-sm font-medium">
                                            {{ $this->dateService->getFormattedDates($this->modalData->start_time) }}
                                        </p>
                                    </div>
                                    <div class="flex gap-2">
                                        <x-icon-clock-5 class="h-[16px] w-[16px]" />
                                        <p class="text-sm font-medium">
                                            {{ $this->dateService->getFormattedTimes($this->modalData->start_time, $this->modalData->end_time) }}
                                        </p>
                                    </div>
                                </div>
                            @endif

                            @if ($this->modalData->is_package)
                                <p class="font-semibold">{{ __('Jenis Tes') }}</p>

                                <ul class="flex flex-col">
                                    @foreach ($this->modalData->list_purchased_test as $key => $purchased_test)
                                        <div
                                            wire:click="showScheduleDetailModal('{{ $purchased_test->id }}')"
                                            class="transition-300 mb-[10px] w-full cursor-pointer overflow-hidden rounded-lg bg-white px-3 py-[5px] outline outline-[1px] outline-[#D4E5F5] hover:bg-gray-100"
                                        >
                                            <p class="mb-[5px] truncate text-sm font-medium">
                                                {{ $purchased_test->name }}
                                            </p>
                                            <div class="inline-flex items-center">
                                                <x-icon-calendar-check-2 class="h-[13.3px] w-[13.3px]" />
                                                <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                                    {{ $this->dateService->getFormattedDates($purchased_test->start_time) }}
                                                </p>
                                            </div>
                                            <div class="ms-[15px] inline-flex items-center">
                                                <x-icon-clock-5 class="h-[13.3px] w-[13.3px]" />
                                                <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                                    {{ $this->dateService->getFormattedTimes($purchased_test->start_time, $purchased_test->end_time) }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </ul>

                                <div>
                                    <p class="font-semibold">{{ __('Total Waktu') }}</p>
                                    <p>± {{ $this->modalData->total_duration }} {{ __('Menit') }}</p>
                                </div>
                            @endif
                        @else
                            @if (! $this->modalData->is_package)
                                <p class="text-base font-semibold">{{ __('Subtes') }}</p>
                                <div>
                                    @foreach ($this->modalData->subtests as $subtest)
                                        <ul
                                            wire:key="subtest-{{ $subtest->id }}"
                                            class="mb-2 h-fit list-disc border-b text-[#1F2937] *:text-xs *:font-medium marker:text-secondary-gray"
                                        >
                                            <li class="mb-2 ml-8">{{ $subtest->name }}</li>
                                        </ul>
                                    @endforeach
                                </div>
                                <p class="text-base">{{ __('Total Waktu') }}</p>
                                <p class="font-bold text-[#1F2937]">
                                    ± {{ $this->modalData->duration }} {{ __('Menit') }}
                                </p>
                            @endif

                            @if ($this->modalData->is_package)
                                <p class="font-semibold">Jenis Tes</p>

                                <ul class="flex flex-col">
                                    @foreach ($this->modalData->list_purchased_test as $key => $purchased_test)
                                        <div
                                            wire:click="showScheduleDetailModal('{{ $purchased_test->id }}')"
                                            class="transition-300 mb-[10px] w-full cursor-pointer overflow-hidden rounded-lg bg-white px-3 py-[5px] outline outline-[1px] outline-[#D4E5F5] hover:bg-gray-100"
                                        >
                                            <p class="mb-[5px] truncate text-sm font-medium">
                                                {{ $purchased_test->name }}
                                            </p>
                                            <div class="inline-flex items-center">
                                                <x-icon-calendar-check-2 class="h-[13.3px] w-[13.3px]" />
                                                <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                                    {{ $this->dateService->getFormattedDates($purchased_test->start_time) }}
                                                </p>
                                            </div>
                                            <div class="ms-[15px] inline-flex items-center">
                                                <x-icon-clock-5 class="h-[13.3px] w-[13.3px]" />
                                                <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                                    {{ $this->dateService->getFormattedTimes($purchased_test->start_time, $purchased_test->end_time) }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </ul>

                                <div>
                                    <p class="font-semibold">Total Waktu</p>
                                    <p>± {{ $this->modalData->total_duration }} menit</p>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                <div class="flex flex-1 flex-col">
                    <div class="flex w-full items-center justify-between">
                        <p class="font-quicksand text-[30px] font-semibold">
                            {{ $this->modalType == 'transaction_detail' ? __('Detail Transaksi') : $this->modalData->name }}
                        </p>
                        @if ($this->modalType == 'transaction_detail')
                            <x-badge
                                name="{{$this->getPaymentStatus($this->modalData)}}"
                                @class([
                                    'm-auto',
                                    'border-none bg-smooth-green text-tertiary-green py-1 pl-2 pr-3 text-sm' => $this->modalData->status === 'paid' || $this->modalData->status === 'conditional payment',
                                    'border-none bg-soft-yellow py-1 pl-2 pr-3 text-sm text-medium-chocolate' => $this->modalData->status === 'provisioned',
                                    'border-none bg-soft-red py-1 pl-2 pr-3 text-sm text-solid-red' => $item->status === 'deleted',
                                ])
                                isUseIcon
                            >
                                @if ($this->modalData->status === 'paid' || $this->modalData->status === 'conditional payment')
                                    <x-icon-test-checklist class="m-auto h-4 w-4" />
                                @endif

                                @if ($this->modalData->status === 'provisioned')
                                    <x-icon-hourglass class="m-auto h-4 w-4" />
                                @endif

                                @if ($this->modalData->status === 'deleted')
                                    <x-icon-cross-red class="m-auto h-4 w-4" />
                                @endif
                            </x-badge>
                        @endif
                    </div>

                    @if ($this->modalType == 'transaction_detail')
                        <div class="grid h-[184px] w-full grid-cols-3 gap-y-3 py-[10px]">
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                    {{ __('Nama') }}
                                </p>
                                <p class="text-sm font-medium">{{ $this->modalData->user_name }}</p>
                            </div>
                            @if ($this->modalData->company_name !== null)
                                <div class="col-span-2">
                                    <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                        {{ __('Perusahaan') }}
                                    </p>
                                    <p class="text-sm font-medium">{{ $this->modalData->company_name }}</p>
                                </div>
                            @endif

                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                    {{ __('Nomor Transaksi') }}
                                </p>
                                <p class="text-sm font-medium">{{ $this->modalData->transaction_code }}</p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                    {{ __('Tanggal Transaksi') }}
                                </p>
                                <p class="text-sm font-medium">
                                    {{ date_format(new DateTime($this->modalData->transaction_date), 'd/m/y') }}
                                </p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                    {{ __('Nomor Tagihan') }}
                                </p>
                                <p class="text-sm font-medium">{{ $this->modalData->transaction_number }}</p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                    {{ __('Metode Pembayaran') }}
                                </p>
                                <p class="text-sm font-medium">
                                    {{ $this->modalData->payment_method }}
                                </p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                    {{ __('Akun Virtual') }}
                                </p>
                                <p class="text-sm font-medium">{{ $this->modalData->virtual_account }}</p>
                            </div>

                            @if ($this->modalData->status === 'paid')
                                <div class="">
                                    <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                        {{ __('Tanggal Pembayaran') }}
                                    </p>
                                    <p class="text-sm font-medium">
                                        @if (isset($this->modalData->payment_date))
                                            {{ date_format(new DateTime($this->modalData->payment_date), 'd/m/y') }}
                                        @else
                                            -
                                        @endif
                                    </p>
                                </div>
                            @else
                                <div>
                                    @if ($this->modalData->payment_method !== 'TRANSFER/TUNAI')
                                        <p class="whitespace-nowrap text-xs font-medium text-light-grey">
                                            Batas Waktu Pembayaran
                                        </p>
                                        <p id="duedate-counter" class="text-sm font-medium text-blue-ui">--:--:--</p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="mt-[10px] h-[1px] w-full bg-soft-grey"></div>

                        <div class="flex flex-col gap-4">
                            <ul
                                class="mt-[30px] grid h-[240px] w-full grid-rows-5 overflow-hidden rounded-xl border *:border-b *:px-[16px] *:py-3"
                            >
                                <li class="flex justify-between">
                                    <p>{{ __('Jumlah') }}</p>
                                    <p>{{ $this->modalData->quantity }}</p>
                                </li>
                                <li class="flex justify-between">
                                    <p>{{ __('Harga') }}</p>
                                    <p>@currency($this->modalData->basic_price)</p>
                                </li>
                                <li class="flex justify-between">
                                    <p>Ppn 10%</p>
                                    <p>@currency($this->modalData->basic_price / 10)</p>
                                </li>
                                <li class="flex justify-between">
                                    <p>{{ __('Diskon') }}</p>
                                    <p>@currency(0)</p>
                                </li>
                                <li class="flex justify-between border-b-0 bg-[#F8FAFC] px-[16px] py-3 font-bold">
                                    <p>{{ __('Total Bayar') }}</p>
                                    <p class="text-[20px] text-blue-ui">
                                        @if (isset($this->modalData->amount))
                                            @currency($this->modalData->amount)
                                        @else
                                            @currency(0)
                                        @endif
                                    </p>
                                </li>
                            </ul>
                            @if ($this->modalData->status !== 'deleted')
                                <div class="flex w-full items-end justify-end font-bold">
                                    <button
                                        class="transition-300 rounded-lg bg-blue-ui px-3 py-2 text-sm text-white hover:bg-slightly-dark-blue-ui"
                                    >
                                        {{ __('Cek Status Pembayaran') }}
                                    </button>
                                </div>
                            @endif
                        </div>
                    @else
                        @if (! $this->modalData->is_package)
                            <div class="*:mb-5">
                                <div class="mt-6 flex w-full items-center gap-x-2">
                                    <p class="text[#1F2937] whitespace-nowrap text-base font-medium">
                                        {{ __('Detail Tes') }}
                                    </p>
                                    <div class="h-[1px] w-full bg-soft-grey"></div>
                                </div>
                                <p
                                    class="thin-scrollbar max-h-[130px] w-[90%] overflow-y-auto text-sm text-secondary-gray"
                                >
                                    {{ $this->modalData->description }}
                                </p>
                                <div class="gap-x-102 flex w-full items-center">
                                    <p class="text[#1F2937] whitespace-nowrap text-base font-medium">
                                        {{ __('Perkiraan Jadwal Tes') }}
                                    </p>
                                    <div class="h-[1px] w-full bg-soft-grey"></div>
                                </div>
                                <div class="flex w-full gap-x-5 *:items-center *:gap-x-2">
                                    <div class="flex">
                                        <x-icon-calendar-check-2 class="h-[16px] w-[16px]" />
                                        <p class="text-sm font-medium">
                                            {{ $this->dateService->getFormattedDates($this->modalData->start_time) }}
                                        </p>
                                    </div>
                                    <div class="flex">
                                        <x-icon-clock-5 class="h-[16px] w-[16px]" />
                                        <p class="text-sm font-medium">
                                            {{ $this->dateService->getFormattedTimes($this->modalData->start_time, $this->modalData->end_time) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="gap-x-102 flex w-full items-center">
                                    <p class="text[#1F2937] whitespace-nowrap text-base font-medium">
                                        {{ __('Teknis Pelaksanaan') }}
                                    </p>
                                    <div class="h-[1px] w-full bg-soft-grey"></div>
                                </div>
                                <x-technical-implementation class="w-[90%] flex-1 text-sm" />
                            </div>
                        @endif

                        @if ($this->modalData->is_package)
                            <div class="*:mb-5">
                                <div class="mt-6 flex w-full items-center gap-x-2">
                                    <p class="text[#1F2937] whitespace-nowrap text-base font-medium">Detail Paket</p>
                                    <div class="h-[1px] w-full bg-soft-grey"></div>
                                </div>
                                <p
                                    class="thin-scrollbar max-h-[130px] w-[90%] overflow-y-auto text-sm text-secondary-gray"
                                >
                                    {!! $this->modalData->description !!}
                                </p>

                                <div class="gap-x-102 flex w-full items-center">
                                    <p class="text[#1F2937] whitespace-nowrap text-base font-medium">
                                        {{ __('Teknis Pelaksanaan') }}
                                    </p>
                                    <div class="h-[1px] w-full bg-soft-grey"></div>
                                </div>
                                <x-technical-implementation class="w-[90%] flex-1 text-sm" />
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if ($this->isDetailModalOpen)
        <article
            x-data="{ isDetailModalOpen: $wire.entangle('isDetailModalOpen') }"
            :class="isDetailModalOpen && 'overflow-hidden max-h-screen'"
            id="detail-modal"
            class="absolute left-0 top-0 z-20 hidden max-h-fit min-h-screen w-full place-items-center bg-black/40"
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
    @endif

    <livewire:components.chat-drawer />
</div>

@script
    <script>
        Livewire.on('show payment transaction modal', (due_date) => {
            const deadline = new Date(due_date);

            function updateCountdown() {
                const now = new Date();
                const timeRemaining = deadline - now;

                if (timeRemaining > 0) {
                    const totalHours = Math.floor(timeRemaining / (1000 * 60 * 60));
                    const minutes = Math.floor((timeRemaining % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((timeRemaining % (1000 * 60)) / 1000);

                    const counterElement = document.getElementById('duedate-counter');
                    if (counterElement) {
                        document.getElementById('duedate-counter').textContent =
                            `${totalHours.toString().padStart(2, '0')}:` +
                            `${minutes.toString().padStart(2, '0')}:` +
                            `${seconds.toString().padStart(2, '0')}`;
                    }
                } else {
                    document.getElementById('duedate-counter').textContent = '00:00:00';
                    clearInterval(timer);
                }
            }

            if ($wire.modalData.payment_method !== '-' && $wire.modalData.payment_method !== 'TRANSFER/TUNAI') {
                const timer = setInterval(updateCountdown, 1000);
                updateCountdown();
            }
        });
    </script>
@endscript
