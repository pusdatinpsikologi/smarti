<?php

namespace App\Livewire\Components;

use App\Services\IntelligenceTestService;
use Livewire\Component;
use App\Services\MyTestServices;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Session;

class PerceptualSpeedQuestions extends Component
{
    public $subtest;
    public string $testId;
    public string $subtestId;
    public $questionsLists;
    public $totalQuestions;
    public $questionInstruction;
    public $questionAt;
    public int $subtestOrder;

    private $testServices;
    private $intelligenceTestService;

    public function boot()
    {
        $this->testServices = new MyTestServices();
        $this->intelligenceTestService = new IntelligenceTestService();
    }

    public function mount()
    {
        $this->questionAt = Session::get('questionAt') ?? 1;
        $this->questionsLists = $this->getQuestionLists();
        $this->questionInstruction = $this->getQuestionInstruction();
        $this->totalQuestions = count($this->questionsLists);
    }

    public function getQuestionLists()
    {
        foreach ($this->subtest->questions as $items) {
            $this->questionsLists = array_merge(
                ...array_map(
                    fn($items) => $items->detail,
                    $this->subtest->questions
                )
            );
        }
        return $this->questionsLists;
    }

    public function getQuestionInstruction()
    {
        $this->questionsLists = $this->getQuestionLists();

        foreach ($this->subtest->questions as $items) {
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionInstruction = $items->instructions;
                    break;
                }
            }
        }
        return $this->questionInstruction;
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        // if (!empty($this->selectedAnswer)) {
        //     $this->answer = $this->selectedAnswer;
        //     $this->saveAnswer();
        //     $this->selectedAnswer = [];
        // }

        $this->questionAt = $value;
        $this->changeSelectedAnswer($value);
        $this->getQuestionInstruction();
    }

    public function changeSelectedAnswer(int $at)
    {
        // $allAnswer = Session::get('answer');
        $this->questionAt = $at;
        Session::put('questionAt', $at);
        // $this->questionID = $this->questionsLists[$at - 1]->id;
        // if (!empty($allAnswer)) {
        //     foreach ($allAnswer as $answer) {
        //         if ($answer->questionId == $this->questionID) {
        //             $this->selectedAnswer = $answer->answer;
        //         }
        //     }
        // }
    }

    public function moveToPreviousQuestion()
    {
        // if (!empty($this->selectedAnswer)) {
        //     $this->answer = $this->selectedAnswer;
        //     $this->saveAnswer();
        //     $this->selectedAnswer = [];
        // }

        if ($this->questionAt <= 1) {
            return;
        }

        $this->changeSelectedAnswer($this->questionAt - 1);
        $this->getQuestionInstruction();
    }

    public function moveToNextQuestion()
    {
        // if (!empty($this->selectedAnswer)) {
        //     $this->answer = $this->selectedAnswer;
        //     $this->saveAnswer();
        //     $this->selectedAnswer = [];

        //     if ($this->questionAt === $this->totalQuestions) {
        //         $this->calculateSubtestScore();
        //     }
        // }

        if ($this->questionAt >= count($this->questionsLists)) {
            $this->changeSelectedAnswer(0);
        }

        $this->changeSelectedAnswer($this->questionAt + 1);
        $this->getQuestionInstruction();
    }

    public function getNextSubtestOrder()
    {
        return $this->subtestOrder + 1;
    }

    public function getNextSubtestId()
    {
        $order = $this->getNextSubtestOrder();
        $next_subtest_id = $this->testServices->getSubtestByOrder(
            $this->testId,
            $order
        );

        return $next_subtest_id->id;
    }

    public function calculateSubtestScore()
    {
        $subtestScore = $this->intelligenceTestService->calculateSubtestScore(
            $this->testId,
            $this->subtestId
        );
        $this->subtest->status = 'complete';

        Session::forget('answer');
        Session::forget('questionAt');
        Session::put('subtestScore', $subtestScore);
    }

    public function submit()
    {
        $this->calculateSubtestScore();
        $next_subtest_id = $this->getNextSubtestId();

        $this->redirectRoute(
            'my-test/{id}/subtest/{subtestId}/instructions',
            [$this->testId, $next_subtest_id],
            navigate: true
        );
    }

    public function render()
    {
        return view('livewire.components.perceptual-speed-questions');
    }
}
