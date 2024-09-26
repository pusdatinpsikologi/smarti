<?php

namespace App\Livewire\Components;

use App\Services\IntelligenceTestService;
use App\Services\MyTestServices;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Session;

class ReadingComprehensionQuestions extends Component
{
    public string $answer;
    public $selectedAnswer;
    public $totalQuestions;
    public $questionsLists = [];
    public $questionsParagraph;
    public $questionAt;
    public $questionID;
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
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->main_paragraph;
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
    }

    #[On('select question')]
    public function selectQuestion(int $value)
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
                    $this->questionsParagraph = $items->main_paragraph;
                    break;
                }
            }
        }
    }

    public function changeSelectedAnswer(int $at)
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
                    $this->questionsParagraph = $items->main_paragraph;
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
                    $this->questionsParagraph = $items->main_paragraph;
                    break;
                }
            }
        }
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
        return view('livewire.components.reading-comprehension-questions');
    }
}
