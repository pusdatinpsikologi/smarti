<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

use App\Services\myTests\MyTestServices;

new #[Layout('layouts.confirmation')] class extends Component {
    #[Locked]
    public string $testId;

    #[Locked]
    public string $subtestId;

    private $testServices;
    public $subtest;

    public string $answer;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $subtestId)
    {
        $this->testId = $id;
        $this->subtestId = $subtestId;
        $this->subtest = $this->testServices->getSubtestById(
            $id,
            $this->subtestId,
        );
    }

    public function saveAnswer()
    {
        $allAnswer = session('answer', []);
        $currentAnswer = (object) [
            'subtestId' => $this->subtestId,
            'questionId' => 1,
            'answer' => $this->answer,
        ];
        $allAnswer[] = $currentAnswer;
        session(['answer' => $allAnswer]);
    }

    public function showResult()
    {
        $this->testServices->getAllAnswer();
    }

    public function calculateSubtestScore()
    {
        $this->testServices->calculateSubtestScore(
            $this->testId,
            $this->subtestId,
        );
    }
}; ?>

<div wire:click="calculateSubtestScore">first subtest</div>
