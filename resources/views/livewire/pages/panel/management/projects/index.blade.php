<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component {
    public $myTests;
    private $testService;
    public $tab;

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
    public function countArrayByStatus($value)
    {
        // $testUnfiltered = $this->getMyTest();
        // $testData = collect($testUnfiltered)
        //     ->unique('id')
        //     ->values()
        //     ->all();
        // if ($testData == null) {
        //     return 0;
        // }
        // $array = array_filter($testData, function ($test) use ($value) {
        //     return $test->status->name == strtoupper($value);
        // });
        // return count($array);
        return 0;
    }
    public function tabChecker($condition, $returnValue, $default = '')
    {
        if ($this->tabSelected == $condition) {
            return $returnValue;
        }
        return $default;
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-8">
    <div class="">
        <h2 class="py-8 font-quicksand text-3xl font-bold">Proyek</h2>
        {{-- header --}}
        <div class="flex h-auto">
            {{-- search --}}
            <livewire:components.search placeholder="{{ __('Cari Tes') }}" />

            {{-- tab container --}}
            <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
        </div>
    </div>

    <x-flex-empty-data-ui
        :message="'Anda belum memiliki Paket Tes Psikologi'"
        :icon="'frown-box'"
        :btnMsg="'Buat Paket Tes Baru'"
        :btnLink="'/projects/add'"
    />
</div>
