<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\MyTests\MyTestServices;

new #[Layout('layouts.app')] class extends Component {
    private $testService;
    public $searchInput;
    public $availableTests;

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
    <div class="px-8">
        <div
            class="mt-[41px] flex h-auto w-full flex-wrap gap-x-[30px] gap-y-6 font-inter"
        >
            @foreach ($this->availableTests as $test)
                <x-available-test-card :object="$test" />
            @endforeach
        </div>
    </div>
</div>
