<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $itemsPerPage = 5; // Jumlah item per halaman
    public $currentPage = 1; // Halaman yang sedang aktif
    public $allItems = []; // Semua data (dummy)

    public $dataReference;

    public function boot()
    {
    }

    public function mount()
    {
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

        $this->dataReference = $this->allItems;
    }

    public function handleSearchUpdate($searchResult)
    {
        $this->changeArray($searchResult);
    }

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
}; ?>

<section
    {{--
    x-data="{
    'showModalInputParticipants': @entangle('showModalInputParticipants'),
    'itemsPerPage': @entangle('itemsPerPage'),
    'searchQuery': @entangle('searchQuery'),
    'filterByStatus': @entangle('filterByStatus'),
    'currentPage': @entangle('currentPage'),
    'showDropdownItemsPerPage': false,
    'showDropdownFilterByStatus': false,
    }"
--}}
    class="grid grid-cols-12 gap-10 px-8 py-8"
    {{--
    x-bind:class="{
    'max-h-screen overflow-hidden': showModalInputParticipants,
    }"
--}}
>
    <blockquote class="col-span-12">
        <hgroup class="inline-flex items-center gap-x-4">
            <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
                <x-icon-clipboard />
                <span
                    class="cursor-pointer text-sm font-medium"
                    {{-- wire:click="backToPreviousPage" --}}
                >
                    {{ __('Monitoring Tes') }}
                </span>
            </div>
            <x-icon-chevron-right />
            <span class="text-sm font-semibold text-black-ui">
                {{ __('Detail') }}
            </span>
        </hgroup>

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            Tes Intelegensi (IQ)
        </h2>
        <menu class="mt-6 flex items-start gap-x-16">
            <li class="flex-1 space-y-4">
                <h6
                    class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800"
                >
                    Jadwal Tes
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-calendar-check-2 />
                            19 Agustus 2024
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-clock-5 />
                            09.00 - 10.00 WIB
                        </li>
                    </ul>
                    <span
                        class="text-nowrap rounded-full border border-badge-outline-blue px-2.5 py-1.5 text-xs font-medium text-badge-blue"
                    >
                        Shift 1
                    </span>
                </div>
            </li>
            <li class="flex-1 space-y-4">
                <h6
                    class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800"
                >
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
                            PT. Unilever Indonesia
                        </li>
                    </ul>
                </div>
            </li>
            <li class="flex-1 space-y-4">
                <h6
                    class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800"
                >
                    Detail Tes
                    <hr class="ml-4 w-full" />
                </h6>

                <div class="flex items-center justify-between">
                    <ul class="space-y-2">
                        <li class="flex items-center gap-x-2">
                            <x-icon-file-check-2 />
                            Kode Tes : 987654
                        </li>
                        <li class="flex items-center gap-x-2">
                            <x-icon-users />
                            30 Peserta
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
                <label
                    class="relative w-20 select-none rounded-lg border bg-white shadow-text-input"
                >
                    <button
                        class="flex w-full items-center justify-between gap-x-2 px-4 py-2.5 text-gray-500"
                        x-on:click="isDropdownOpen = !isDropdownOpen"
                    >
                        <span class="text text-base font-medium">
                            {{ $this->itemsPerPage }}
                        </span>

                        <x-icon-chevrons-up-down class="h-4 w-4" />
                    </button>

                    <ul
                        class="medium-scrollbar absolute left-0 top-[45px] flex max-h-[250px] min-h-fit min-w-[300px] max-w-fit flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                        x-data="{ itemsPerPage: 1 }"
                        x-show="isDropdownOpen"
                    >
                        <li
                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                            wire:click="selectItemPerPage(5)"
                        >
                            5
                        </li>
                        <li
                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                            wire:click="selectItemPerPage(10)"
                        >
                            10
                        </li>
                        <li
                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                            wire:click="selectItemPerPage(15)"
                        >
                            15
                        </li>
                        <li
                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                            wire:click="selectItemPerPage(20)"
                        >
                            20
                        </li>
                        <li
                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                            wire:click="selectItemPerPage(30)"
                        >
                            30
                        </li>
                        <li
                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                            wire:click="selectItemPerPage(50)"
                        >
                            50
                        </li>
                    </ul>
                </label>
            </div>
        </hgroup>

        <table class="min-w-full text-[15px] font-medium">
            <x-table-header>
                <th class="min-w-[110px] py-4 pl-5 text-start">No Ujian</th>
                <th class="min-w-[283px] max-w-fit pl-4 text-start">
                    Nama Peserta
                </th>
                <th class="min-w-[250px] pl-4 text-start">Email</th>
                <th class="min-w-[100px] pl-4 text-start">Status Tes</th>
                <th class="min-w-[100px] pl-4 text-start">Tes Mulai</th>
                <th class="min-w-[100px] pl-4 text-start">Tes Selesai</th>
            </x-table-header>

            <x-table-body>
                @foreach ($this->rendered_items as $item)
                    <tr
                        class="border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white"
                    >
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
            </x-table-body>
        </table>

        <livewire:components.pagination
            :data-reference="$this->dataReference"
            :current-page="$this->currentPage"
            :items-per-page="$this->itemsPerPage"
        />
    </div>
</section>
