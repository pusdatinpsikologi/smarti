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

        $this->myTests = $this->testService->getTestByStatus(
            $this->getMyTest(),
            $this->tabSelected,
        );

        // $this->statusCount = $this->testService->getTestByStatus($this->myTests, '', true);
        // dd($this->myTests);
    }

    function changeTab($tab)
    {
        Session::put('tab-selected', $tab);
        $this->tabSelected = $tab;

        $this->myTests = $this->testService->getTestByStatus(
            $this->getMyTest(),
            $tab,
        );
        // dd($this->myTests);
    }

    function search()
    {
        $filteredTests = $this->testService->getTestBySearch(
            $this->searchInput,
        );
        dd($filteredTests);
        if ($filteredTests === 'empty') {
            $this->changeTab($this->tabSelected);
            $this->searchFailed = false;
            return;
        }
        if ($filteredTests) {
            $this->myTests = $filteredTests;
        } else {
            $this->searchFailed = true;
        }
    }
    public function countArrayByStatus($value)
    {
        $testData = $this->getMyTest();
        if ($testData == null) {
            return 0;
        }
        $array = array_filter($testData, function ($test) use ($value) {
            return $test->status->name == strtoupper($value);
        });
        return count($array);
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Tes Anda</h2>
    <div class="px-8">
        {{-- tab --}}

        <div class="flex flex-col gap-10">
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
                            {{ $this->countArrayByStatus('available') }}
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
                            {{ $this->countArrayByStatus('done') }}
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
                    <p>no data blud!</p>
                @else
                    <livewire:components.available-card
                        :available-tests="$this->myTests"
                    />
                @endif
            </div>
        </div>
    </div>
</div>
