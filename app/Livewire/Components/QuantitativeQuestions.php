<?php

namespace App\Livewire\Components;
use App\Services\MyTests\MyTestServices;

use Livewire\Component;

class QuantitativeQuestions extends Component
{
    public $subtest;
    public $allQuestions;
    public $questionAt;
    public $questionInfo;
    public string $testId;
    public string $subtestId;
    private $testServices;

    public function boot()
    {
        $this->testServices = new MyTestServices();
        $this->questionAt = 1;
        foreach ($this->subtest as $items) {
            $this->allQuestions = array_merge(
                ...array_map(
                    fn($items) => $items->detail,
                    $this->subtest->questions
                )
            );
        }
        $this->questionInfo = $items[$this->questionAt - 1];
    }

    public function render()
    {
        return view('livewire.components.quantitative-questions');
    }
}
