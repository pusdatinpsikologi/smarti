<?php

use App\Services\Yourtests\YourTestServices;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    private $testService;
    public $myTests;

    public function boot(YourTestServices $yourTest)
    {
        $this->testService = $yourTest;
    }

    public function mount()
    {
        $this->myTests = $this->testService->getAllTests();
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Tes Anda</h2>
    <div class="px-8">
        <div class="flex gap-10">
            @foreach ($myTests as $test)
                <div wire:key="{{ $test->id }}">
                    <p>Name: {{ $test->name }}</p>
                    <p>Email: {{ $test->email }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
