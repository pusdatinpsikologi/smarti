<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $breadcrumbs = [];
    public $selectboxOption;
    public $selectedOption;
    public $componentLists = [];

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
            $this->selectboxOption[] = 'test' . $i;
        }
        $this->selectedOption = $this->selectboxOption[0];
    }
    public function addComponent()
    {
        $this->componentLists[] = $this->selectedOption;
        $this->selectedOption = $this->selectboxOption[0];
    }
    #[On('changeSelectedOption')]
    public function changeSelectedOption($option)
    {
        $this->selectedOption = $option;
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-9 pr-[56px]">
    <div class="pt-9">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h1 class="mt-3 text-3xl font-bold">Kategori Tes Baru</h1>
    </div>
    <div class="w-full">
        <p class="mb-[10px] indent-0 leading-tight">
            Nama Proyek
            <br />
            <span class="text-xs text-[#6B7280]">
                Kategori tes mendeskripsikan komponen apa saja yang wajib disertakan dalam sebuah tes.
            </span>
        </p>
        <input
            type="text"
            name="price"
            id="price"
            placeholder="Intelligence (IQ)"
            class="texts-gray-500 w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
            wire:model="categoryName"
        />
    </div>
    <div class="w-full">
        <p class="mb-[10px] indent-0 leading-tight">
            List Komponen
            <br />
            <span class="text-xs leading-tight text-[#6B7280]">
                Komponen Tes adalah variabel yang wajib ada untuk menentukan hasil akhir suatu Tes.
                <br />
                Anda dapat memilih satu atau lebih komponen yang menjadi syarat terpenuhinya sebuah tes.
            </span>
        </p>
        <div class="h-fit w-full rounded-xl border border-[#ADDBFF] bg-[#D9ECFB] px-[30px] pt-[15px]">
            {{-- test list --}}
            @foreach ($this->componentLists as $item)
                <div class="flex h-[46px] w-full items-center gap-x-5">
                    <div class="relative flex h-full flex-1 items-center">
                        <p class="text-[15px] font-medium text-[#6B7280]">{{ $item }}</p>
                        <div class="absolute bottom-0 h-[1px] w-full bg-[#ADDBFF]"></div>
                    </div>
                    <x-icon-eye class="text-[#1F2937]" />
                    <x-icon-trash-2 class="text-[#DC2626]" />
                </div>
            @endforeach

            {{-- add test --}}
            <div class="mb-[30px] mt-[15px] flex h-[46px] w-full items-center gap-x-5">
                <div class="flex-1" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox
                        :selectedOption="$selectedOption"
                        :options="$selectboxOption"
                        :key="'component-category'"
                    />
                </div>
                <x-icon-eye class="text-[#1F2937]" />
                <x-icon-plus class="h-5 w-5 cursor-pointer text-[#14B8A6]" wire:click="addComponent" />
            </div>
        </div>
    </div>
    <div class="mb-[182px]">
        <x-buttons.primary-button
            type="button"
            :disabled="false"
            class="mr-[10px] w-fit rounded-md bg-blue-ui px-2 py-2 text-[15px] font-semibold text-white"
        >
            Simpan Kategori Tes
        </x-buttons.primary-button>
        <a href="/tests">
            <x-buttons.primary-button
                type="button"
                :disabled="false"
                class="w-fit rounded-md border-none bg-transparent px-2 py-2 text-[15px] font-semibold text-[#6B7280] hover:bg-transparent"
            >
                Batal
            </x-buttons.primary-button>
        </a>
    </div>
</div>
