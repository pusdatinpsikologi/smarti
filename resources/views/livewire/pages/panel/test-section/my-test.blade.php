<?php
use App\Services\MyTestServices;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public $myTests;
    private $testService;
    public $tabSelected;
    public $tab;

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
        $this->tab = [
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

        $testUnfiltered = $this->testService->getTestByStatus(
            $this->getMyTest(),
            $this->tabSelected,
        );
        $this->myTests = collect($testUnfiltered)
            ->unique('id')
            ->values()
            ->all();
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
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

    #[On('search something')]
    function search(string $query)
    {
        $testUnfiltered = $this->testService->getTestBySearch(
            $query,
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
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Tes Anda</h2>
    <div class="px-8">
        {{-- tab --}}

        <div class="flex flex-col gap-[30px]">
            <div class="flex font-inter">
                <livewire:components.search
                    placeholder="{{ __('Cari Tes') }}"
                />

                <livewire:components.tab
                    :tab="$tab"
                    :tabSelected="$tabSelected"
                    :arrayTabToCount="$this->getMyTest()"
                />
                {{--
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
                --}}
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
                        :disableFavourite="true"
                    />
                @endif
            </div>
        </div>
    </div>
</div>
