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

    public $questionAt = 1;
    public $questionsLists;
    public $totalQuestions;
    public $questionsParagraph;
    public $answer;
    public $selectedAnswer;
    public $questionID;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount()
    {
        // dd($this->subtest);
        // dd($this->subtest->questions->detail[0]->choices);
        // $this->questionAt = Session::get('questionAt') ?? 1;

        foreach ($this->subtest->questions->detail as $items) {
            // $this->questionID
            $this->questionsLists = array_merge(
                ...array_map(
                    fn($items) => $items->choices, // Mengambil array 'choices' dari tiap detail
                    $this->subtest->questions->detail // Array of detail
                )
            );
            $this->totalQuestions = count($this->questionsLists);
        }
        // dd($this->questionsLists[0]);
        foreach ($this->questionsLists as $item) {
            if (
                $item->id === $this->questionsLists[$this->questionAt - 1]->id
            ) {
                $this->questionsParagraph = $item->description;
                break;
            }
        }
        // dd($this->questionsParagraph);

        // $this->questionID = $this->questionsLists[$this->questionAt - 1]->id;
        // if (!empty(Session::get('answer'))) {
        //     $allAnswer = Session::get('answer');
        //     foreach ($allAnswer as $answer) {
        //         if ($answer->questionId == $this->questionID) {
        //             $this->selectedAnswer = $answer->answer;
        //         }
        //     }
        // }
    }

    public function render()
    {
        return view('livewire.components.interest-questions');
    }

    // function findAnswerByQuestionId($id)
    // {
    //     $answers = session('answer');

    //     if (!empty($answers)) {
    //         foreach ($answers as $answer) {
    //             if ($id == $answer->questionId) {
    //                 return $answer;
    //             }
    //         }
    //     }

    //     return false;
    // }

    // public function selectQuestion($value)
    // {
    //     $this->dispatch('reload-browser');

    //     if (!empty($this->selectedAnswer)) {
    //         $this->answer = $this->selectedAnswer;
    //         $this->saveAnswer();
    //         $this->selectedAnswer = '';
    //     }

    //     $this->questionAt = $value;
    //     $this->changeSelectedAnswer($value);
    //     foreach ($this->subtest->questions as $items) {
    //         $this->questionsLists = array_merge(
    //             ...array_map(
    //                 fn($items) => $items->detail,
    //                 $this->subtest->questions
    //             )
    //         );
    //         $this->totalQuestions = count($this->questionsLists);
    //         foreach ($items->detail as $item) {
    //             if (
    //                 $item->id ===
    //                 $this->questionsLists[$this->questionAt - 1]->id
    //             ) {
    //                 $this->questionsParagraph = $items->instructions;
    //                 break;
    //             }
    //         }
    //     }
    // }

    // public function changeSelectedAnswer($at)
    // {
    //     $allAnswer = Session::get('answer');
    //     $this->questionAt = $at;
    //     Session::put('questionAt', $at);
    //     $this->questionID = $this->questionsLists[$at - 1]->id;
    //     if (!empty($allAnswer)) {
    //         foreach ($allAnswer as $answer) {
    //             if ($answer->questionId == $this->questionID) {
    //                 $this->selectedAnswer = $answer->answer;
    //             }
    //         }
    //     }
    // }

    // public function previous()
    // {
    //     $this->dispatch('reload-browser');

    //     if (!empty($this->selectedAnswer)) {
    //         $this->answer = $this->selectedAnswer;
    //         $this->saveAnswer();
    //         $this->selectedAnswer = '';
    //     }

    //     if ($this->questionAt <= 1) {
    //         return;
    //     }
    //     $this->changeSelectedAnswer($this->questionAt - 1);
    //     foreach ($this->subtest->questions as $items) {
    //         foreach ($items->detail as $item) {
    //             if (
    //                 $item->id ===
    //                 $this->questionsLists[$this->questionAt - 1]->id
    //             ) {
    //                 $this->questionsParagraph = $items->instructions;
    //                 break;
    //             }
    //         }
    //     }
    // }

    // public function next()
    // {
    //     $this->dispatch('reload-browser');

    //     // save answer
    //     if (!empty($this->selectedAnswer)) {
    //         $this->answer = $this->selectedAnswer;
    //         $this->saveAnswer();
    //         $this->selectedAnswer = '';

    //         if ($this->questionAt === $this->totalQuestions) {
    //             $this->calculateSubtestScore();
    //         }
    //     }

    //     $this->changeSelectedAnswer($this->questionAt + 1);

    //     foreach ($this->subtest->questions as $items) {
    //         foreach ($items->detail as $item) {
    //             if (
    //                 $item->id ===
    //                 $this->questionsLists[$this->questionAt - 1]->id
    //             ) {
    //                 $this->questionsParagraph = $items->instructions;
    //                 break;
    //             }
    //         }
    //     }
    // }

    // public function saveAnswer()
    // {
    //     $isUpdated = false;
    //     $allAnswer = session('answer', []);
    //     foreach ($allAnswer as $index => $answer) {
    //         if ($answer->questionId == $this->questionID) {
    //             $allAnswer[$index]->answer = $this->selectedAnswer;
    //             $isUpdated = true;
    //             break;
    //         }
    //     }
    //     if (!$isUpdated) {
    //         $currentAnswer = (object) [
    //             'subtestId' => $this->subtestId,
    //             'questionId' => $this->questionID,
    //             'answer' => $this->answer,
    //         ];
    //         $allAnswer[] = $currentAnswer;
    //     }
    //     session(['answer' => $allAnswer]);
    // }

    // public function calculateSubtestScore()
    // {
    //     $subtestScore = $this->testServices->calculateSubtestScore(
    //         $this->testId,
    //         $this->subtestId
    //     );

    //     Session::forget('answer');
    //     Session::forget('questionAt');
    //     Session::put('subtestScore', $subtestScore);

    //     $this->redirectRoute(
    //         'my-test/{id}/results',
    //         $this->testId,
    //         navigate: true
    //     );
    // }
}
