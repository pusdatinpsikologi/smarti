<?php

namespace App\Livewire\Components;

use App\Services\DynamicTestService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class DynamicQuestions extends Component
{
    public string $testId;
    public string $subtestId;
    public $subtest;
    public $subtestName;
    private $dynamicTestService;

    public $question;
    public $questionAt;
    public $currentQuestionId;

    public $questionList;
    public $totalQuestions;
    public $questionsParagraph;
    public $answer;

    public int $subtestOrder;
    public $likert_scale = null;
    public $most_least = null;

    public $isModalOpen = false;
    public $is_back_to_previous_question = false;
    public $is_show_test_result = false;
    public $is_guest = false;
    public $test_code = '';

    public function boot()
    {
        $this->dynamicTestService = new DynamicTestService();
    }

    public function mount()
    {
        $this->questionAt = 1;
        // atur ulang index array dari 1, bukan dari 0
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);

        $this->question = $this->questionList[$this->questionAt];

        $this->totalQuestions = $this->subtest->settings->number_of_questions;

        $this->subtestOrder = $this->subtest->order;
        $this->subtestName = $this->subtest->name;
        $this->is_back_to_previous_question = $this->subtest->settings->is_back_to_previous_question;

        $this->currentQuestionId = $this->question->id;

        $this->test_code = request()->query('test_code');

        $this->checkIfUserAnswerNotNull();
    }

    public function checkIfUserAnswerNotNull()
    {
        if ($this->question->choices->userAnswer !== null) {
            if ($this->question->type === 'Skala Likert') {
                $this->likert_scale = $this->question->choices->userAnswer ?? null;
                return $this->likert_scale;
            }
        }
    }

    public function moveToPreviousQuestion()
    {
        if ($this->questionAt > 1) {
            $this->answerTheQuestion(false); // with unoptimistic answer
        }
        $this->checkIfUserAnswerNotNull();
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        $this->questionAt = $value;
        $this->question = $this->questionList[$this->questionAt];

        if ($this->question->choices->userAnswer !== null) {
            $this->likert_scale = $this->question->choices->userAnswer ?? null;
        } else {
            $this->reset('likert_scale');
        }
    }

    public function getLatestSubtest($updated_subtest, $is_optimistic)
    {
        $this->subtest = $updated_subtest;
        $this->subtest = array_find($this->subtest, function ($item) {
            return $item->id === $this->subtestId;
        });
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);
        $this->questionAt = min($this->questionList, $is_optimistic ?  $this->questionAt + 1 :  $this->questionAt - 1);
        $this->question = $this->questionList[$this->questionAt];
    }

    public function answerTheQuestion($is_optimistic)
    {
        $this->currentQuestionId = $this->question->id;
        $updated_subtest = $this->dynamicTestService->answerLikertScale(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->likert_scale,
            $this->is_guest
        );
        $this->getLatestSubtest($updated_subtest, $is_optimistic ? true : false);
    }

    public function moveToNextQuestion()
    {
        $this->answerTheQuestion(true);
        if ($this->question->type === 'Skala Likert') {
            $this->reset('likert_scale');
        }
        $this->checkIfUserAnswerNotNull();
    }

    public function getNextSubtestId()
    {
        $next_order = $this->subtestOrder + 1;
        $next_subtest_id = $this->dynamicTestService->getSubtestByOrder($this->testId, $next_order, $this->is_guest);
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
        $this->dynamicTestService->answerLikertScale(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->likert_scale,
            $this->is_guest
        );

        $next_subtest_id = $this->getNextSubtestId();

        DB::transaction(function () use ($next_subtest_id) {
            $this->dynamicTestService->calculateAllAnswerBasedOnNorm($this->testId, $this->subtestId, $next_subtest_id === null ? true : false, $this->is_guest);
        });

        if ($next_subtest_id !== null) {
            if (!$this->is_guest) {
                $this->redirectRoute(
                    'my-test/{id}/subtest/{subtestId}/instructions',
                    [$this->testId, $next_subtest_id],
                    navigate: true
                );
            } else {
                $this->redirectRoute(
                    'guest/my-test/{id}/subtest/{subtestId}/instructions',
                    [$this->testId, $next_subtest_id, 'test_code' => $this->test_code],
                    navigate: true
                );
            }
        } else {
            if (!$this->is_guest) {
                if ($this->is_show_test_result) {
                    $this->redirectRoute('my-test/{id}/dynamic-live-results', [$this->testId], navigate: true);
                } else {
                    $this->redirectRoute('my-test/{id}/results', [$this->testId], navigate: true);
                }
            } else {
                if ($this->is_show_test_result) {
                    $this->redirectRoute('guest/my-test/{id}/live-results', [$this->testId, 'test_code' => $this->test_code], navigate: true);
                } else {
                    $this->redirectRoute('guest/my-test/{id}/results', [$this->testId, 'test_code' => $this->test_code], navigate: true);
                }
            }
        }
    }

    public function getAllInputsFilledProperty()
    {
        if ($this->likert_scale !== null) {
            return true;
        }
        return false;
    }

    public function render()
    {
        return view('livewire.components.dynamic-questions');
    }
}
