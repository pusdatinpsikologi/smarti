<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
// use Livewire\Attributes\Reactive;

new #[Layout('layouts.app')] class extends Component {
    #[Reactive]
    public $searchInput;
    #[Reactive]
    public string $selectedCompany = 'Semua Klien';
    public array $companyDummyData;

    #[Reactive]
    protected $listeners = ['searchUpdates' => 'handleSearchUpdate'];

    public function boot()
    {
        $this->companyDummyData = [
            'PT Astra International Tbk',
            'PT Bank Central Asia Tbk',
            'PT Bank Mandiri Tbk',
            'PT Bank Rakyat Indonesia Tbk',
            'PT Pertamina (Persero)',
            'PT Telkom Indonesia Tbk',
            'PT Indofood Sukses Makmur Tbk',
            'PT Gudang Garam Tbk',
            'PT Unilever Indonesia Tbk',
            'PT Garuda Indonesia (Persero) Tbk',
            'PT Adaro Energy Tbk',
            'PT Aneka Tambang Tbk',
            'PT Bukit Asam Tbk',
            'PT Chandra Asri Petrochemical Tbk',
            'PT Semen Indonesia Tbk',
            'PT XL Axiata Tbk',
            'PT Indo Tambangraya Megah Tbk',
            'PT Kimia Farma Tbk',
            'PT Krakatau Steel (Persero) Tbk',
            'PT Kalbe Farma Tbk',
        ];
    }
    public function handleSearchUpdate($searchResult)
    {
        dd($searchResult);
    }
    public function mount()
    {
    }
    public function selectCompany($company)
    {
        $this->selectedCompany = $company;
        // dd($this->selectedCompany);
    }
    public function show()
    {
        dd($this->searchInput);
    }
}; ?>

<div class="p-8">
    <h2 class="font-quicksand text-3xl font-bold" wire:click="show">
        Monitoring
    </h2>
    <div x-data="{ isDropdownOpen: false }" class="mt-[25px] flex">
        <livewire:components.search />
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
                @foreach ($this->companyDummyData as $company)
                    <li
                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                        wire:model="selectedCompany"
                        wire:click="selectCompany('{{ $company }}')"
                    >
                        {{ $company }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
