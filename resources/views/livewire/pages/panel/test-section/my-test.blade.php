<?php
use App\Services\MyTestServices;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public $myTests;
    private $testService;
    public $tab;

    public $allTestAvailable;
    public $allTestDone;
    public $searchFailed = false;

    #[Url(as: 't')]
    public $tabSelected = 'available on condition';

    public function boot()
    {
        $this->testService = new MyTestServices();
    }

    public function mount()
    {
        $this->myTests = $this->testService->getMyTest($this->tabSelected);

        $this->allTestAvailable = $this->testService->getMyTest('available on condition');
        $this->allTestDone = $this->testService->getMyTest('done');

        $this->tab = [
            (object) [
                'key' => 'available on condition',
                'label' => 'Tersedia',
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'arrayToCount' => $this->allTestAvailable->total_tests,
            ],
            (object) [
                'key' => 'done',
                'label' => 'Selesai',
                'icon' => 'check-square',
                'counter' => true,
                'counterColor' => '#CCFBF1',
                'textCounterColor' => '#115E59',
                'arrayToCount' => $this->allTestDone->total_tests,
            ],
        ];
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;

        if ($this->tabSelected === 'available on condition') {
            $this->myTests = $this->testService->getMyTest('available on condition');
        }
        if ($this->tabSelected === 'done') {
            $this->myTests = $this->testService->getMyTest('done');
        }
    }

    #[On('search something')]
    function search(string $query)
    {
        if ($this->tabSelected === 'available on condition') {
            $this->myTests = $this->testService->getMyTest('available on condition', $query);
        }
        if ($this->tabSelected === 'done') {
            $this->myTests = $this->testService->getMyTest('done', $query);
        }
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Tes Anda</h2>
    <div class="px-8">
        <div class="flex flex-col gap-[30px]">
            <div class="flex gap-40 font-inter">
                <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
                <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
            </div>

            <div class="flex h-auto w-full flex-wrap gap-x-[30px] gap-y-6 font-inter">
                @if ($this->myTests->total_tests === 0)
                    <div class="flex h-full w-full flex-col items-center gap-y-[50px] py-[10px]">
                        <p class="text-xl font-normal text-[#6B7280]">Anda belum memiliki Test.</p>
                        <x-icon-not-found />
                        <a href="/digital-psychotest" wire:navigate>
                            <x-buttons.primary-button
                                type="button"
                                :disabled="false"
                                class="block w-[246px] bg-blue-ui py-[10px] text-[14px] text-white"
                            >
                                Lihat Test Lainnya
                            </x-buttons.primary-button>
                        </a>
                    </div>
                @endif

                @if ($this->myTests->total_tests > 0)
                    @if ($this->tabSelected == 'available on condition')
                        <livewire:components.available-card
                            :available-tests="$this->myTests"
                            :disableFavourite="true"
                        />
                    @else
                        <div class="flex h-auto w-full flex-wrap gap-x-[30px] gap-y-6 font-inter">
                            <livewire:components.feedback-card :myTests="$this->myTests" />
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
