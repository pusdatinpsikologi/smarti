<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\MyTestServices;
use App\Services\DigitalPsychotestService;

new #[Layout('layouts.app')] class extends Component {
    private $testService;
    private $digitalPsychotestService;

    public $searchInput;
    public $availableTests = [];

    public function boot(DigitalPsychotestService $digitalPsychotestService)
    {
        $this->testService = new MyTestServices();
        $this->digitalPsychotestService = $digitalPsychotestService;
    }

    public function mount()
    {
        $this->availableTests = $this->digitalPsychotestService->getAllDigitalPsychotest();
    }

    #[On('search something')]
    public function search(string $query)
    {
    }
}; ?>

<div class="flex h-screen w-full flex-col overflow-y-auto">
    <h2 class="p-8 font-quicksand text-3xl font-bold">
        {{ __('Psikotes Digital') }}
    </h2>
    <div class="flex h-full w-full flex-1 flex-col gap-[30px] px-8">
        @if ($this->availableTests->total_tests === 0)
            <div class="flex flex-1 flex-col items-center gap-y-[50px] py-[10px]">
                <p class="text-xl font-normal text-secondary-gray">Anda belum memiliki Tes Psikologi</p>
                <x-icon-clipboard-colorfull />
            </div>
        @endif

        @if ($this->availableTests->total_tests > 0)
            <livewire:components.search placeholder="{{ __('Cari Tes') }}" />

            <div class="flex gap-[30px]">
                @foreach ($this->availableTests->tests as $test)
                    <livewire:components.available-card :test="$test" />
                @endforeach
            </div>
        @endif
    </div>
</div>
