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
    public string $purchasedTestId;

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

    public function mount($id)
    {
        $this->purchasedTestId = $id;

        $this->breadcrumbs = [
            (object) [
                'name' => __('Monitoring Tes'),
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => __('Detail'),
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

        $this->purchased_test = $this->testMonitoringService->getPurchasedTestById(
            $this->purchasedTestId,
            $this->page,
            $this->itemsPerPage,
        );

        $this->company_id = $this->purchased_test->company_id ?? '-';
        $this->list_of_participants = $this->purchased_test->all_participants->participants;
    }

    #[On('search something')]
    public function searchParticipant(string $query)
    {
        $this->purchased_test = $this->testMonitoringService->getPurchasedTestById(
            $this->purchasedTestId,
            $this->page,
            $this->itemsPerPage,
            $query,
        );
        $this->list_of_participants = $this->purchased_test->all_participants->participants;
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        $this->selected_filter_number = (object) [
            'id' => $option_id,
            'name' => $option_name,
        ];

        $this->itemsPerPage = (int) $option_id;
        $this->purchased_test = $this->testMonitoringService->getPurchasedTestById(
            $this->purchasedTestId,
            $this->page,
            $this->itemsPerPage,
        );
        $this->list_of_participants = $this->purchased_test->all_participants->participants;
    }

    #[On('paginate item')]
    public function setPage($page)
    {
        $this->page = $page;
        $this->currentPage = $page;

        $this->purchased_test = $this->testMonitoringService->getPurchasedTestById(
            $this->purchasedTestId,
            $this->page,
            $this->itemsPerPage,
        );
        $this->list_of_participants = $this->purchased_test->all_participants->participants;
    }

    public function redirectToResults($testId)
    {
        $this->redirectRoute(
            'monitoring/{id}/detail/{testId}/results',
            [$this->purchasedTestId, $testId],
            navigate: true,
        );
    }

    public function export()
    {
        if (str_contains($this->purchased_test?->category_name, 'Minat')) {
            return Excel::download(new CareerInterestExport($this->purchasedTestId), 'Career-Interest-Reports.xlsx');
        } else {
            return Excel::download(new IQReportsSheet($this->purchasedTestId), 'IQ-Reports.xlsx');
        }
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/monitoring', navigate: true);
    }
};
?>

<section class="grid grid-cols-12 gap-10 px-8 py-8">
    <blockquote class="col-span-12">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">{{ $purchased_test->name }}</h2>
        <menu class="mt-6 flex items-start gap-x-16">
            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    {{ __('Jadwal Tes') }}
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between text-sm">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-calendar-check-2 />
                            {{ $this->dateService->getFormattedDates($purchased_test->start_date) }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-clock-5 />
                            {{ $this->dateService->getFormattedTimes($purchased_test->start_date, $purchased_test->end_date) }}
                        </li>
                    </ul>
                    <x-badge
                        class="border-badge-outline-blue px-2.5 py-1.5 text-xs text-badge-blue"
                        name="Shift {{ $purchased_test->shift }}"
                    />
                </div>
            </li>

            @if ($purchased_test->company_id !== null)
                <li class="flex-1 space-y-4">
                    <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                        {{ __('Klien') }}
                        <hr class="ml-4 w-full" />
                    </h6>

                    <div class="flex items-center justify-between text-sm">
                        <ul class="space-y-2">
                            <li class="flex items-center gap-x-2">
                                <x-icon-badge-check />
                                ID : {{ $purchased_test->company_code }}
                            </li>
                            <li class="flex items-center gap-x-2">
                                <x-icon-building class="h-4 w-4" />
                                {{ $purchased_test->company_name }}
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    {{ __('Detail Tes') }}
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between text-sm">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-file-check-2 />
                            {{ __('Kode Tes') }} : {{ $purchased_test->code }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-users />
                            {{ $purchased_test->all_participants->total }} {{ __('Peserta') }}
                        </li>
                    </ul>
                </div>
            </li>
        </menu>
    </blockquote>
    <hr class="col-span-12" />

    <div class="col-span-12">
        <hgroup
            x-data="{ isDropdownOpen: false }"
            class="mb-[27px] flex w-full flex-row items-center justify-between"
        >
            <div class="flex items-center gap-2">
                <livewire:components.search placeholder="{{ __('Cari Nama Peserta') }}" />
                <livewire:components.selectbox
                    :data_source="$filter_number"
                    :selected_option="$selected_filter_number->name"
                />
            </div>

            <div>
                <x-buttons.primary-button
                    disabled="{{empty($this->list_of_participants)}}"
                    class="transition-300 bg-blue-ui px-4 py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    wire:click="export"
                >
                    {{ __('Ekspor Data') }}
                </x-buttons.primary-button>
            </div>
        </hgroup>

        <div class="overflow-x-auto">
            <table class="min-w-full max-w-full text-[15px] font-medium">
                <x-tables.table-header>
                    <th class="min-w-[110px] py-4 pl-5 text-start font-medium text-secondary-gray">
                        {{ __('No Ujian') }}
                    </th>

                    <th class="min-w-[283px] max-w-fit pl-4 text-start font-medium text-secondary-gray">
                        {{ __('Nama Peserta') }}
                    </th>
                    <th class="min-w-[250px] pl-4 text-start font-medium text-secondary-gray">Email</th>
                    <th class="min-w-[100px] text-start font-medium text-secondary-gray">{{ __('Status Tes') }}</th>
                    <th class="min-w-[100px] pl-4 text-start font-medium text-secondary-gray">
                        {{ __('Tes Mulai') }}
                    </th>
                    <th class="min-w-[100px] pl-4 text-start font-medium text-secondary-gray">
                        {{ __('Tes Selesai') }}
                    </th>
                    <th class="pl-4 text-start font-medium text-secondary-gray">{{ __('Nilai') }}</th>
                </x-tables.table-header>

                <x-tables.table-body>
                    @foreach ($this->list_of_participants as $participant)
                        <tr
                            class="transition-300 border-b bg-soft-blue-ui text-black-ui even:bg-white hover:bg-gray-50"
                            wire:key="{{ $participant->id }}"
                        >
                            <td class="px-4 py-4">{{ $participant->voucher_code }}</td>
                            <td class="px-4 py-2">
                                {{ $participant->name }}
                            </td>
                            <td class="px-4 py-2">{{ $participant->email }}</td>
                            <td
                                @class([
                                    'text-[#14B8A6]' => $participant->test_status == __('Aktif'),
                                    'text-medium-red' => $participant->test_status == __('Kadaluarsa'),
                                    'text-blue-ui' => $participant->test_status == __('Selesai'),
                                ])
                            >
                                {{ $participant->test_status }}
                            </td>

                            <td class="px-4 py-2">
                                {{ $this->dateService->getFormattedSingleTimes($participant->actual_start_test) }}
                            </td>

                            <td class="px-4 py-2">
                                {{ $this->dateService->getFormattedSingleTimes($participant->actual_end_test) }}
                            </td>

                            <td
                                @class([
                                    'flex cursor-not-allowed px-4 py-2',
                                    'cursor-not-allowed' => $participant->test_status !== 'Selesai',
                                    'cursor-pointer' => $participant->test_status === 'Selesai',
                                ])
                            >
                                <x-buttons.primary-button
                                    type="button"
                                    wire:click="redirectToResults('{{ $participant->user_test_id }}')"
                                    disabled="{{$participant->test_status !== 'Selesai' ? true: false }}"
                                    class="text-white' block w-[60px] bg-soft-blue py-2 text-[14px]"
                                >
                                    <x-icon-test-result class="m-auto h-5 w-5" />
                                </x-buttons.primary-button>
                            </td>
                        </tr>
                    @endforeach

                    @if (empty($this->list_of_participants))
                        <tr>
                            <td colspan="6" class="py-4 text-center text-secondary-gray">
                                {{ __('Peserta tidak ditemukan') }}
                            </td>
                        </tr>
                    @endif
                </x-tables.table-body>
            </table>
        </div>

        <livewire:components.pagination
            :current-page="$this->currentPage"
            :items-per-page="$this->itemsPerPage"
            :total-page="$this->purchased_test->all_participants->total"
        />
    </div>
    <livewire:components.chat-drawer />
</section>
