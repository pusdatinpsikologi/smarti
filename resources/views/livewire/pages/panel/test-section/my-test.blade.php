<?php
use App\Services\MyTestServices;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public $myTests;
    private $testService;
    public $searchInput;
    public $tabSelected;

    public $searchFailed = false;

    public $statusCount;

    public function boot()
    {
        $this->testService = new MyTestServices();
    }

    public function getMyTest()
    {
        if (Session::has('my-test')) {
            return Session::get('my-test');
        }

        return [];
    }

    public function mount()
    {
        $this->tabSelected = Session::get('tab-selected') ?? 'Available';

        $testUnfiltered = $this->testService->getTestByStatus(
            $this->getMyTest(),
            $this->tabSelected,
        );
        $this->myTests = collect($testUnfiltered)
            ->unique('id')
            ->values()
            ->all();
    }

    function changeTab($tab)
    {
        Session::put('tab-selected', $tab);
        $this->tabSelected = $tab;

        $testUnfiltered = $this->testService->getTestByStatus(
            $this->getMyTest(),
            $this->tabSelected,
        );
        $this->myTests = collect($testUnfiltered)
            ->unique('id')
            ->values()
            ->all();
    }

    function search()
    {
        $testUnfiltered = $this->testService->getTestBySearch(
            $this->searchInput,
            $this->myTests,
        );
        if ($testUnfiltered === 'empty') {
            $this->changeTab($this->tabSelected);
            $this->searchFailed = false;
            return;
        }
        $filteredTests = collect($testUnfiltered)
            ->unique('id')
            ->values()
            ->all();
        if ($filteredTests) {
            $this->myTests = $filteredTests;
        } else {
            $this->searchFailed = true;
        }
    }
    public function countArrayByStatus($value)
    {
        $testUnfiltered = $this->getMyTest();
        $testData = collect($testUnfiltered)
            ->unique('id')
            ->values()
            ->all();
        if ($testData == null) {
            return 0;
        }
        $array = array_filter($testData, function ($test) use ($value) {
            return $test->status->name == strtoupper($value);
        });
        return count($array);
    }
    public function debug()
    {
        dd(Session::get('my-test'));
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold" wire:click="debug">
        Tes Anda
    </h2>
    <div class="px-8">
        {{-- tab --}}

        <div class="flex flex-col gap-[30px]">
            <div class="flex font-inter">
                <div class="relative">
                    <x-icon-search
                        class="absolute bottom-[10px] left-[13px] h-[18px] w-[18px]"
                    />
                    <input
                        type="text"
                        class="mr-[113px] h-[38px] w-[239px] border-gray-200 bg-transparent pl-[35px] text-[15px] font-medium outline-0 focus:ring-0"
                        placeholder="Cari Tes"
                        style="border-width: 0 0 1px"
                        wire:change="search"
                        wire:model.lazy="searchInput"
                    />
                </div>
                <div class="flex h-[38px] w-[272px] gap-x-[10px] border-b">
                    <button
                        class="{{ $this->tabSelected === 'Available' ? 'text-[#1982D2]' : '' }} flex-1 text-[16px] font-medium"
                        wire:click="changeTab('Available')"
                    >
                        <x-icon-clipboard-signature
                            class="inline-block h-[20px] w-[20px] {{ $this->tabSelected === 'Available' ? 'text-[#1982D2]' : '' }} "
                        />
                        Tersedia
                        <span
                            class="inline-block rounded-full bg-[#DBEAFE] px-[8px] py-[2px] text-[12px] text-[#1E40AF]"
                        >
                            <span class="relative -bottom-[1px]">
                                {{ $this->countArrayByStatus('available') }}
                            </span>
                        </span>
                    </button>

                    <button
                        class="{{ $this->tabSelected === 'Done' ? 'text-[#1982D2]' : '' }} flex-1 text-[16px] font-medium"
                        wire:click="changeTab('Done')"
                    >
                        <x-icon-check-square
                            class="inline-block h-[20px] w-[20px] {{ $this->tabSelected === 'Done' ? 'text-[#1982D2]' : '' }}"
                        />
                        Selesai
                        <span
                            class="inline-block rounded-full bg-[#CCFBF1] px-[8px] py-[2px] text-[12px] text-[#115E59]"
                        >
                            <span class="relative -bottom-[1px]">
                                {{ $this->countArrayByStatus('done') }}
                            </span>
                        </span>
                    </button>
                </div>
            </div>

            <div
                class="flex h-auto w-full flex-wrap gap-x-[30px] gap-y-6 font-inter"
            >
                @if ($this->searchFailed)
                    <p>Test yang anda cari tidak tersedia!</p>
                @elseif (empty($this->myTests))
                    <div
                        class="flex h-full w-full flex-col items-center gap-y-[50px] py-[10px]"
                    >
                        <p class="text-xl font-normal text-[#6B7280]">
                            Anda belum memiliki Test.
                        </p>
                        <x-icon-not-found />
                        <a href="/digital-psychotest" wire:navigate>
                            <x-primary-button
                                type="button"
                                :disabled="false"
                                class="block w-[246px] py-[10px] text-[14px] text-white"
                            >
                                Lihat Test Lainnya
                            </x-primary-button>
                        </a>
                    </div>
                @else
                    <livewire:components.available-card
                        :available-tests="$this->myTests"
                    />
                @endif
            </div>
        </div>
    </div>
</div>
