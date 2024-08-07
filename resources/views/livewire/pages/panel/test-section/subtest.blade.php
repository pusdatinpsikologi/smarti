<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Session;

use App\Services\myTests\MyTestServices;

new #[Layout('layouts.confirmation')] class extends Component {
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
}; ?>

<div>first subtest</div>
