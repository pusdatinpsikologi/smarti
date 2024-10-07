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
    public $breadcrumbs = [];
    public $staffLists = [];

    public function mount()
    {
        $this->projectData = (object) [];
        $this->breadcrumbs = [
            (object) [
                'name' => 'Proyek',
                'icon' => 'briefcase',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detail',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    #[On('changeItem')]
    public function selectItemCheckBox($item, $group, $item_name, $mode)
    {
        if (! isset($this->projectData->$group) && $mode == 'array') {
            $this->projectData->$group = [];
        } elseif (! isset($this->projectData->$group)) {
            $this->projectData->$group = (object) [];
        }

        // Set $item_name dalam $group tertentu
        if ($mode == 'object') {
            $this->projectData->$group->$item_name = $item;
        }
        if ($mode == 'array') {
            $this->projectData->$group[$item_name] = $item;
        }

        // Debugging untuk melihat struktur dinamis
    }

    public function selectBoxInit($id)
    {
        $projectId = 'project-' . $id;
        return $this->projectData->target->$projectId ?? $this->companies[0];
    }
    public function addStaff()
    {
        if (! isset($this->projectData->staff)) {
            return; // atau bisa diinisialisasi sebagai object (stdClass) jika diperlukan
        }
        if (count($this->projectData->staff) < 3) {
            // dd(count($this->projectData->staff));
            return;
        }
        $peran = $this->projectData->staff['peran'];
        // dd($this->projectData->staff);
        if (! isset($this->staffLists['staff'][$peran])) {
            $this->staffLists['staff'][$peran] = [];
        }

        // Tambahkan staff baru ke dalam array peran
        $this->staffLists['staff'][$peran][] = (object) [
            'peran' => $this->projectData->staff['peran'],
            'akses' => $this->projectData->staff['akses'],
            'nama' => $this->projectData->staff['nama'],
        ];
    }

    public function debug()
    {
        dd($this->staffLists);
        // dd($this->projectData);
    }
}; ?>

<div
    class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pb-10 pl-8 pr-[38px]"
>
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    <div class="w-full">
        <p class="mb-[10px]" wire:click="debug">Nama Proyek</p>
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
    {{-- Target --}}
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
    {{-- Staff --}}
    <x-project-group-card
        :title="'Staff Bertugas'"
        :description="'Pilih staff yang akan bertugas pada proyek ini.'"
    >
        {{-- select box --}}
        <div class="flex w-full items-end gap-x-5">
            <div class="shrink-0 grow" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px]">Peran</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit('0')"
                    :array_selections="$this->companies"
                    :group_name="'staff'"
                    :item_name="'peran'"
                    :key="'staff-select-box-0'"
                    :mode="'array'"
                />
            </div>
            <div class="shrink-0 grow" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px]">Akses</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit('1')"
                    :array_selections="$this->companies"
                    :group_name="'staff'"
                    :item_name="'akses'"
                    :key="'staff-select-box-1'"
                    :mode="'array'"
                />
            </div>
            <div
                class="shrink-0 grow-[2]"
                x-data="{ isDropdownOpen: false }"
            >
                <p class="mb-[10px]">Nama</p>
                <livewire:components.projects-select-box
                    :itemSelected="$this->selectBoxInit('2')"
                    :array_selections="$this->companies"
                    :group_name="'staff'"
                    :item_name="'nama'"
                    :key="'staff-select-box-2'"
                    :mode="'array'"
                />
            </div>
            <button
                class="h-[46px] w-[149px] shrink-0 rounded-lg border border-blue-ui px-3 py-2 text-sm font-semibold"
                wire:click="addStaff"
            >
                Tambah Staff
            </button>
        </div>
        {{-- result --}}
        <div
            class="mt-[15px] flex w-full flex-wrap overflow-hidden rounded-lg border bg-white"
        >
            @if (! count($this->staffLists) == 0)
                @foreach ($this->staffLists['staff'] as $groupName => $group)
                    <div class="w-[50%] p-5">
                        <p class="mr-2 whitespace-nowrap">
                            {{ $groupName }}
                        </p>
                        <hr class="block w-full text-center" />
                        <div class="mt-5 flex w-full flex-col gap-y-[10px]">
                            @foreach ($group as $item)
                                <div class="flex w-full gap-x-[10px]">
                                    <x-icon-user class="h-4 w-4" />
                                    <p
                                        class="text-sm font-medium text-[#1F2937]"
                                    >
                                        {{ $item->nama }}
                                    </p>
                                    <div
                                        class="flex items-center justify-center rounded-3xl bg-blue-ui px-[6px] py-[1px] text-center text-[10px] font-medium text-white"
                                    >
                                        {{ $item->peran }}
                                    </div>
                                    <div
                                        class="flex flex-1 items-center justify-end"
                                    >
                                        <div class="h-5 w-5 bg-red-500"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
        <div class="flex-1">
            <div class="flex-1"></div>
        </div>
    </x-project-group-card>
</div>
