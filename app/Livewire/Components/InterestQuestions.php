<?php

namespace App\Livewire\Components;

use App\Services\MyTestServices;
use Livewire\Component;

class InterestQuestions extends Component
{
    public string $testId;
    public string $subtestId;
    public $subtest;
    private $testServices;

    public function boot()
    {
        // $this->testServices = new MyTestServices();
    }
    public function render()
    {
        return view('livewire.components.interest-questions');
    }
}
