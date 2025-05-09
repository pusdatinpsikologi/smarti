<?php

namespace App\Livewire\Components;

use App\Services\DynamicTestService;
use App\Services\MyTestServices;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class DynamicQuestions extends Component
{
    public string $testId;
    public string $subtestId;
    public $subtest;
    public $subtestName;
    private $testServices;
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

    public function boot()
    {
        $this->dynamicTestService = new DynamicTestService();
        $this->testServices = new MyTestServices();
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
            $this->answerUnoptimisticQuestion();
        }
        $this->checkIfUserAnswerNotNull();
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        $this->questionAt = $value;
        $this->question = $this->questionList[$this->questionAt];

        $user_answer_is_not_null = $this->checkIfUserAnswerNotNull();

        if ($this->question->choices->userAnswer !== null) {
            $this->likert_scale = $this->question->choices->userAnswer ?? null;
        } else {
            $this->reset('likert_scale');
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

        $updated_subtest = $this->dynamicTestService->answerLikertScale(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->likert_scale,
        );

        $this->getLatestSubtest($updated_subtest);
    }

    public function answerUnoptimisticQuestion()
    {
        $this->currentQuestionId = $this->question->id;

        $updated_subtest = $this->dynamicTestService->answerLikertScale(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->likert_scale,
        );

        $this->getLatestSubtestAfterSaveUnptimisticAnswer($updated_subtest);
    }

    public function moveToNextQuestion()
    {
        $this->answerTheQuestion();
        if ($this->question->type === 'Skala Likert') {
            $this->reset('likert_scale');
        }
        $this->checkIfUserAnswerNotNull();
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

        $this->dynamicTestService->answerLikertScale(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->likert_scale,
        );

        DB::transaction(function () {
            $this->dynamicTestService->calculateAllAnswerBasedOnNorm($this->testId, $this->subtestId);
        });

        $next_subtest_id = $this->getNextSubtestId();

        $this->redirectRoute(
            'my-test/{id}/subtest/{subtestId}/instructions',
            [$this->testId, $next_subtest_id],
            navigate: true
        );
    }

    #[On('Interruption on Likert Scale Normative-Activity Preferences & Perceived Competence')]
    public function submitBecauseInterruption()
    {
        $this->currentQuestionId = $this->question->id;

        $this->careerInterestTestService->answerNormativeActivityPerceivedQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->likert_scale,
        );

        $this->careerInterestTestService->calculateActivityAndPerceivedNormative($this->testId, $this->subtestId, true);

        $this->dispatch('stream already ended because of interruption');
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
