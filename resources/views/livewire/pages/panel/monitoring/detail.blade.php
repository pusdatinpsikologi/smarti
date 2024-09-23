<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    public function boot()
    {
    }

    public function mount()
    {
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
    <livewire:components.monitoring-pagination />
</section>
