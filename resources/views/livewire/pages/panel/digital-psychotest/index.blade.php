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

    #[Locked]
    public $companyID;

    public $searchInput;
    public $availableTests = [];

    public function boot(DigitalPsychotestService $digitalPsychotestService)
    {
        $this->testService = new MyTestServices();
        $this->digitalPsychotestService = $digitalPsychotestService;
    }

    public function mount()
    {
        $this->companyID = auth()->user()->companies->app_id;
        $this->availableTests = $this->digitalPsychotestService->getAllDigitalPsychotestByCompany($this->companyID);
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
