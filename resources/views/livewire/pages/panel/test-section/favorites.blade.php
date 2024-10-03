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
        $this->renderedTests =
            $this->selectedTab == 'all' ? Session::get('favorite-test') : [];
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
        $this->renderedTests = array_filter($this->favoriteTests, function (
            $test,
        ) use ($value) {
            return $test->status->name == strtoupper($value);
        });
    }

    public function countArrayByStatus($value)
    {
        if ($this->favoriteTests == null) {
            return 0;
        }
        $array = array_filter($this->favoriteTests, function ($test) use (
            $value,
        ) {
            return $test->status->name == strtoupper($value);
        });
        return count($array);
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

    public function tabChecker($condition, $returnValue, $default = '')
    {
        if ($this->selectedTab == $condition) {
            return $returnValue;
        }
        return $default;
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
            <div class="flex w-auto flex-col justify-end">
                <div class="mx-3 inline-flex flex-nowrap">
                    <button
                        wire:click="changeTab('all')"
                        class="{{ $this->tabChecker('all', 'text-blue-ui') }} relative flex items-center px-[22px] pb-2 text-[14px] font-medium xl:text-[16px]"
                    >
                        <x-icon-list-todo-white
                            class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]"
                        />
                        <p>Semua Tes</p>

                        <div
                            class="{{ $this->tabChecker('all', 'bg-blue-ui', 'bg-[#E5E7EB]') }} absolute inset-x-0 bottom-0 h-[2px] w-full"
                        ></div>
                    </button>
                    <button
                        wire:click="changeTab('available')"
                        class="{{ $this->tabChecker('available', 'text-blue-ui', '#1982D2') }} relative flex items-center px-[22px] pb-2 text-[14px] font-medium xl:text-[16px]"
                    >
                        <x-icon-clipboard-signature
                            class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]"
                        />
                        <p>Available</p>
                        <span
                            class="ml-2 inline-block rounded-full bg-[#DBEAFE] px-[8px] py-[2px] text-[12px] text-[#1E40AF]"
                        >
                            <span class="relative -bottom-[1px]">
                                {{ $this->countArrayByStatus('available') }}
                            </span>
                        </span>
                        <div
                            class="{{ $this->tabChecker('available', 'bg-blue-ui', 'bg-[#E5E7EB]') }} absolute inset-x-0 bottom-0 h-[2px] w-full"
                        ></div>
                    </button>
                    <button
                        wire:click="changeTab('done')"
                        class="{{ $this->tabChecker('done', 'text-blue-ui') }} relative flex items-center px-[22px] pb-2 text-[14px] font-medium xl:text-[16px]"
                    >
                        <x-icon-check-square
                            class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]"
                        />
                        <p>Done</p>
                        <span
                            class="ml-2 inline-block rounded-full bg-[#CCFBF1] px-[8px] py-[2px] text-[12px] text-[#115E59]"
                        >
                            <span class="relative -bottom-[1px]">
                                {{ $this->countArrayByStatus('done') }}
                            </span>
                        </span>
                        <div
                            class="{{ $this->tabChecker('done', 'bg-blue-ui', 'bg-[#E5E7EB]') }} absolute inset-x-0 bottom-0 h-[2px] w-full"
                        ></div>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <main class="h-full w-full flex-1">
        @if (empty($this->renderedTests))
            <div
                class="flex h-full w-full flex-col items-center gap-y-[50px] py-[10px]"
            >
                <p class="text-xl font-normal text-[#6B7280]">
                    Anda belum memiliki Psikotes Digital Favorit.
                </p>
                <x-icon-not-found />
                <a href="/digital-psychotest" wire:navigate>
                    <x-primary-button
                        type="button"
                        :disabled="false"
                        class="block w-[246px] py-[10px] text-[14px] text-white"
                    >
                        Lihat Psikotes Digital Lainnya
                    </x-primary-button>
                </a>
            </div>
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
