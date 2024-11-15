<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Reactive;
use App\Services\UserPermissionsService;
use App\Services\TestMonitoringService;
use App\Services\DateService;

new #[Layout('layouts.app')] class extends Component {
    private $testMonitoringService;
    private $dateService;
    private $userPermissionService;

    public $isUIRoles;
    public $isB2BRoles;
    public string $selectedCompany = 'Semua Klien';

    public array $list_of_purchased_test;

    public function boot(
        TestMonitoringService $testMonitoringService,
        DateService $dateService,
        UserPermissionsService $userPermissionService,
    ) {
        $this->testMonitoringService = $testMonitoringService;
        $this->dateService = $dateService;
        $this->userPermissionService = $userPermissionService;
    }

    public function mount()
    {
        $this->isUIRoles = $this->userPermissionService->checkUserRole(['Super Admin', 'Admin ', 'Staff']);
        $this->isB2BRoles = $this->userPermissionService->checkUserRole(['B2B Admin', 'B2B User']);

        if ($this->isUIRoles) {
            $this->list_of_purchased_test = $this->testMonitoringService->getPurchasedTestAllParticipant();
        }

        if ($this->isB2BRoles) {
            $this->list_of_purchased_test = $this->testMonitoringService->getPurchasedTestByCompanyId();
        }
    }

    public function goToPurchasedTestDetail($id)
    {
        $this->redirectRoute('monitoring/{id}/detail', $id, navigate: true);
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Monitoring</h2>
    <div class="flex flex-col gap-[30px] px-8">
        <div x-data="{ isDropdownOpen: false }">
            <livewire:components.search placeholder="{{ __('Cari Tes') }}" />

            {{--
                <div
                x-on:click="isDropdownOpen = !isDropdownOpen"
                class="relative flex h-[38px] cursor-pointer items-center rounded-lg border bg-white px-4 text-[15px] font-medium text-secondary-gray"
                >
                <p class="mr-5">{{ $this->selectedCompany }}</p>
                <x-icon-chevrons-up-down class="h-4 w-4" />
                <ul
                class="medium-scrollbar absolute left-0 top-[45px] flex max-h-[250px] min-h-fit min-w-[300px] max-w-fit flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                x-data="{ selectedCompany: 1 }"
                x-show="isDropdownOpen"
                >
                <li
                class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                wire:model="selectedCompany"
                wire:click="selectCompany('Semua Klien')"
                >
                Semua Klien
                </li>
                @foreach ($this->companyDummyData as $object)
                <li
                class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                wire:model="selectedCompany"
                wire:click="selectCompany('{{ $object['company']['name'] }}')"
                >
                {{ $object['company']['name'] }}
                </li>
                @endforeach
                </ul>
                </div>
            --}}
        </div>
        <div class="flex w-full flex-wrap gap-[30px]">
            @foreach ($this->list_of_purchased_test as $purchased_test)
                <div class="flex h-fit w-[316px] flex-col overflow-hidden rounded-xl border bg-white">
                    <div class="h-[200px] w-full">
                        <img
                            src="{{ $purchased_test->thumbnail }}"
                            alt="thumbnail purchased test"
                            class="h-full w-full object-cover"
                        />
                    </div>

                    <div class="flex flex-1 flex-col gap-y-[16px] overflow-hidden p-[20px]">
                        <div class="">
                            <h1 class="text-base font-semibold">
                                {{ $purchased_test->name }}
                            </h1>
                            <p class="text-xs font-normal text-secondary-gray">
                                Kode Tes: {{ $purchased_test->code }}
                            </p>
                            <p class="text-xs font-normal text-secondary-gray">
                                {{ $purchased_test->company_name }}
                            </p>
                        </div>
                        <p class="text-justify text-sm font-normal">
                            {{ $purchased_test->description }}
                        </p>
                        <div class="flex items-center">
                            <p class="text-xs font-medium">Jadwal Tes</p>
                            <div class="ml-[16px] h-[1px] flex-1 bg-slate-400"></div>
                        </div>

                        <div class="flex h-[48px] w-full items-center justify-between">
                            <div class="">
                                <div class="mb-[8px] flex">
                                    <x-icon-calendar-check-2 />
                                    <p class="ms-[8px] text-sm font-medium">
                                        {{ $this->dateService->getFormattedDates($purchased_test->start_date) }}
                                    </p>
                                </div>
                                <div class="flex">
                                    <x-icon-clock-5 class="h-[16px] w-[16px]" />

                                    <p class="ms-[8px] text-sm font-medium">
                                        {{ $this->dateService->getFormattedTimes($purchased_test->start_date, $purchased_test->end_date) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="h-fit font-bold">
                            <x-buttons.primary-button
                                type="button"
                                :disabled="false"
                                wire:click="goToPurchasedTestDetail('{{ $purchased_test->id }}')"
                                class="h-[46px] w-full rounded-md border-blue-ui bg-transparent text-[15px] font-semibold text-blue-ui hover:bg-transparent"
                            >
                                {{ $purchased_test->total_participants }} Peserta
                            </x-buttons.primary-button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
