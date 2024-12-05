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
        $this->renderedTests = $this->tabSelected == 'all' ? Session::get('favorite-test') : [];
    }

    #[On('search something')]
    function search(string $query)
    {
        $filteredTests = $this->testService->getTestBySearch($query, $this->favoriteTests);

        if ($filteredTests === 'empty') {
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
    <div>
        <h2 class="py-8 font-quicksand text-3xl font-bold">Tes Favorite Anda</h2>
        <div class="flex h-auto w-full">
            <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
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
            {{-- <livewire:components.available-card :available-tests="$this->renderedTests" :inFavourite="true" /> --}}
        @endif
    </main>
</div>
