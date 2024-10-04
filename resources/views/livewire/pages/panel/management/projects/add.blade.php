<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $companies = [
        'Google',
        'Apple',
        'Microsoft',
        'Amazon',
        'Facebook',
        'Tesla',
        'Netflix',
        'Samsung',
        'Intel',
        'IBM',
    ];
    public $projectData;
    public function mount()
    {
        $this->projectData = (object) [];
    }
    #[On('changeItem')]
    public function selectItemCheckBox($item, $group, $item_name)
    {
        if (! isset($this->projectData->$group)) {
            $this->projectData->$group = (object) []; // Buat $group sebagai object
        }

        // Set $item_name dalam $group tertentu
        $this->projectData->$group->$item_name = $item;

        // Debugging untuk melihat struktur dinamis
    }
    public function selectBoxInit($id)
    {
        $projectId = 'project-' . $id;
        return $this->projectData->target->$projectId ?? $this->companies[0];
    }
    public function debug()
    {
        dd($this->projectData);
    }
}; ?>

<div
    class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pb-10 pl-8 pr-[38px]"
>
    <hgroup class="inline-flex items-center gap-x-4 py-8">
        <div class="inline-flex items-center gap-x-2.5">
            <x-icon-briefcase wire:click="debug" />
            <span
                class="cursor-pointer text-sm font-medium text-black-ui"
                {{-- wire:click="backToPreviousPage" --}}
            >
                {{ __('Proyek') }}
            </span>
        </div>
        <x-icon-chevron-right />
        <span class="text-sm font-semibold text-blue-ui">
            {{ __('Detail') }}
        </span>
    </hgroup>
    <div class="w-full">
        <p class="mb-[10px]">Nama Proyek</p>
        <input
            type="text"
            name=""
            id=""
            value="Proyek Initiate"
            style="border-width: 0 0 1px"
            class="w-full border border-[#E4E4E4] bg-transparent text-[30px] font-bold text-blue-ui outline-0 focus:outline-0 focus:ring-0"
            placeholder="Project Name..."
        />
    </div>
    <x-project-group-card
        :title="'Target'"
        :description="'Masukan detil perusahaan atau klien untuk proyek ini.'"
    >
        <div class="flex w-full gap-x-5">
            @for ($i = 0; $i < 3; $i++)
                <div
                    class="flex-1 shrink-0"
                    x-data="{ isDropdownOpen: false }"
                >
                    <p class="mb-[10px]">Perusahaan</p>

                    @php
                        $targetProperty = 'perusahaan' . $i;
                        $itemInit = $this->projectData->target->$targetProperty ?? $this->companies[0];
                    @endphp

                    <livewire:components.projects-select-box
                        :itemSelected="$this->selectBoxInit('{{ $i }}')"
                        :array_selections="$this->companies"
                        :group_name="'target'"
                        :item_name="'perusahaan-' . $i"
                        :key="'target-select-box-' . $i"
                    />
                </div>
            @endfor
        </div>
    </x-project-group-card>
    <x-project-group-card
        :title="'Staff Bertugas'"
        :description="'Pilih staff yang akan bertugas pada proyek ini.'"
    >
        <div class="flex w-full items-end gap-x-5">
            <div class="shrink-0 grow" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px]">Peran</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit('0')"
                    :array_selections="$this->companies"
                    :group_name="'staff'"
                    :item_name="'staff-0'"
                    :key="'staff-select-box-0'"
                />
            </div>
            <div class="shrink-0 grow" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px]">Peran</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit('1')"
                    :array_selections="$this->companies"
                    :group_name="'staff'"
                    :item_name="'staff-1'"
                    :key="'staff-select-box-1'"
                />
            </div>
            <div
                class="shrink-0 grow-[2]"
                x-data="{ isDropdownOpen: false }"
            >
                <p class="mb-[10px]">Peran</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit('2')"
                    :array_selections="$this->companies"
                    :group_name="'staff'"
                    :item_name="'staff-2'"
                    :key="'staff-select-box-2'"
                />
            </div>
            <button
                class="h-[46px] w-[149px] shrink-0 rounded-lg border border-blue-ui px-3 py-2 text-sm font-semibold"
            >
                Tambah Staff
            </button>
        </div>
        <div class="mt-[15px] flex w-full flex-wrap rounded-lg border bg-white">
            @for ($i = 0; $i < 3; $i++)
                <div
                    class="flex h-fit w-[50%] shrink-0 flex-col items-start justify-center overflow-hidden p-5"
                >
                    <div class="w-full">
                        <p class="mr-2 whitespace-nowrap">Manager Proyek</p>
                        <hr class="block w-full text-center" />
                    </div>
                    @if ($i == 1)
                        <div class="h-[200px] w-full bg-red-50"></div>
                    @else
                        <div class="w-full flex-1 bg-gray-100"></div>
                        <!-- Elemen dengan konten kosong -->
                    @endif
                </div>
            @endfor
        </div>
    </x-project-group-card>
</div>
