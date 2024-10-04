<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\FavoriteTestService;
use App\Services\MyTestServices;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    private $favorite_test_service;
    private $testService;
    public $favoriteTests = [];
    public $renderedTests = [];
    public $tab;
    public $tabSelected;
    public $searchFailed = false;

    public function boot()
    {
        $this->favorite_test_service = new FavoriteTestService();
        $this->testService = new MyTestServices();
    }

    public function mount()
    {
        $this->favoriteTests = $this->favorite_test_service->getFavoriteTest();
        $this->tabSelected = 'all';
        $this->renderedTests =
            $this->tabSelected == 'all' ? Session::get('favorite-test') : [];
        $this->tab = [
            (object) [
                'key' => 'all',
                'label' => 'Semua Tes',
                'icon' => 'list-todo-white',
                'counter' => false,
            ],
            (object) [
                'key' => 'available',
                'label' => 'Available',
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
            ],
            (object) [
                'key' => 'done',
                'label' => 'Done',
                'icon' => 'check-square',
                'counter' => true,
                'counterColor' => '#CCFBF1',
                'textCounterColor' => '#115E59',
            ],
        ];
        $this->tabSelected = $this->tab[0]->key;
    }

    #[On('changeTab')]
    public function changeTab($value)
    {
        $this->tabSelected = $value;
        if ($this->favoriteTests == null) {
            return;
        }
        if ($value == 'all') {
            $this->renderedTests = $this->favoriteTests;
            return;
        }
        $this->renderedTests = array_filter($this->favoriteTests, function (
            $test,
        ) use ($value) {
            return $test->status->name == strtoupper($value);
        });
    }

    #[On('search something')]
    function search(string $query)
    {
        $filteredTests = $this->testService->getTestBySearch(
            $query,
            $this->favoriteTests,
        );

        if ($filteredTests === 'empty') {
            $this->changeTab($this->selectedTab);
            $this->searchFailed = false;
            return;
        }
        if ($filteredTests) {
            $this->renderedTests = $filteredTests;
        } else {
            $this->searchFailed = true;
        }
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-8">
    <div class="">
        <h2 class="py-8 font-quicksand text-3xl font-bold">
            Tes Favorite Anda
        </h2>
        {{-- header --}}
        <div class="flex h-auto w-full">
            {{-- search --}}
            <livewire:components.search placeholder="{{ __('Cari Tes') }}" />

            {{-- tab container --}}
            <livewire:components.tab
                :tab="$tab"
                :tabSelected="$tabSelected"
                :arrayTabToCount="$favoriteTests"
            />
        </div>
    </div>
    <main class="h-full w-full flex-1">
        @if (empty($this->renderedTests))
            <x-flex-empty-data-ui
                :message="'Anda belum memiliki Psikotes Digital Favorit.'"
                :icon="'not-found'"
                :btnMsg="'Lihat Psikotes Digital Lainnya'"
                :btnLink="'/digital-psychotest'"
            />
        @elseif ($this->searchFailed)
            <p>Test yang anda cari tidak tersedia!</p>
        @else
            <livewire:components.available-card
                :available-tests="$this->renderedTests"
                :inFavourite="true"
            />
        @endif
    </main>
</div>
