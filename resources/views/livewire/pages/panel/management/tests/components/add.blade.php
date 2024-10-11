<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $breadcrumbs = [];
    public $selectboxOption;
    public $selectedOption;

    // category data
    public $categoryName;

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Komponen Tes',
                'icon' => 'puzzle',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tambah Kategori',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
        for ($i = 1; $i <= 5; $i++) {
            $this->selectboxOption[] = $i;
        }
        $this->selectedOption = $this->selectboxOption[0];
    }
    #[On('changeSelectedOption')]
    public function changeSelectedOption($option)
    {
        $this->selectedOption = $option;
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-9 pr-[56px]">
    <div class=" pt-9">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h1 class="mt-3 text-3xl font-bold">Kategori Tes Baru</h1>
    </div>
    <div class="w-full">
        <p class="mb-[10px] indent-0 leading-tight">Nama Proyek <br> <span class="text-xs text-[#6B7280]">Kategori tes
                mendeskripsikan
                komponen
                apa saja yang
                wajib disertakan
                dalam sebuah tes.</span></p>
        <input type="text" name="price" id="price" placeholder="Intelligence (IQ)"
            class="w-full select-none rounded-lg border  px-4 py-2.5 border-gray-200 texts-gray-500 shadow-text-input"
            wire:model='categoryName'>
    </div>
    <div class="w-full">
        <p class="mb-[10px] indent-0 leading-tight">List Komponen<br> <span
                class="text-xs text-[#6B7280] leading-tight">Komponen Tes
                adalah
                variabel yang wajib ada untuk menentukan hasil akhir suatu Tes. <br> Anda dapat memilih satu atau lebih
                komponen yang menjadi syarat terpenuhinya sebuah tes.</span></p>
        <div class="bg-[#D9ECFB] border  border-[#ADDBFF] h-fit w-full rounded-xl px-[30px] pt-[15px]">
            {{-- test list --}}
            @for ($j = 1; $j <= 6; $j++)
                <div class="w-full h-[46px] items-center flex gap-x-5">
                    <div class="flex-1 relative h-full flex items-center">
                        <p class="text-[#6B7280] font-medium text-[15px]">Reading Comprehension (RC)
                        </p>
                        <div class="w-full h-[1px] bg-[#ADDBFF] absolute bottom-0"></div>
                    </div>
                    <x-icon-eye class="text-[#1F2937]" />
                    <x-icon-trash-2 class="text-[#DC2626]" />
                </div>
            @endfor
            {{-- add test --}}
            <div class="w-full h-[46px] items-center flex gap-x-5 mt-[15px] mb-[30px]">
                <div class="flex-1" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox :selectedOption="$this->selectedOption" :options="$this->selectboxOption" :key="'component-category'" />
                </div>
                <x-icon-eye class="text-[#1F2937]" />
                <x-icon-plus class="w-6 h-6 text-[#14B8A6]" />
            </div>
        </div>
    </div>
    <div class="mb-[182px]">
        <x-buttons.primary-button type="button" :disabled="false"
            class="px-2 py-2 w-fit rounded-md bg-blue-ui text-[15px] font-semibold text-white mr-[10px]">
            Simpan Kategori Tes
        </x-buttons.primary-button>
        <x-buttons.primary-button type="button" :disabled="false"
            class="px-2 py-2 w-fit rounded-md bg-transparent text-[15px] border-none font-semibold text-[#6B7280] hover:bg-transparent">
            Batal
        </x-buttons.primary-button>

    </div>
</div>
