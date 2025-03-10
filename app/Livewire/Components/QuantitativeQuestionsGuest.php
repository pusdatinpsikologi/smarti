<?php

namespace App\Livewire\Components;

use App\Services\IntelligenceTestGuestService;
use App\Services\MyTestForGuestService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class QuantitativeQuestionsGuest extends Component
{
    #[Locked]
    public string $test_code;

    private $testServices;
    private $intelligenceTestService;
    public $question;

    public $description;
    public $subtest;
    public int $questionAt;
    public string $testId;
    public string $subtestId;
    public $subtestName;
    public $totalSubtest;

    public $answer;
    public int $subtestOrder;
    public $is_show_test_result;

    public $selectedAnswer;
    public $additionAnswer;

    public array $questionList = [];
    public int $totalQuestions;
    public string $currentQuestionId;

    public $isModalOpen = false;
    public $is_back_to_previous_question = false;

    public function boot()
    {
        $this->testServices = new MyTestForGuestService();
        $this->intelligenceTestService = new IntelligenceTestGuestService();
    }

    public function mount()
    {
        $this->test_code = request()->query('test_code');
        $this->questionAt = 1;
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);

        $this->question = $this->questionList[$this->questionAt];

        $this->subtestName = $this->subtest->name;
        $this->totalQuestions = $this->subtest->settings->number_of_questions;
        $this->is_back_to_previous_question = $this->subtest->settings->is_back_to_previous_question;

        $this->currentQuestionId = $this->question->id;

        $this->selectedAnswer = $this->question->choices->userAnswer[0] ?? null;
        $this->additionAnswer = $this->question->choices->userAnswer[1] ?? null;
    }

    public function moveToPreviousQuestion()
    {
        if ($this->questionAt > 1) {
            $this->answerUnoptimisticQuestion();
        }
        $this->selectedAnswer = $this->question->choices->userAnswer[0] ?? null;
        $this->additionAnswer = $this->question->choices->userAnswer[1] ?? null;
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        $this->questionAt = $value;
        $this->question = $this->questionList[$this->questionAt];
        $this->selectedAnswer = $this->question->choices->userAnswer[0] ?? null;
        $this->additionAnswer = $this->question->choices->userAnswer[1] ?? null;
    }

    public function getLatestSubtest($updated_subtest)
    {
        $this->subtest = $updated_subtest;
        $this->subtest = array_find($this->subtest, function ($item) {
            return $item->id === $this->subtestId;
        });
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);
        $this->questionAt = min($this->questionList, $this->questionAt + 1);
        $this->question = $this->questionList[$this->questionAt];
    }

    public function getLatestSubtestAfterSaveUnptimisticAnswer($updated_subtest)
    {
        $this->subtest = $updated_subtest;
        $this->subtest = array_find($this->subtest, function ($item) {
            return $item->id === $this->subtestId;
        });
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);
        $this->questionAt = min($this->questionList, $this->questionAt - 1);
        $this->question = $this->questionList[$this->questionAt];
    }

    public function answerTheQuestion()
    {
        $this->currentQuestionId = $this->question->id;

        $array_of_answer = [];
        if (is_array($this->selectedAnswer)) {
            $array_of_answer = $this->selectedAnswer; // jawaban dalam bentuk array of string.
        } else {
            if ($this->selectedAnswer === null) {
                $array_of_answer = null;
            } else {
                if ($this->additionAnswer !== null) {
                    $array_of_answer = array_merge([$this->selectedAnswer, $this->additionAnswer]);
                } else {
                    $array_of_answer[] = $this->selectedAnswer;
                }
            }
        }

        $updated_subtest = $this->intelligenceTestService->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $array_of_answer
        );

        $this->getLatestSubtest($updated_subtest);
    }

    public function answerUnoptimisticQuestion()
    {
        $this->currentQuestionId = $this->question->id;

        $array_of_answer = [];
        if (is_array($this->selectedAnswer)) {
            $array_of_answer = $this->selectedAnswer; // jawaban dalam bentuk array of string.
        } else {
            if ($this->selectedAnswer === null) {
                $array_of_answer = null;
            } else {
                $array_of_answer[] = $this->selectedAnswer; // jawaban dalam bentuk string.
            }
        }

        $updated_subtest = $this->intelligenceTestService->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $array_of_answer
        );

        $this->getLatestSubtestAfterSaveUnptimisticAnswer($updated_subtest);
    }

    public function moveToNextQuestion()
    {
        $this->answerTheQuestion();
        $this->selectedAnswer = $this->question->choices->userAnswer[0] ?? null;
        $this->additionAnswer = $this->question->choices->userAnswer[1] ?? null;
    }

    public function getNextSubtestId()
    {
        $next_order = $this->subtestOrder + 1;
        $next_subtest_id = $this->testServices->getSubtestByOrder($this->testId, $next_order);

        return $next_subtest_id;
    }

    #[On('times up')]
    public function openModal()
    {
        $this->isModalOpen = true;
        $this->dispatch('redirect to next subtest');
    }

    public function submit()
    {
        $this->currentQuestionId = $this->question->id;

        $array_of_answer = [];
        if (is_array($this->selectedAnswer)) {
            $array_of_answer = $this->selectedAnswer; // jawaban dalam bentuk array of string.
        } else {
            if ($this->additionAnswer !== null) {
                $array_of_answer = array_merge([$this->selectedAnswer, $this->additionAnswer]);
            } else {
                $array_of_answer[] = $this->selectedAnswer;
            }
        }

        $this->intelligenceTestService->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $array_of_answer ?? []
        );

        $isLastSubtest = $this->subtestOrder === $this->totalSubtest;
        $isAllSubtestComplete = $this->totalSubtest === 6;

        $final_score_response = $this->intelligenceTestService->calculateSubtestScore($this->testId, $this->subtestId, $isLastSubtest, $isAllSubtestComplete);

        if ($final_score_response === 'Final score added!') {
            if (Session::has('is_camera_active')) {
                $this->dispatch('stream ended');
            } else {
                if ($this->is_show_test_result) {
                    $this->redirectRoute('guest/my-test/{id}/live-results', [$this->testId, 'test_code' => $this->test_code], navigate: true);
                } else {
                    $this->redirectRoute('guest/my-test/{id}/results', [$this->testId, 'test_code' => $this->test_code], navigate: true);
                }
            }
        }

        if ($final_score_response === 'Move to next Subtest') {
            $next_subtest_id = $this->getNextSubtestId();
            $this->redirectRoute(
                'guest/my-test/{id}/subtest/{subtestId}/instructions',
                [$this->testId, $next_subtest_id, 'test_code' => $this->test_code],
                navigate: true
            );
        }
    }

    #[On('Interruption on Quantitative')]
    public function submitBecauseInterruption()
    {
        $this->currentQuestionId = $this->question->id;

        $array_of_answer = [];
        if (is_array($this->selectedAnswer)) {
            $array_of_answer = $this->selectedAnswer; // jawaban dalam bentuk array of string.
        } else {
            if ($this->additionAnswer !== null) {
                $array_of_answer = array_merge([$this->selectedAnswer, $this->additionAnswer]);
            } else {
                $array_of_answer[] = $this->selectedAnswer;
            }
        }

        $this->intelligenceTestService->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $array_of_answer ?? []
        );

        $isAllSubtestComplete = $this->totalSubtest === 6;

        $final_score_response = $this->intelligenceTestService->calculateSubtestScore($this->testId, $this->subtestId, true, $isAllSubtestComplete, true);

        if ($final_score_response === 'Final score added!') {
            $this->dispatch('stream already ended because of interruption');
        }
    }

    public function render()
    {
        return view('livewire.components.quantitative-questions-guest');
    }
}
