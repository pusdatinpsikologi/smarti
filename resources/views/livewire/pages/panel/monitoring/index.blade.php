<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Reactive;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    #[Reactive]
    public $searchInput;
    #[Reactive]
    public string $selectedCompany = 'Semua Klien';
    #[Reactive]
    public array $companyDummyData;
    public array $companyData;

    #[Reactive]
    public function boot()
    {
        $this->companyDummyData = [
            [
                'test' => 'Tes Intelegensi (IQ)',
                'company' => [
                    'code' => '120924UL',
                    'name' => 'PT. Unilever Indonesia',
                ],
            ],
            [
                'test' => 'Tes Kepribadian (MBTI)',
                'company' => [
                    'code' => '120925AI',
                    'name' => 'PT. Astra International Tbk',
                ],
            ],
            [
                'test' => 'Tes Kemampuan Verbal',
                'company' => [
                    'code' => '120926BA',
                    'name' => 'PT. Bank Central Asia Tbk',
                ],
            ],
            [
                'test' => 'Tes Matematika Dasar',
                'company' => [
                    'code' => '120927BR',
                    'name' => 'PT. Bank Rakyat Indonesia Tbk',
                ],
            ],
            [
                'test' => 'Tes Psikologi',
                'company' => [
                    'code' => '120928PM',
                    'name' => 'PT. Bank Mandiri Tbk',
                ],
            ],
            [
                'test' => 'Tes Bahasa Inggris',
                'company' => [
                    'code' => '120929TI',
                    'name' => 'PT. Telkom Indonesia Tbk',
                ],
            ],
            [
                'test' => 'Tes Logika',
                'company' => [
                    'code' => '120930ID',
                    'name' => 'PT. Indofood Sukses Makmur Tbk',
                ],
            ],
            [
                'test' => 'Tes Keahlian Teknik',
                'company' => [
                    'code' => '120931GG',
                    'name' => 'PT. Gudang Garam Tbk',
                ],
            ],
            [
                'test' => 'Tes Pengambilan Keputusan',
                'company' => [
                    'code' => '120932AD',
                    'name' => 'PT. Adaro Energy Tbk',
                ],
            ],
            [
                'test' => 'Tes Manajerial',
                'company' => [
                    'code' => '120933SM',
                    'name' => 'PT. Semen Indonesia Tbk',
                ],
            ],
            [
                'test' => 'Tes Kemampuan Komunikasi',
                'company' => [
                    'code' => '120934XL',
                    'name' => 'PT. XL Axiata Tbk',
                ],
            ],
            [
                'test' => 'Tes Kesehatan Mental',
                'company' => [
                    'code' => '120935KF',
                    'name' => 'PT. Kimia Farma Tbk',
                ],
            ],
            [
                'test' => 'Tes Analisis Data',
                'company' => [
                    'code' => '120936KA',
                    'name' => 'PT. Krakatau Steel Tbk',
                ],
            ],
            [
                'test' => 'Tes Kreativitas',
                'company' => [
                    'code' => '120937KL',
                    'name' => 'PT. Kalbe Farma Tbk',
                ],
            ],
            [
                'test' => 'Tes Konsentrasi',
                'company' => [
                    'code' => '120938AT',
                    'name' => 'PT. Aneka Tambang Tbk',
                ],
            ],
            [
                'test' => 'Tes Kemampuan Numerik',
                'company' => [
                    'code' => '120939BK',
                    'name' => 'PT. Bukit Asam Tbk',
                ],
            ],
            [
                'test' => 'Tes Kreatif Problem Solving',
                'company' => [
                    'code' => '120940CP',
                    'name' => 'PT. Chandra Asri Petrochemical Tbk',
                ],
            ],
            [
                'test' => 'Tes Penalaran Abstrak',
                'company' => [
                    'code' => '120941GD',
                    'name' => 'PT. Garuda Indonesia Tbk',
                ],
            ],
            [
                'test' => 'Tes Ketelitian',
                'company' => [
                    'code' => '120942AT',
                    'name' => 'PT. Aneka Tambang Tbk',
                ],
            ],
            [
                'test' => 'Tes Daya Ingat',
                'company' => [
                    'code' => '120943PD',
                    'name' => 'PT. Pertamina (Persero)',
                ],
            ],
        ];
        $this->companyData = $this->companyDummyData;
    }

    #[On('search something')]
    public function handleSearchUpdate($searchResult)
    {
        $this->changeArray($searchResult);
    }
    public function mount()
    {
    }
    public function selectCompany($company)
    {
        $this->selectedCompany = $company;
        $this->changeArray($company);
    }
    public function changeArray($value)
    {
        $matchingCompanies = [];
        foreach ($this->companyDummyData as $item) {
            if (stripos($item['company']['name'], $value) !== false) {
                $matchingCompanies[] = $item;
            } elseif (stripos($item['test'], $value) !== false) {
                $matchingCompanies[] = $item;
            }
        }
        if (count($matchingCompanies) == 0) {
            $this->companyData = $this->companyDummyData;
            return;
        }
        $this->companyData = $matchingCompanies;
    }
    public function show()
    {
        dd($this->searchInput);
    }
}; ?>

<div class="flex h-screen flex-col overflow-y-auto p-8">
    <h2 class="font-quicksand text-3xl font-bold" wire:click="show">
        Monitoring
    </h2>
    <div x-data="{ isDropdownOpen: false }" class="mt-[25px] flex">
        <livewire:components.search placeholder="{{ __('Cari Tes') }}" />

        <div
            x-on:click="isDropdownOpen = !isDropdownOpen"
            class="relative flex h-[38px] cursor-pointer items-center rounded-lg border bg-white px-4 text-[15px] font-medium text-[#6B7280]"
        >
            <p class="mr-5">{{ $this->selectedCompany }}</p>
            <x-icon-chevrons-up-down class="h-4 w-4" />
            <ul
                class="medium-scrollbar absolute left-0 top-[45px] flex max-h-[250px] min-h-fit min-w-[300px] max-w-fit flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                x-data="{ selectedCompany: 1 }"
                x-show="isDropdownOpen"
            >
                <li
                    class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                    wire:model="selectedCompany"
                    wire:click="selectCompany('Semua Klien')"
                >
                    Semua Klien
                </li>
                @foreach ($this->companyDummyData as $object)
                    <li
                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                        wire:model="selectedCompany"
                        wire:click="selectCompany('{{ $object['company']['name'] }}')"
                    >
                        {{ $object['company']['name'] }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <div
        class="mt-10 grid w-full grid-cols-1 gap-y-5 lg:grid-cols-3 2xl:grid-cols-4"
    >
        @foreach ($this->companyData as $object)
            <div
                class="flex max-h-fit min-h-[543px] w-[316px] flex-col overflow-hidden rounded-xl border bg-white"
            >
                <div class="h-[200px] w-full">
                    <img
                        src="/images/minat-karir-img.jpg"
                        alt="thumbnail test"
                        class="h-full w-full object-cover"
                    />
                </div>

                <div
                    class="flex flex-1 flex-col gap-y-[16px] overflow-hidden p-[20px]"
                >
                    <div class="">
                        <h1 class="text-base font-semibold">
                            {{-- {{ $test->name }} --}}
                            {{ $object['test'] }}
                        </h1>
                        <p class="text-xs font-normal text-[#6B7280]">
                            Kode Tes: 987654
                        </p>
                        <p class="text-xs font-normal text-[#6B7280]">
                            {{ $object['company']['code'] }} -
                            {{ $object['company']['name'] }}
                        </p>
                    </div>
                    <p class="text-sm font-normal">
                        {{-- {{ $test->description }} --}}
                        Tes Intelegensi digunakan untuk penilaian tingkat
                        kemampuan kognitif seseorang, yang mencakup kemampuan
                        verbal, numerik, dan spasial.
                    </p>
                    <div class="flex items-center">
                        <p class="text-xs font-medium">Jadwal Tes</p>
                        <div
                            class="ml-[16px] h-[1px] flex-1 bg-slate-400"
                        ></div>
                    </div>

                    <div
                        class="flex h-[48px] w-full items-center justify-between"
                    >
                        <div class="">
                            <div class="mb-[8px] flex">
                                <x-icon-calendar-check-2 />
                                <p class="ms-[8px] text-sm font-medium">
                                    {{-- {{ $this->getScheduledDate() }} --}}
                                    19 Agustus 2024
                                </p>
                            </div>
                            <div class="flex">
                                <x-icon-clock-5 class="h-[16px] w-[16px]" />

                                <p class="ms-[8px] text-sm font-medium">
                                    {{-- {{ $this->getScheduledTime() }} --}}
                                    09.00 - 10.00 WIB
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- btootm --}}
                    <div class="font-bold">
                        <a href="/my-test/gs68ga9qmmkxmzllltu32lv4/detail">
                            <x-primary-button
                                type="button"
                                :disabled="false"
                                class="h-[46px] w-full rounded-md border-blue-ui bg-transparent text-[15px] font-semibold text-blue-ui hover:bg-transparent"
                            >
                                20 Peserta
                            </x-primary-button>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
