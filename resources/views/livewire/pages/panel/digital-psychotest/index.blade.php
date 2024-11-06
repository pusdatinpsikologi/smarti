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
        $dummyPackage = (object) [
            'title' => 'Tes Intelegensi (IQ)',
            'date' => '19 Agustus 2024',
            'time' => '09:00-10:00 WIB',
        ];
        foreach ($this->availableTests as $key => $item) {
            $this->availableTests[$key]->package_test_id = [$dummyPackage, $dummyPackage];
        }
    }

    #[On('search something')]
    public function search(string $query)
    {
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">
        {{ __('Psikotes Digital') }}
    </h2>
    <div class="flex flex-col gap-[30px] px-8">
        <livewire:components.search placeholder="{{ __('Cari Tes') }}" />

        <livewire:components.available-card :available-tests="$this->availableTests" />
    </div>
</div>
