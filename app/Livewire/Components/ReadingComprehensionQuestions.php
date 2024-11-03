<?php

namespace App\Livewire\Components;

use App\Services\IntelligenceTestService;
use App\Services\MyTestServices;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Session;

class ReadingComprehensionQuestions extends Component
{
    public $question;

    public string $answer;

    public $selectedAnswer;

    public $totalQuestions;

    public $questionList;
    public $questionsParagraph;

    public $questionAt;
    public $currentQuestionId;
    private $testServices;
    private $intelligenceTestService;

    public $subtest;

    public string $subtestId;
    public string $testId;
    public int $subtestOrder;

    public function boot()
    {
        $this->testServices = new MyTestServices();
        $this->intelligenceTestService = new IntelligenceTestService();
    }

    public function mount()
    {
        $this->questionAt = 1;

        // atur ulang index array dari 1, bukan dari 0
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);

        $this->question = $this->questionList[$this->questionAt];

        $this->totalQuestions = $this->subtest->settings->number_of_questions;

        $this->currentQuestionId = $this->question->id;

        $this->selectedAnswer = $this->question->choices->userAnswer ?? null;
    }

    public function moveToPreviousQuestion()
    {
        $this->questionAt = max(1, $this->questionAt - 1);
        $this->question = $this->questionList[$this->questionAt];
        $this->selectedAnswer = $this->question->choices->userAnswer ?? null;
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        if (!empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->selectedAnswer = '';
        }

        $this->questionAt = $value;
        $this->question = $this->questionList[$this->questionAt];
    }

    public function getLatestSubtest($updated_subtest)
    {
        $this->subtest = $updated_subtest;
        $this->subtest = array_filter($this->subtest, function ($item) {
            return $item->id === $this->subtestId;
        })[0];
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);
        $this->questionAt = min($this->questionList, $this->questionAt + 1);
        $this->question = $this->questionList[$this->questionAt];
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
        $this->selectedAnswer = $this->question->choices->userAnswer ?? null;
    }

    public function saveAnswer()
    {
        $isUpdated = false;
        $allAnswer = session('answer', []);
        foreach ($allAnswer as $index => $answer) {
            if ($answer->questionId == $this->questionID) {
                $allAnswer[$index]->answer = $this->selectedAnswer;
                $isUpdated = true;
                break;
            }
        }
        if (!$isUpdated) {
            $currentAnswer = (object) [
                'subtestId' => $this->subtestId,
                'questionId' => $this->questionID,
                'answer' => $this->answer,
            ];
            $allAnswer[] = $currentAnswer;
        }
        session(['answer' => $allAnswer]);
    }

    public function getNextSubtestId()
    {
        $nex_order = $this->subtestOrder + 1;
        $next_subtest_id = $this->testServices->getSubtestByOrder($this->testId, $nex_order);

        return $next_subtest_id;
    }

    public function calculateSubtestScore()
    {
        $subtestScore = $this->intelligenceTestService->calculateSubtestScore($this->testId, $this->subtestId);
        $this->subtest->status = 'complete';

        Session::forget('answer');
        Session::forget('questionAt');
        Session::put('subtestScore', $subtestScore);
    }

    public function submit()
    {
        $this->currentQuestionId = $this->question->id;

        $this->testServices->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->selectedAnswer
        );

        $this->testServices->calculateSubtestScore($this->testId, $this->subtestId);
        $next_subtest_id = $this->getNextSubtestId();

        $this->redirectRoute(
            'my-test/{id}/subtest/{subtestId}/instructions',
            [$this->testId, $next_subtest_id],
            navigate: true
        );
    }

    public function render()
    {
        return view('livewire.components.reading-comprehension-questions');
    }
}
