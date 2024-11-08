<?php

namespace App\Livewire\Components;

use App\Services\MyTestServices;
use App\Services\IntelligenceTestService;
use Livewire\Attributes\On;
use Livewire\Component;

class WorkingMemoryQuestions extends Component
{
    private $testServices;
    private $intelligenceTestService;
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
        $this->intelligenceTestService = new IntelligenceTestService();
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
        $this->questionAt = $value;
        $this->question = $this->questionList[$this->questionAt];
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

        $updated_subtest = $this->intelligenceTestService->answerTheQuestion(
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

    public function getNextSubtestId()
    {
        $next_order = $this->subtestOrder + 1;
        $next_subtest_id = $this->testServices->getSubtestByOrder($this->testId, $next_order);

        return $next_subtest_id;
    }

    public function submit()
    {
        $this->currentQuestionId = $this->question->id;

        $this->intelligenceTestService->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->selectedAnswer ?? ''
        );

        $this->intelligenceTestService->calculateSubtestScore($this->testId, $this->subtestId);
        $next_subtest_id = $this->getNextSubtestId();

        $this->redirectRoute(
            'my-test/{id}/subtest/{subtestId}/instructions',
            [$this->testId, $next_subtest_id],
            navigate: true
        );
    }

    public function render()
    {
        return view('livewire.components.working-memory-questions');
    }
}
