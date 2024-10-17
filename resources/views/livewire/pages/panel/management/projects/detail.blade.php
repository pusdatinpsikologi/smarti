<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public function mount()
    {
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
}; ?>

<div
    class="flex h-screen w-full flex-col overflow-y-auto pb-10 pl-8 pr-[38px] pt-10"
    x-data="{ isTestDropdownOpen: false, isWarningDropdownOpen: true }"
>
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <p class="mt-[10px] font-quicksand text-3xl font-bold">Psikotes Farmasi</p>

    {{-- header --}}
    <div class="mt-[26px] flex w-full gap-x-[30px]">
        {{-- img --}}
        <div
            class="h-[200px] w-[316px] overflow-hidden rounded-lg bg-cover bg-center"
            style="background-image: url('/private/thumbnails/career-interest-test.jpg')"
        ></div>

        {{-- info --}}
        <div class="flex-1">
            {{-- border --}}
            <div class="flex items-center gap-x-4">
                <p class="text-sm font-medium text-[#1F2937]">Klien</p>
                <span class="h-[1px] w-full bg-[#E5E7EB]"></span>
            </div>
            <div class="mt-[16px] flex items-center gap-x-2">
                <x-icon-badge-check class="h-4 w-4" />
                <p class="text-sm font-medium text-[#1F2937]">ID : 120924UL</p>
            </div>
            <div class="mt-2 flex items-center gap-x-2">
                <x-icon-building-2 class="h-4 w-4" />
                <p class="text-sm font-medium text-[#1F2937]">PT. Unilever Indonesia</p>
            </div>
            <div class="mt-2 flex items-center gap-x-2">
                <x-icon-user class="h-4 w-4" />
                <p class="text-sm font-medium text-[#1F2937]">Emilia Regar</p>
            </div>
            <div class="mt-2 flex items-center gap-x-2">
                <x-icon-smartphone class="h-4 w-4" />
                <p class="text-sm font-medium text-[#1F2937]">+62 812345678</p>
            </div>
        </div>
        <div class="flex w-fit flex-col items-center justify-center gap-y-4">
            <button
                class="flex items-center justify-center gap-x-[10px] rounded-lg border border-[#991B1B] bg-transparent px-3 py-3 text-[15px] font-medium text-[#991B1B]"
            >
                <x-icon-trash-2 class="text-[#991B1B]" />
                Hapus Proyek
            </button>
            <button
                class="flex w-full items-center justify-center gap-x-[10px] rounded-lg border border-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui"
            >
                <x-icon-pencil-line class="text-blue-ui" />
                Ubah Proyek
            </button>
        </div>
    </div>
    <div class="mt-[30px] w-full">
        <div class="mb-4 flex w-full items-center gap-x-4">
            <p class="whitespace-nowrap text-sm font-medium text-[#1F2937]">Staff Bertugas</p>
            <span class="h-[1px] w-full bg-[#E5E7EB]"></span>
        </div>
        <div class="flex w-full gap-x-[30px]">
            @for ($i = 0; $i < 4; $i++)
                <div class="flex flex-1 items-center gap-x-2">
                    <x-icon-user class="h-4 w-4" />
                    <div class="">
                        <p class="text-xs text-[#6B7280]">Manajer Proyek</p>
                        <p class="text-sm font-medium text-[#1F2937]">Dirma Wijaya, Viko Anwar</p>
                    </div>
                </div>
            @endfor
        </div>
    </div>
    <table class="mt-[30px] min-w-full text-[15px] font-medium">
        <x-tables.table-header>
            <th class="min-w-[110px] py-4 pl-5 text-start text-[#6B7280]">Kode Tes</th>
            <th class="min-w-[283px] max-w-fit pl-4 text-start text-[#6B7280]">Nama Tes</th>
            <th class="min-w-[140px] pl-4 text-start text-[#6B7280]">Harga</th>
            <th class="min-w-[100px] pl-4 text-start text-[#6B7280]">Shift</th>
            <th class="min-w-[100px] pl-4 text-start text-[#6B7280]">Jadwal Tes</th>
        </x-tables.table-header>

        <x-tables.table-body class="">
            @for ($i = 0; $i < 4; $i++)
                <tr class="border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white">
                    <td class="px-4 py-4">0123222</td>
                    <td class="px-4 py-2">Tes Intelligence (IQ)</td>
                    <td class="px-4 py-2">Rp 250.000</td>
                    <td class="px-4 py-2">Shift 1</td>

                    <td class="px-4 py-2">19/08/2024 10.30 - 11.30</td>
                </tr>
            @endfor
        </x-tables.table-body>
    </table>
</div>
