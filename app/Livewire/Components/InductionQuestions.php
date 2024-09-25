<?php

namespace App\Livewire\Components;

use App\Services\IntelligenceTestService;
use Livewire\Component;
use App\Services\MyTestServices;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;

class InductionQuestions extends Component
{
    public string $answer;
    public string $testId;
    public $subtest;
    public string $subtestId;
    public array $questionsLists = [];
    public $totalQuestions;
    public $questionAt;
    public $questionID;
    public int $subtestOrder;
    public $questionsParagraph;
    public $selectedAnswer;
    public array $allAnswer;
    private $testServices;
    private $intelligenceTestService;
    public function boot()
    {
        // dd($this->subtest->questions[0]->detail);
        $this->testServices = new MyTestServices();
        $this->intelligenceTestService = new IntelligenceTestService();
    }
    public function mount()
    {
        $this->questionAt = Session::get('questionAt') ?? 1;
        foreach ($this->subtest->questions as $items) {
            $this->questionsLists = array_merge(
                ...array_map(
                    fn($items) => $items->detail,
                    $this->subtest->questions
                )
            );
            $this->totalQuestions = count($this->questionsLists);
            foreach ($items->detail as $item) {
                // dd($this->questionsLists[$this->questionAt - 1]->id);
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->instructions;
                    break;
                }
            }
        }
        $this->questionID = $this->questionsLists[$this->questionAt - 1]->id;
        if (!empty(Session::get('answer'))) {
            $allAnswer = Session::get('answer');
            foreach ($allAnswer as $answer) {
                if ($answer->questionId == $this->questionID) {
                    $this->selectedAnswer = $answer->answer;
                }
            }
        }
        // dd($this->questionsLists, $this->questionsParagraph);
    }
    #[On('select question')]
    public function selectQuestion($value)
    {
        if (!empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->saveAnswer();
            $this->selectedAnswer = [];
        }

        $this->questionAt = $value;
        $this->changeSelectedAnswer($value);
        foreach ($this->subtest->questions as $items) {
            $this->questionsLists = array_merge(
                ...array_map(
                    fn($items) => $items->detail,
                    $this->subtest->questions
                )
            );
            $this->totalQuestions = count($this->questionsLists);
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->instructions;
                    break;
                }
            }
        }
    }
    public function changeSelectedAnswer($at)
    {
        $allAnswer = Session::get('answer');
        $this->questionAt = $at;
        Session::put('questionAt', $at);
        $this->questionID = $this->questionsLists[$at - 1]->id;
        if (!empty($allAnswer)) {
            foreach ($allAnswer as $answer) {
                if ($answer->questionId == $this->questionID) {
                    $this->selectedAnswer = $answer->answer;
                }
            }
        }
    }

    public function previous()
    {
        if (!empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->saveAnswer();
            $this->selectedAnswer = [];
        }

        if ($this->questionAt <= 1) {
            return;
        }
        $this->changeSelectedAnswer($this->questionAt - 1);
        foreach ($this->subtest->questions as $items) {
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->instructions;
                    break;
                }
            }
        }
    }

    public function next()
    {
        // save answer
        if (!empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->saveAnswer();
            $this->selectedAnswer = [];

            if ($this->questionAt === $this->totalQuestions) {
                $this->calculateSubtestScore();
                return;
            }
        }
        if ($this->questionAt == count($this->questionsLists)) {
            return;
        }
        $this->changeSelectedAnswer($this->questionAt + 1);

        foreach ($this->subtest->questions as $items) {
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->instructions;
                    break;
                }
            }
        }
    }
    public function debug()
    {
        dd($this->questionAt, $this->totalQuestions);
        dd(Session::get('answer'), $this->selectedAnswer);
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
        return view('livewire.components.induction-questions');
    }
}
