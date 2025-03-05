<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Attributes\Locked;
use App\Services\TestMonitoringService;
use App\Services\DateService;
use App\Exports\Sheets\IQReportsSheet;
use App\Exports\CareerInterestExport;
use Maatwebsite\Excel\Facades\Excel;

new #[Layout('layouts.app')] class extends Component {
    private $testMonitoringService;
    private $dateService;

    #[Locked]
    public string $staff_id;

    #[Locked]
    public int|string $company_id;

    public $purchased_test;

    public $itemsPerPage = 5;

    #[Url]
    public $page = '1';

    public $currentPage = 1;

    public $filter_number = [5, 10, 15, 20, 25, 30, 35, 40, 45, 50];
    public $selected_filter_number;

    public $breadcrumbs = [];

    public $list_of_participants;

    public $dataReference;

    public function boot(TestMonitoringService $testMonitoringService, DateService $dateService)
    {
        $this->testMonitoringService = $testMonitoringService;
        $this->dateService = $dateService;
    }

    public function mount($id, $staff_id)
    {
        $this->company_id = $id;
        $this->staff_id = $staff_id;

        $this->breadcrumbs = [
            (object) [
                'name' => 'Daftar Tes',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detail',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->filter_number = [
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 10,
                'name' => '10',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 15,
                'name' => '15',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 20,
                'name' => '20',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 30,
                'name' => '30',
                'type' => 'filter-number',
            ],
            (object) [
                'id' => 50,
                'name' => '50',
                'type' => 'filter-number',
            ],
        ];

        $this->selected_filter_number = (object) [
            'id' => 5,
            'name' => '5',
            'type' => 'filter-number',
        ];

        $this->purchased_test = $this->testMonitoringService->getPurchasedTestUsertAtCompany(
            $this->staff_id,
            $this->page,
            $this->itemsPerPage,
        );
    }

    #[On('search something')]
    public function searchParticipant(string $query)
    {
        $this->purchased_test = $this->testMonitoringService->getPurchasedTestUsertAtCompany(
            $this->staff_id,
            $this->page,
            $this->itemsPerPage,
            $query,
        );
        $this->list_of_participants = $this->purchased_test->lists;
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        $this->selected_filter_number = (object) [
            'id' => $option_id,
            'name' => $option_name,
        ];

        $this->itemsPerPage = (int) $option_id;
        $this->purchased_test = $this->testMonitoringService->getPurchasedTestUsertAtCompany(
            $this->staff_id,
            $this->page,
            $this->itemsPerPage,
        );
        $this->list_of_participants = $this->purchased_test->lists;
    }

    #[On('paginate item')]
    public function setPage($page)
    {
        $this->page = $page;
        $this->currentPage = $page;

        $this->purchased_test = $this->testMonitoringService->getPurchasedTestUsertAtCompany(
            $this->staff_id,
            $this->page,
            $this->itemsPerPage,
        );
        $this->list_of_participants = $this->purchased_test->lists;
    }

    public function redirectToResults($testId)
    {
        $this->redirectRoute(
            'monitoring/{id}/detail/{testId}/results',
            [$this->purchasedTestId, $testId],
            navigate: true,
        );
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('access/company/{id}/staff-list', $this->company_id, navigate: true);
    }
};
?>

<div class="px-8 py-8">
    <section class="grid grid-cols-12 gap-10">
        <blockquote class="col-span-12">
            <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

            <div class="mt-3 flex w-full gap-4">
                <h2 class="leading text-3xl font-bold text-black-ui">
                    {{ ucfirst($this->purchased_test->staff->name) }}
                </h2>
                <div class="flex items-center">
                    <x-badge
                        name="{{ ucfirst($this->purchased_test->staff->gender) }} - {{$this->purchased_test->staff->age}} Tahun"
                        class="border-none bg-soft-blue px-2 py-[6px] text-xs text-badge-blue"
                    />
                </div>
            </div>
        </blockquote>

        <div class="col-span-12">
            <hgroup
                x-data="{ isDropdownOpen: false }"
                class="mb-[27px] flex w-full flex-row items-center justify-between"
            >
                <div class="flex items-center gap-2">
                    <livewire:components.search placeholder="{{ __('Cari') }}" />
                    <livewire:components.selectbox
                        :data_source="$filter_number"
                        :selected_option="$selected_filter_number->name"
                    />
                </div>
            </hgroup>

            <div class="overflow-x-auto">
                <table class="min-w-full max-w-full text-[15px] font-medium">
                    <x-tables.table-header>
                        <th class="w-[90px] max-w-[90px] py-4 pl-5 text-start font-medium text-secondary-gray">
                            {{ __('No Ujian') }}
                        </th>
                        <th class="w-[100px] max-w-[100px] py-4 pl-5 text-start font-medium text-secondary-gray">
                            {{ __('Kode Tes') }}
                        </th>
                        <th class="w-[150px] max-w-[150px] py-4 pl-5 text-start font-medium text-secondary-gray">
                            {{ __('Nama Tes') }}
                        </th>
                        <th class="w-[90px] max-w-[90px] text-start font-medium text-secondary-gray">
                            {{ __('Status Tes') }}
                        </th>
                        <th class="w-[100px] max-w-[100px] pl-4 text-start font-medium text-secondary-gray">
                            {{ __('Jadwal') }}
                        </th>
                        <th class="w-[100px] max-w-[100px] pl-4 text-start font-medium text-secondary-gray">
                            {{ __('Waktu Tes') }}
                        </th>
                    </x-tables.table-header>

                    <x-tables.table-body>
                        @foreach ($this->purchased_test->lists as $test)
                            <tr
                                class="transition-300 border-b bg-soft-blue-ui text-black-ui even:bg-white hover:bg-gray-50"
                                wire:key="{{ $test->id }}"
                            >
                                <td class="w-[90px] max-w-[90px] px-4 py-4">{{ $test->voucher_code }}</td>
                                <td class="w-[100px] max-w-[100px] px-4 py-4">{{ $test->code }}</td>
                                <td class="w-[150px] max-w-[150px] truncate px-4 py-4">{{ $test->name }}</td>

                                <td
                                    @class([
                                        'w-[90px] max-w-[90px]',
                                        'text-[#14B8A6]' => $test->status == __('Aktif'),
                                        'text-medium-red' => $test->status == __('Kadaluarsa'),
                                        'text-blue-ui' => $test->status == __('Selesai'),
                                    ])
                                >
                                    {{ $test->status }}
                                </td>

                                <td class="w-[100px] max-w-[100px] px-4 py-2">
                                    {{ $this->dateService->getFormattedDates($test->start_date) }}
                                </td>

                                <td class="w-[100px] max-w-[100px] px-4 py-2">
                                    {{ $this->dateService->getFormattedTimes($test->start_date, $test->end_date) }}
                                </td>
                            </tr>
                        @endforeach

                        @if (empty($this->purchased_test->lists))
                            <tr>
                                <td colspan="6" class="py-4 text-center text-black-ui">
                                    {{ __('Tes tidak ditemukan') }}
                                </td>
                            </tr>
                        @endif
                    </x-tables.table-body>
                </table>
            </div>

            <livewire:components.pagination
                :current-page="$this->currentPage"
                :items-per-page="$this->itemsPerPage"
                :total-page="$this->purchased_test->total"
            />
        </div>
    </section>

    <x-buttons.primary-button
        type="button"
        class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
        wire:click="backToPreviousPage"
    >
        {{ __('Kembali') }}
    </x-buttons.primary-button>

    <livewire:components.chat-drawer />
</div>
