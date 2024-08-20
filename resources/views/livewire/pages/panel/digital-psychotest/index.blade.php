<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\MyTests\MyTestServices;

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
        $this->availableTests = $this->testService->getAllTests();
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Tes Tersedia</h2>
    <livewire:components.available-card
        :available-tests="$this->availableTests"
    />
</div>
