<?php

namespace App\Livewire\Components;

use App\Services\IntelligenceTestService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;
use Livewire\Component;

class WorkingMemoryQuestions extends Component
{
    public $subtest;
    public int $questionAt;
    public string $testId;
    public string $subtestId;
    private $intelligenceTestService;

    public int $maxInputBoxLength;
    public int $currentInputBoxLength;
    public string $description;
    public string $correctAnswer;
    public $answer;
    public int $subtestOrder;
    public $selectedAnswer;
    public array $questionsLists = [];
    public string $questionInstruction;
    public int $totalQuestions;
    public string $questionID;

    public function boot()
    {
        $this->intelligenceTestService = new IntelligenceTestService();
    }

    public function mount()
    {
        $this->dispatchStopQuestion();
        $this->questionAt = Session::get('questionAt') ?? 1;

        $this->questionsLists = $this->getQuestionLists();
        $this->questionInstruction = $this->getQuestionInstruction();
        $this->totalQuestions = count($this->questionsLists);
        $this->maxInputBoxLength = $this->getLongestDescriptionLength($this->questionsLists);

        $this->questionID = $this->questionsLists[$this->questionAt - 1]->id;
        $this->setCurrentInputBoxLength();
        $this->getSelectedAnswer();
        $this->dispatchStartQuestion();
    }

    public function getLongestDescriptionLength($data)
    {
        $maxLength = 0;

        foreach ($data as $item) {
            $length = strlen($item->description);
            if ($length > $maxLength) {
                $maxLength = $length;
            }
        }

        return $maxLength;
    }

    public function getCurrentInputBoxLength()
    {
        return strlen($this->questionsLists[$this->questionAt - 1]->description);
    }

    public function getQuestionLists()
    {
        foreach ($this->subtest->questions as $items) {
            $this->questionsLists = array_merge(...array_map(fn($items) => $items->detail, $this->subtest->questions));
        }
        return $this->questionsLists;
    }

    public function getQuestionInstruction()
    {
        $this->questionsLists = $this->getQuestionLists();

        foreach ($this->subtest->questions as $items) {
            foreach ($items->detail as $item) {
                if ($item->id === $this->questionsLists[$this->questionAt - 1]->id) {
                    $this->questionInstruction = $items->instructions;
                    break;
                }
            }
        }
        return $this->questionInstruction;
    }

    public function getSelectedAnswer()
    {
        if (!empty(Session::get('answer'))) {
            $allAnswer = Session::get('answer');
            foreach ($allAnswer as $answer) {
                if ($answer->questionId == $this->questionID) {
                    $this->selectedAnswer = $answer->answer;
                }
            }
        }
    }

    public function setCurrentInputBoxLength()
    {
        $this->currentInputBoxLength = $this->getCurrentInputBoxLength();
    }

    public function dispatchStartQuestion()
    {
        $this->description = $this->questionsLists[$this->questionAt - 1]->description;
        $this->dispatch(
            'start-question',
            description: $this->description,
            currentInputBoxLength: $this->currentInputBoxLength,
            selectedAnswer: $this->selectedAnswer
        );
    }

    public function dispatchStopQuestion()
    {
        $this->dispatch('stop-question');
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
        $this->changeSelectedAnswer($value);
        $this->getQuestionInstruction();
    }

    public function changeSelectedAnswer(int $at)
    {
        $this->dispatchStopQuestion();
        $allAnswer = Session::get('answer');
        $this->questionID = $this->questionsLists[$at - 1]->id;

        $this->questionAt = $at;
        Session::put('questionAt', $at);

        if (!empty($allAnswer)) {
            foreach ($allAnswer as $answer) {
                if ($answer->questionId == $this->questionID) {
                    $this->selectedAnswer = $answer->answer;
                }
            }
        }
        $this->setCurrentInputBoxLength();
        $this->dispatchStartQuestion();
    }

    public function moveToPreviousQuestion()
    {
        if (!empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->saveAnswer();
            $this->selectedAnswer = '';
        }

        if ($this->questionAt <= 1) {
            return;
        }

        $this->changeSelectedAnswer($this->questionAt - 1);
        $this->getQuestionInstruction();
    }

    public function moveToNextQuestion()
    {
        $this->dispatch('reload-browser');

        if (!empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->saveAnswer();
            $this->selectedAnswer = '';

            if ($this->questionAt === $this->totalQuestions) {
                $this->calculateSubtestScore();
            }
        }

        $this->changeSelectedAnswer($this->questionAt + 1);
        $this->getQuestionInstruction();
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

    public function calculateSubtestScore()
    {
        $subtestScore = $this->intelligenceTestService->calculateSubtestScore($this->testId, $this->subtestId);

        Session::forget('answer');
        Session::forget('questionAt');
        Session::put('subtestScore', $subtestScore);

        $this->redirectRoute('my-test/{id}/results', $this->testId, navigate: true);
    }

    public function render()
    {
        return view('livewire.components.working-memory-questions');
    }
}
