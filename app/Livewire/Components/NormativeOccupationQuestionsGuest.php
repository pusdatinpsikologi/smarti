<?php

namespace App\Livewire\Components;

use App\Services\CareerInterestTestGuestService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class NormativeOccupationQuestionsGuest extends Component
{
    #[Locked]
    public string $test_code;

    public string $testId;
    public string $subtestId;
    public $subtest;
    public $subtestName;
    private $careerInterestTestService;

    public $question;
    public $questionAt;
    public $currentQuestionId;

    public $questionList;
    public $totalQuestions;
    public $questionsParagraph;
    public $answer;

    public int $subtestOrder;
    public array $like = [];
    public $isModalOpen = false;
    public $is_show_test_result;
    public $is_back_to_previous_question = false;

    public function boot()
    {
        $this->careerInterestTestService = new CareerInterestTestGuestService();
    }

    public function mount()
    {
        $this->test_code = request()->query('test_code');
        $this->questionAt = 1;
        // atur ulang index array dari 1, bukan dari 0
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);

        $this->question = $this->questionList[$this->questionAt];

        $this->totalQuestions = $this->subtest->settings->number_of_questions;

        $this->subtestOrder = $this->subtest->order;
        $this->subtestName = $this->subtest->name;
        $this->is_back_to_previous_question = $this->subtest->settings->is_back_to_previous_question;

        $this->currentQuestionId = $this->question->id;

        if ($this->question->choices->userAnswer !== null) {
            $this->like = (array) $this->question->choices->userAnswer ?? [];
        }
    }

    public function moveToPreviousQuestion()
    {
        if ($this->questionAt > 1) {
            $this->answerUnoptimisticQuestion();
        }

        if ($this->question->choices->userAnswer !== null) {
            $this->like = (array) $this->question->choices->userAnswer ?? [];
        }
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        $this->questionAt = $value;
        $this->question = $this->questionList[$this->questionAt];

        if ($this->question->choices->userAnswer !== null) {
            $this->like = (array) $this->question->choices->userAnswer ?? [];
        } else {
            $this->reset('like');
        }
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

        $updated_subtest = $this->careerInterestTestService->answerNormativeOccupationQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->like
        );

        $this->getLatestSubtest($updated_subtest);
    }

    public function answerUnoptimisticQuestion()
    {
        $this->currentQuestionId = $this->question->id;

        $updated_subtest = $this->careerInterestTestService->answerNormativeOccupationQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->like
        );

        $this->getLatestSubtestAfterSaveUnptimisticAnswer($updated_subtest);
    }

    public function moveToNextQuestion()
    {
        $this->answerTheQuestion();

        $this->reset('like');

        if ($this->question->choices->userAnswer !== null) {
            $this->like = (array) $this->question->choices->userAnswer ?? [];
        }
    }

    #[On('times up')]
    public function openModal()
    {
        $this->isModalOpen = true;
        $this->dispatch('redirect to test results');
    }

    public function submit()
    {
        $this->currentQuestionId = $this->question->id;

        $this->careerInterestTestService->answerNormativeOccupationQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->like
        );

        DB::transaction(function () {
            $this->careerInterestTestService->calculateOccupationNormative($this->testId, $this->subtestId);
            $this->careerInterestTestService->calculateAllCareerInterestScore($this->testId);
        });

        if ($this->is_show_test_result) {
            $this->redirectRoute(
                'guest/my-test/{id}/live-results',
                [$this->testId, 'test_code' => $this->test_code],
                navigate: true
            );
        } else {
            $this->redirectRoute(
                'guest/my-test/{id}/results',
                [$this->testId, 'test_code' => $this->test_code],
                navigate: true
            );
        }
    }

    #[On('Interruption on Likert Scale Normative-Occupation Preferences')]
    public function submitBecauseInterruption()
    {
        $this->currentQuestionId = $this->question->id;

        $this->careerInterestTestService->answerNormativeOccupationQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->like
        );

        $this->careerInterestTestService->calculateOccupationNormative($this->testId, $this->subtestId, true);

        $this->dispatch('stream already ended because of interruption');
    }

    public function getAllInputsFilledProperty()
    {
        $all_answer_not_completed = 0;
        if ($this->questionAt === $this->totalQuestions) {
            foreach ($this->subtest->questions as $question) {
                if ($question->choices->userAnswer == null) {
                    $all_answer_not_completed++;
                }
            }

            if ($all_answer_not_completed <= $this->totalQuestions) {
                if (
                    $all_answer_not_completed === 1 &&
                    count($this->like) === 6 &&
                    collect($this->like)->every(fn($value) => trim($value) !== '')
                ) {
                    return true;
                }

                return false;
            }
        }

        if (count($this->question->choices->items) === 1) {
            return count($this->like) === 1 && collect($this->like)->every(fn($value) => trim($value) !== '');
        }

        return count($this->like) === 6 && collect($this->like)->every(fn($value) => trim($value) !== '');
    }

    public function render()
    {
        return view('livewire.components.normative-occupation-questions-guest');
    }
}
