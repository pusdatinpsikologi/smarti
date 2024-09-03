<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\MyTestServices;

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
