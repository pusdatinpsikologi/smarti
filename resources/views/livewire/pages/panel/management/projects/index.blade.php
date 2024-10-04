<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    public $myTests;
    private $testService;
    public $tab;
    public $pageData = [];

    public $tabSelected;

    public $searchFailed = false;

    public $statusCount;
    public function mount()
    {
        $this->tab = [
            (object) [
                'key' => 'all',
                'label' => 'Semua Tes',
                'icon' => 'list-todo-white',
                'counter' => false,
            ],
            (object) [
                'key' => 'active',
                'label' => 'Aktif',
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
            ],
            (object) [
                'key' => 'done',
                'label' => 'Selesai',
                'icon' => 'check-square',
                'counter' => true,
                'counterColor' => '#CCFBF1',
                'textCounterColor' => '#115E59',
            ],
        ];
        $this->tabSelected = $this->tab[0]->key;
    }

    #[On('search something')]
    function search(string $query)
    {
        // $testUnfiltered = $this->testService->getTestBySearch(
        //     $query,
        //     $this->myTests,
        // );
        // if ($testUnfiltered === 'empty') {
        //     $this->changeTab($this->tabSelected);
        //     $this->searchFailed = false;
        //     return;
        // }
        // $filteredTests = collect($testUnfiltered)
        //     ->unique('id')
        //     ->values()
        //     ->all();
        // if ($filteredTests) {
        //     $this->myTests = $filteredTests;
        // } else {
        //     $this->searchFailed = true;
        // }
    }
    #[On('changeTab')]
    function changeTab($tab)
    {
        Session::put('tab-selected', $tab);
        $this->tabSelected = $tab;
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-8">
    <h2 class="py-8 font-quicksand text-3xl font-bold">Proyek</h2>
    @if (! $this->pageData)
        <div class="">
            {{-- header --}}
            <div class="flex h-auto">
                {{-- search --}}
                <livewire:components.search
                    placeholder="{{ __('Cari Tes') }}"
                />

                {{-- tab container --}}
                <livewire:components.tab
                    :tab="$tab"
                    :tabSelected="$tabSelected"
                />
            </div>
        </div>
        <div class="flex flex-1 flex-wrap gap-x-[30px] gap-y-[30px]">
            {{-- card --}}
            @for ($i = 0; $i < 10; $i++)
                <div
                    class="flex h-[356px] w-[316px] shrink-0 flex-col overflow-hidden rounded-lg border bg-white"
                >
                    {{-- img container --}}
                    <div
                        class="w-ful h-[225px] bg-cover bg-top bg-no-repeat"
                        style="
                            background-image: url('/images/minat-karir-img.jpg');
                        "
                    ></div>
                    {{-- body --}}
                    <div class="flex flex-1 flex-col px-5 py-3">
                        <div class="text-xs font-normal text-[#6B7280]">
                            <h3 class="text-base font-semibold text-[#1F2937]">
                                Psikotes Farmasi
                            </h3>
                            <p>
                                120924UL PT.
                                <br />
                                Unilever Indonesia
                            </p>
                        </div>
                        <div
                            class="mt-[16px] flex h-[46px] gap-x-[10px] text-blue-ui"
                        >
                            <button
                                class="flex-1 rounded-lg border border-blue-ui px-3 py-2 text-sm font-semibold"
                            >
                                Detil Proyek
                            </button>
                            <button
                                class="h-full rounded-lg border border-blue-ui px-3 text-center font-inter text-lg font-[800]"
                            >
                                . . .
                            </button>
                        </div>
                    </div>
                </div>
            @endfor

            <div
                class="flex h-[356px] w-[315px] shrink-0 flex-col items-center justify-center rounded-lg border bg-radial-gradient-sky py-5"
            >
                <x-icon-open-box />
                <div class="flex flex-1 items-end">
                    <a href="/projects/add">
                        <x-primary-button class="px-4 py-3 text-white">
                            Buat Proyek Baru
                        </x-primary-button>
                    </a>
                </div>
            </div>
        </div>
    @else
        <x-flex-empty-data-ui
            :message="'Anda belum memiliki Paket Tes Psikologi'"
            :icon="'frown-box'"
            :btnMsg="'Buat Paket Tes Baru'"
            :btnLink="'/projects/add'"
        />
    @endif
</div>
