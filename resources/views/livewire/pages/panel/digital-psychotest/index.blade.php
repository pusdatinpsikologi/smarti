<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\MyTestServices;

new #[Layout('layouts.app')] class extends Component {
    private $testService;
    public $searchInput;
    public $availableTests = [];

    public function boot()
    {
        $this->testService = new MyTestServices();
    }

    public function mount()
    {
        $this->availableTests =
            Session::get('available-test') ?? $this->testService->getAllTests();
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

        <livewire:components.available-card
            :available-tests="$this->availableTests"
        />
    </div>
</div>
