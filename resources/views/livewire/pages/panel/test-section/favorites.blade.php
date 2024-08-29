<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\FavoriteTestService;
use App\Services\MyTestServices;

new #[Layout('layouts.app')] class extends Component {
    private $favorite_test_service;
    private $testService;
    public $searchInput;
    public $favoriteTests = [];
    public $renderedTests = [];
    public $selectedTab;
    public $searchFailed = false;

    public function boot()
    {
        $this->favorite_test_service = new FavoriteTestService();
        $this->testService = new MyTestServices();
    }

    public function mount()
    {
        $this->favoriteTests = $this->favorite_test_service->getFavoriteTest();
        $this->selectedTab = 'all';
        $this->renderedTests = $this->selectedTab == 'all' ? Session::get('favorite-test') : [];
    }

    public function changeTab($value)
    {
        $this->selectedTab = $value;
        if ($this->favoriteTests == null) {
            return;
        }
        if ($value == 'all') {
            $this->renderedTests = $this->favoriteTests;
            return;
        }
        $this->renderedTests = array_filter($this->favoriteTests, function ($test) use ($value) {
            return $test->status->name == strtoupper($value);
        });
    }

    public function countArrayByStatus($value)
    {
        if ($this->favoriteTests == null) {
            return 0;
        }
        $array = array_filter($this->favoriteTests, function ($test) use ($value) {
            return $test->status->name == strtoupper($value);
        });
        return count($array);
    }
    function search()
    {
        $filteredTests = $this->testService->getTestBySearch($this->searchInput, $this->favoriteTests);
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

    public function tabChecker($condition, $returnValue, $default = '')
    {
        if ($this->selectedTab == $condition) {
            return $returnValue;
        }
        return $default;
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 pl-8">
    <div class="">
        <h2 class="py-8 font-quicksand text-3xl font-bold">
            Tes Favorite Anda
        </h2>
        {{-- header --}}
        <div class="flex h-auto w-full">
            {{-- search --}}
            <div class="relative mr-[5%]">
                <x-icon-search class="absolute bottom-[11px] left-[13px] h-[18px] w-[18px]" />
                <input type="text"
                    class="h-[38px] w-[239px] border-gray-200 bg-transparent pl-[35px] text-[15px] font-medium outline-0 focus:ring-0"
                    placeholder="Cari Tes" style="border-width: 0 0 1px" wire:change="search"
                    wire:model.lazy="searchInput" />
            </div>
            {{-- tab container --}}
            <div class="flex w-auto flex-col justify-end">
                <div class="mx-3 inline-flex flex-nowrap">
                    <button wire:click="changeTab('all')"
                        class="{{ $this->tabChecker('all', 'text-blue-ui') }} relative flex items-center px-[22px] pb-2 text-[14px] font-medium xl:text-[16px]">
                        <x-icon-clipboard-signature
                            class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]" />
                        <p>Semua Tes</p>

                        <div
                            class="{{ $this->tabChecker('all', 'bg-blue-ui') }} absolute inset-x-0 bottom-0 h-[2px] w-full">
                        </div>
                    </button>
                    <button wire:click="changeTab('available')"
                        class="{{ $this->tabChecker('available', 'text-blue-ui', '#1982D2') }} relative flex items-center px-[22px] pb-2 text-[14px] font-medium xl:text-[16px]">
                        <x-icon-clipboard-signature
                            class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]" />
                        <p>Available</p>
                        <span
                            class="ml-2 inline-block rounded-full bg-[#DBEAFE] px-[8px] py-[2px] text-[12px] text-[#1E40AF]">
                            {{ $this->countArrayByStatus('available') }}
                        </span>
                        <div
                            class="{{ $this->tabChecker('available', 'bg-blue-ui', '#1982D2') }} absolute inset-x-0 bottom-0 h-[2px] w-full">
                        </div>
                    </button>
                    <button wire:click="changeTab('done')"
                        class="{{ $this->tabChecker('done', 'text-blue-ui') }} relative flex items-center px-[22px] pb-2 text-[14px] font-medium xl:text-[16px]">
                        <x-icon-clipboard-signature
                            class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]" />
                        <p>Done</p>
                        <span
                            class="ml-2 inline-block rounded-full bg-[#DBEAFE] px-[8px] py-[2px] text-[12px] text-[#1E40AF]">
                            {{ $this->countArrayByStatus('done') }}
                        </span>
                        <div
                            class="{{ $this->tabChecker('done', 'bg-blue-ui', '#1982D2') }} absolute inset-x-0 bottom-0 h-[2px] w-full">
                        </div>
                    </button>
                </div>
                {{--
                    <div
                    class="justify-{{ ($this->selectedTab == 'all' ? 'start' : $this->selectedTab == 'available') ? 'center' : 'end' }} mt-2 flex h-[2px] bg-[#E5E7EB]"
                    >
                    <div
                    class="z-30 h-full w-1/3 bg-blue-ui transition-all duration-300"
                    ></div>
                    </div>
                --}}
            </div>
        </div>
    </div>
    <main class="h-full w-full flex-1">
        @if (empty($this->renderedTests))
            <div class="flex h-full w-full flex-col items-center gap-y-[50px] py-[10px]">
                <p class="text-xl font-normal text-[#6B7280]">
                    Anda belum memiliki Psikotes Digital Favorit.
                </p>
                <x-icon-not-found />
                <a href="/digital-psychotest" wire:navigate>
                    <x-primary-button type="button" :disabled="false"
                        class="block w-[246px] py-[10px] text-[14px] text-white">
                        Lihat Psikotes Digital Lainnya
                    </x-primary-button>
                </a>
            </div>
        @elseif ($this->searchFailed)
            <p>Test yang anda cari tidak tersedia!</p>
        @else
            <livewire:components.available-card :available-tests="$this->renderedTests" />
        @endif
    </main>
</div>
