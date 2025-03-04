<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Services\UserPermissionsService;
use App\Services\TestMonitoringService;
use App\Services\DateService;
use App\Services\CompanyService;

new #[Layout('layouts.app')] class extends Component {
    private $testMonitoringService;
    private $dateService;
    private $userPermissionService;

    public $isUIRoles;
    public $isB2BRoles;
    public $isPractitionerRoles;

    public array $list_of_company = [];
    public $selected_company;

    public array $list_of_purchased_test;

    public function boot(
        TestMonitoringService $testMonitoringService,
        DateService $dateService,
        UserPermissionsService $userPermissionService,
        CompanyService $companyService,
    ) {
        $this->testMonitoringService = $testMonitoringService;
        $this->dateService = $dateService;
        $this->userPermissionService = $userPermissionService;
        $this->companyService = $companyService;
    }

    public function mount()
    {
        $this->isUIRoles = $this->userPermissionService->checkUserRole(['Super Admin', 'Admin ', 'Staff']);
        $this->isB2BRoles = $this->userPermissionService->checkUserRole(['B2B Admin', 'B2B User']);
        $this->isPractitionerRoles = $this->userPermissionService->checkUserRole('Practitioner');

        if ($this->isUIRoles) {
            $this->list_of_purchased_test = $this->testMonitoringService->getPurchasedTestAllParticipant();
        }

        if ($this->isB2BRoles || $this->isPractitionerRoles) {
            $this->list_of_purchased_test = $this->testMonitoringService->getPurchasedTestByCompanyId();
        }

        $this->list_of_company = $this->companyService->getListOfCompany();
        $this->selected_company = (object) [
            'id' => 'all',
            'name' => __('Semua Klien'),
        ];

        array_push(
            $this->list_of_company,
            (object) [
                'id' => 'all',
                'name' => __('Semua Klien'),
                'type' => 'company-selectbox',
            ],
        );
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        $this->selected_company = (object) [
            'id' => $option_id,
            'name' => $option_name,
        ];
        $this->list_of_purchased_test = $this->testMonitoringService->getPurchasedTestAllParticipant(
            null,
            $option_id === 'all' ? null : $option_name,
        );
    }

    #[On('search something')]
    function search(string $query)
    {
        if ($this->isB2BRoles) {
            $this->list_of_purchased_test = $this->testMonitoringService->getPurchasedTestByCompanyId($query);
        }

        if ($this->isUIRoles) {
            $this->list_of_purchased_test = $this->testMonitoringService->getPurchasedTestAllParticipant(
                $query,
                $this->selected_company->name === 'Semua Klien' ? null : $this->selected_company->name,
            );
        }
    }

    public function goToPurchasedTestDetail($id)
    {
        $this->redirectRoute('monitoring/{id}/detail', $id, navigate: true);
    }
};
?>

<div class="w-full overflow-y-auto">
    <h2 class="p-8 font-quicksand text-3xl font-bold">Monitoring</h2>
    <div class="flex flex-col gap-[30px] px-8">
        <div class="flex flex-1 gap-2">
            <livewire:components.search placeholder="{{ __('Cari Nama Tes') }}" />
            @if ($isUIRoles)
                <div x-data="{ isDropdownOpen: false }" class="relative bottom-1 w-72">
                    <livewire:components.selectbox
                        :data_source="$list_of_company"
                        :selected_option="$selected_company->name"
                    />
                </div>
            @endif
        </div>

        @if (empty($this->list_of_purchased_test))
            <div class="flex flex-col items-center gap-y-10 py-[10px]">
                <p class="text-xl font-normal text-secondary-gray">{{ __('Tes Psikologi belum tersedia') }}</p>
                <x-icon-test-monitoring-empty />
            </div>
        @endif

        @if (! empty($this->list_of_purchased_test))
            <div class="flex w-full flex-wrap gap-[30px]">
                @foreach ($this->list_of_purchased_test as $purchased_test)
                    <div class="flex h-fit w-[316px] flex-col overflow-hidden rounded-xl border bg-white">
                        <div class="h-[200px] w-full">
                            <img
                                src="{{ $purchased_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}"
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
                                    {{ __('Kode Tes') }}: {{ $purchased_test->code }}
                                </p>
                                <p class="text-xs font-normal text-secondary-gray">
                                    {{ $purchased_test->company_name }}
                                </p>
                            </div>
                            <p class="text-sm font-normal">
                                {{ substr($purchased_test->description, 0, 100) }}
                            </p>
                            <div class="flex items-center">
                                <p class="text-xs font-medium">{{ __('Jadwal Tes') }}</p>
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
                                    wire:click="goToPurchasedTestDetail('{{ $purchased_test->id }}')"
                                    class="transition-300 h-[46px] w-full rounded-md border-blue-ui bg-transparent text-[15px] font-semibold text-blue-ui hover:bg-blue-200"
                                >
                                    {{ $purchased_test->total_participants }} {{ __('Peserta') }}
                                </x-buttons.primary-button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    <livewire:components.chat-drawer />
</div>
