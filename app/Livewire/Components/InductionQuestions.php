<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Services\MyTestServices;

class InductionQuestions extends Component
{
    public string $testId;
    public $subtest;
    public string $subtestId;
    private $testServices;
    public function boot()
    {
        dd($this->subtest);
        $this->testServices = new MyTestServices();
    }
    public function render()
    {
        return view('livewire.components.induction-questions');
    }
}
