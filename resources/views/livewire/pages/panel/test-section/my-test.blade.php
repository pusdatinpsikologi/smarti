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
                <div wire:key="{{ $test->id }}" class="flex flex-col gap-2">
                    <p>Name: {{ $test->name }}</p>
                    <p>Description: {{ $test->description }}</p>
                    <p>Start Date: {{ $test->start_date }}</p>

                    <p>End Date: {{ $test->end_date }}</p>
                    <p>Shift: {{ $test->shift }}</p>

                    <x-primary-button
                        class="px-4 py-[14px] text-sm text-white"
                        href="/my-test/{{ $test->id }}/detail"
                        wire:navigate
                    >
                        {{ __('Lihat Detail Tes') }}
                    </x-primary-button>
                </div>
            @endforeach
        </div>
    </div>
</div>
