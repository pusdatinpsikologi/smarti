<?php

namespace App\Livewire\Components;

use App\Services\MyTestServices;
use Livewire\Attributes\On;
use Livewire\Component;

class WorkingMemoryQuestions extends Component
{
    private $testServices;
    public $question;

    public $description;
    public $subtest;
    public int $questionAt;
    public string $testId;
    public string $subtestId;

    public $answer;
    public int $subtestOrder;

    public $selectedAnswer;
    public array $questionList = [];
    public int $totalQuestions;
    public string $currentQuestionId;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount()
    {
        $this->questionAt = 1;

        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);

        $this->question = $this->questionList[$this->questionAt];

        $this->totalQuestions = $this->subtest->settings->number_of_questions;

        $this->currentQuestionId = $this->question->id;

        $this->dispatchStartQuestion();
    }

    public function dispatchStartQuestion()
    {
        $this->description = strip_tags($this->question->description);
        $this->dispatch('start-question', description: $this->description, selectedAnswer: $this->selectedAnswer);
    }

    public function dispatchStopQuestion()
    {
        $this->dispatch('stop-question');
    }

    public function moveToPreviousQuestion()
    {
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        if (!empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->saveAnswer();
            $this->selectedAnswer = '';
        }

        $this->questionAt = $value;
    }

    public function getLatestSubtest($updated_subtest)
    {
        $this->subtest = $updated_subtest;
        $this->subtest = array_values(
            array_filter($this->subtest, function ($item) {
                return $item->id === $this->subtestId;
            })
        )[0];
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);
        $this->questionAt = min($this->questionList, $this->questionAt + 1);
        $this->question = $this->questionList[$this->questionAt];
        $this->description = strip_tags($this->question->description);
        $this->dispatch('start-question', description: $this->description, selectedAnswer: $this->selectedAnswer);
    }

    public function answerTheQuestion()
    {
        $this->currentQuestionId = $this->question->id;

        $updated_subtest = $this->testServices->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->selectedAnswer
        );

        $this->getLatestSubtest($updated_subtest);
    }

    public function moveToNextQuestion()
    {
        $this->answerTheQuestion();
        $this->reset('selectedAnswer');
    }

    public function saveAnswer()
    {
        $isUpdated = false;
        $allAnswer = session('answer', []);
        foreach ($allAnswer as $index => $answer) {
            if ($answer->currentQuestionId == $this->currentQuestionId) {
                $allAnswer[$index]->answer = $this->selectedAnswer;
                $isUpdated = true;
                break;
            }
        }
        if (!$isUpdated) {
            $currentAnswer = (object) [
                'subtestId' => $this->subtestId,
                'currentQuestionId' => $this->currentQuestionId,
                'answer' => $this->answer,
            ];
            $allAnswer[] = $currentAnswer;
        }
        session(['answer' => $allAnswer]);
    }

    public function render()
    {
        return view('livewire.components.working-memory-questions');
    }
}
