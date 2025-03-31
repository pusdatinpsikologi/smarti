<?php

namespace App\Livewire\Components;

use App\Services\CareerInterestTestGuestService;
use App\Services\MyTestForGuestService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class IpsativeQuestionsGuest extends Component
{
    #[Locked]
    public string $test_code;

    public string $testId;
    public string $subtestId;
    public $subtest;
    public $subtestName;
    private $testServices;
    private $careerInterestTestService;

    public $question;
    public $questionAt;
    public $currentQuestionId;

    public $questionList;
    public $totalQuestions;
    public $questionsParagraph;
    public $answer;

    public int $subtestOrder;
    public $mostLikeOption;
    public $leastLikeOption;
    public $isModalOpen = false;
    public $is_back_to_previous_question = false;

    public function boot()
    {
        $this->testServices = new MyTestForGuestService();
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

        $this->mostLikeOption = $this->question->choices->userAnswer->most_like ?? null;
        $this->leastLikeOption = $this->question->choices->userAnswer->least_like ?? null;
    }

    public function moveToPreviousQuestion()
    {
        if ($this->questionAt > 1) {
            $this->answerUnoptimisticQuestion();
        }
        $this->mostLikeOption = $this->question->choices->userAnswer->most_like ?? null;
        $this->leastLikeOption = $this->question->choices->userAnswer->least_like ?? null;
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        $this->questionAt = $value;
        $this->question = $this->questionList[$this->questionAt];
        $this->mostLikeOption = $this->question->choices->userAnswer->most_like ?? null;
        $this->leastLikeOption = $this->question->choices->userAnswer->least_like ?? null;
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

        $updated_subtest = $this->careerInterestTestService->answerIpsativeQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->mostLikeOption,
            $this->leastLikeOption
        );

        $this->getLatestSubtest($updated_subtest);
    }

    public function answerUnoptimisticQuestion()
    {
        $this->currentQuestionId = $this->question->id;

        $updated_subtest = $this->careerInterestTestService->answerIpsativeQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->mostLikeOption,
            $this->leastLikeOption
        );

        $this->getLatestSubtestAfterSaveUnptimisticAnswer($updated_subtest);
    }

    public function moveToNextQuestion()
    {
        $this->answerTheQuestion();
        $this->mostLikeOption = $this->question->choices->userAnswer->most_like ?? null;
        $this->leastLikeOption = $this->question->choices->userAnswer->least_like ?? null;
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

        $this->careerInterestTestService->answerIpsativeQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->mostLikeOption,
            $this->leastLikeOption
        );

        DB::transaction(function () {
            $this->careerInterestTestService->calculateLikeAndDislikeIpsative($this->testId, $this->subtestId);
        });

        $next_subtest_id = $this->getNextSubtestId();

        $this->redirectRoute(
            'guest/my-test/{id}/subtest/{subtestId}/instructions',
            [$this->testId, $next_subtest_id, 'test_code' => $this->test_code],
            navigate: true
        );
    }

    #[On('Interruption on Most-Like')]
    public function submitBecauseInterruption()
    {
        $this->currentQuestionId = $this->question->id;

        $this->careerInterestTestService->answerIpsativeQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->mostLikeOption,
            $this->leastLikeOption
        );

        $this->careerInterestTestService->calculateLikeAndDislikeIpsative($this->testId, $this->subtestId, true);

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
                    $this->mostLikeOption !== null &&
                    $this->leastLikeOption !== null
                ) {
                    return false;
                }

                return true;
            }
        }

        if ($this->mostLikeOption == null || $this->leastLikeOption == null) {
            return true;
        }

        return false;
    }

    public function render()
    {
        return view('livewire.components.ipsative-questions-guest');
    }
}
