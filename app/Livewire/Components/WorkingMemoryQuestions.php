<?php

namespace App\Livewire\Components;

use Livewire\Component;

class WorkingMemoryQuestions extends Component
{
    public $subtest;
    public string $testId;
    public string $subtestId;

    public function render()
    {
        return view('livewire.components.working-memory-questions');
    }
}
