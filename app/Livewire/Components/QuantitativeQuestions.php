<?php

namespace App\Livewire\Components;
use App\Services\MyTests\MyTestServices;

use Livewire\Component;

class QuantitativeQuestions extends Component
{
    public $subtest;
    public string $testId;
    public string $subtestId;
    private $testServices;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function render()
    {
        return view('livewire.components.quantitative-questions');
    }
}
