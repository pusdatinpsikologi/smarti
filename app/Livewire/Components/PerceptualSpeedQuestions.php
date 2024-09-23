<?php

namespace App\Livewire\Components;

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
    public $questionsParagraph;
    public $questionAt;

    private $testServices;
    public function boot()
    {
        $this->testServices = new MyTestServices();
        $this->questionAt = Session::get('questionAt') ?? 1;
        foreach ($this->subtest->questions as $items) {
            $this->questionsLists = array_merge(
                ...array_map(
                    fn($items) => $items->detail,
                    $this->subtest->questions
                )
            );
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
        $this->totalQuestions = count($this->questionsLists);
    }
    public function render()
    {
        return view('livewire.components.perceptual-speed-questions');
    }

    public function changeSelectedAnswer($at)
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

    #[On('select question')]
    public function selectQuestion($value)
    {
        // if (!empty($this->selectedAnswer)) {
        //     $this->answer = $this->selectedAnswer;
        //     $this->saveAnswer();
        //     $this->selectedAnswer = [];
        // }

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

    public function next()
    {
        // dd($this->questionsLists[$this->questionAt]->description);
        // save answer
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
    public function previous()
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
}
