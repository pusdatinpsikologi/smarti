<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use App\Services\TestMonitoringService;
use App\Services\DateService;

new #[Layout('layouts.app')] class extends Component {
    private $testMonitoringService;
    private $dateService;

    #[Locked]
    public string $purchasedTestId;

    public $purchased_test;

    public $itemsPerPage = 5; // Jumlah item per halaman
    public $currentPage = 1; // Halaman yang sedang aktif
    public $allItems = []; // Semua data (dummy)
    public $filter_number = [5, 10, 15, 20, 30, 50];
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

        $status = ['Aktif', 'Expired', 'Selesai'];
        // Membuat data dummy
        $this->allItems = collect(range(1, 100))
            ->map(function ($i) use ($status) {
                return [
                    'id' => $i,
                    'no_ujian' => 'UJN-' . str_pad($i, 4, '0', STR_PAD_LEFT), // No ujian misalnya UJN-0001
                    'nama_peserta' => "Peserta $i",
                    'email' => "peserta$i@example.com",
                    'status_tes' => $status[random_int(0, 2)], // Lulus atau Tidak Lulus secara bergantian
                    'tes_mulai' => now()
                        ->subDays(rand(1, 10))
                        ->format('d/m/y'), // Random tes mulai antara 1 hingga 10 hari lalu
                    'tes_selesai' => now()
                        ->addHours(rand(1, 3))
                        ->format('d/m/y'), // Random tes selesai antara 1 hingga 3 jam dari sekarang
                ];
            })
            ->toArray();

        $this->breadcrumbs = [
            (object) [
                'name' => 'Monitoring Tes',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detail',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->purchased_test = $this->testMonitoringService->getPurchasedTestById($this->purchasedTestId);
        $this->dataReference = $this->allItems;
    }

    public function handleSearchUpdate($searchResult)
    {
        $this->changeArray($searchResult);
    }

    #[On('changeSelectedOption')]
    public function selectItemPerPage($value)
    {
        $this->currentPage = 1;
        $this->itemsPerPage = $value;
    }

    public function changeArray($value)
    {
        $mathcingResult = [];
        foreach ($this->allItems as $item) {
            if (stripos($item['nama_peserta'], $value) !== false) {
                $mathcingResult[] = $item;
            } elseif (stripos($item['email'], $value) !== false) {
                $mathcingResult[] = $item;
            } elseif (stripos($item['no_ujian'], $value) !== false) {
                $mathcingResult[] = $item;
            }
        }
        if (count($mathcingResult) == 0) {
            $this->dataReference = $this->allItems;
            return;
        }
        $this->currentPage = 1;
        $this->dataReference = $mathcingResult;
    }

    public function getRenderedItemsProperty()
    {
        // Mengambil data yang sudah difilter sesuai halaman
        $start = ($this->currentPage - 1) * $this->itemsPerPage;
        return array_slice($this->dataReference, $start, $this->itemsPerPage);
    }

    #[On('paginate item')]
    public function setPage($page)
    {
        // Mengubah halaman saat ini
        $this->currentPage = max(1, min($page, $this->totalPages()));
    }

    public function totalPages()
    {
        // Menghitung total halaman
        return ceil(count($this->dataReference) / $this->itemsPerPage);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/monitoring', navigate: true);
    }
}; ?>

<section class="grid grid-cols-12 gap-10 px-8 py-8">
    <blockquote class="col-span-12">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">{{ $purchased_test->name }}</h2>
        <menu class="mt-6 flex items-start gap-x-16">
            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    Jadwal Tes
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-calendar-check-2 />
                            {{ $this->dateService->getFormattedDates($purchased_test->start_date) }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-clock-5 />
                            {{ $this->dateService->getFormattedTimeS($purchased_test->start_date, $purchased_test->end_date) }}
                        </li>
                    </ul>
                    <x-badge class="px-2.5 py-1.5 text-xs" name="Shift {{ $purchased_test->shift }}" />
                </div>
            </li>

            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    Klien
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-badge-check />
                            ID : 120924UL
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-building class="h-4 w-4" />
                            {{ $purchased_test->company_name }}
                        </li>
                    </ul>
                </div>
            </li>
            <li class="flex-1 space-y-4">
                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                    Detail Tes
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-file-check-2 />
                            Kode Tes : {{ $purchased_test->code }}
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-users />
                            {{ $purchased_test->total_participants }} Peserta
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
            <div class="flex flex-row items-center gap-x-2.5">
                <livewire:components.search placeholder="{{ __('Cari') }}" />
                <livewire:components.custom-selectbox
                    :selectedOption="$this->itemsPerPage"
                    :options="$this->filter_number"
                />
            </div>
        </hgroup>

        <table class="min-w-full text-[15px] font-medium">
            <x-tables.table-header>
                <th class="min-w-[110px] py-4 pl-5 text-start">No Ujian</th>
                <th class="min-w-[283px] max-w-fit pl-4 text-start">Nama Peserta</th>
                <th class="min-w-[250px] pl-4 text-start">Email</th>
                <th class="min-w-[100px] pl-4 text-start">Status Tes</th>
                <th class="min-w-[100px] pl-4 text-start">Tes Mulai</th>
                <th class="min-w-[100px] pl-4 text-start">Tes Selesai</th>
            </x-tables.table-header>

            <x-tables.table-body>
                @foreach ($this->rendered_items as $item)
                    <tr class="border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white">
                        <td class="px-4 py-4">{{ $item['no_ujian'] }}</td>
                        <td class="px-4 py-2">
                            {{ $item['nama_peserta'] }}
                        </td>
                        <td class="px-4 py-2">{{ $item['email'] }}</td>
                        <td
                            class="{{ $item['status_tes'] == 'Aktif' ? 'text-[#14B8A6]' : ($item['status_tes'] == 'Selesai' ? 'text-[#1982D2]' : 'text-[#EF4444]') }} px-4 py-2"
                        >
                            {{ $item['status_tes'] }}
                        </td>

                        <td class="px-4 py-2">{{ $item['tes_mulai'] }}</td>
                        <td class="px-4 py-2">
                            {{ $item['tes_selesai'] ?? '-' }}
                        </td>
                    </tr>
                @endforeach
            </x-tables.table-body>
        </table>

        <livewire:components.pagination
            :data-reference="$this->dataReference"
            :current-page="$this->currentPage"
            :items-per-page="$this->itemsPerPage"
        />
    </div>
</section>
