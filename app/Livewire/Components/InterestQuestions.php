<?php

namespace App\Livewire\Components;

use App\Services\MyTestServices;
use Livewire\Component;
use Illuminate\Support\Facades\Session;

class InterestQuestions extends Component
{
    public string $testId;
    public string $subtestId;
    public $subtest;
    private $testServices;

    public $questionAt;
    public $questionsLists;
    public $totalQuestions;
    public $questionsParagraph;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount()
    {

    }

    public function render()
    {
        return view('livewire.components.interest-questions');
    }
}
