<?php

namespace App\Livewire\Components;

use App\Services\CareerInterestTestGuestService;
use App\Services\MyTestForGuestService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class NormativeQuestionsGuest extends Component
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
    public array $like = [];
    public array $confident = [];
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

        if ($this->question->choices->userAnswer !== null) {
            $this->like = (array) $this->question->choices->userAnswer->activity ?? [];
            $this->confident = (array) $this->question->choices->userAnswer->perceived ?? [];
        }
    }

    public function moveToPreviousQuestion()
    {
        if ($this->questionAt > 1) {
            $this->answerUnoptimisticQuestion();
        }

        if ($this->question->choices->userAnswer !== null) {
            $this->like = (array) $this->question->choices->userAnswer->activity ?? [];
            $this->confident = (array) $this->question->choices->userAnswer->perceived ?? [];
        }
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        $this->questionAt = $value;
        $this->question = $this->questionList[$this->questionAt];

        if ($this->question->choices->userAnswer !== null) {
            $this->like = (array) $this->question->choices->userAnswer->activity ?? [];
            $this->confident = (array) $this->question->choices->userAnswer->perceived ?? [];
        } else {
            $this->reset('like', 'confident');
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

        $updated_subtest = $this->careerInterestTestService->answerNormativeActivityPerceivedQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->like,
            $this->confident
        );

        $this->getLatestSubtest($updated_subtest);
    }

    public function answerUnoptimisticQuestion()
    {
        $this->currentQuestionId = $this->question->id;

        $updated_subtest = $this->careerInterestTestService->answerNormativeActivityPerceivedQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->like,
            $this->confident
        );

        $this->getLatestSubtestAfterSaveUnptimisticAnswer($updated_subtest);
    }

    public function moveToNextQuestion()
    {
        $this->answerTheQuestion();

        $this->reset('like', 'confident');

        if ($this->question->choices->userAnswer !== null) {
            $this->like = (array) $this->question->choices->userAnswer->activity ?? [];
            $this->confident = (array) $this->question->choices->userAnswer->perceived ?? [];
        }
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

        $this->careerInterestTestService->answerNormativeActivityPerceivedQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->like,
            $this->confident
        );

        DB::transaction(function () {
            $this->careerInterestTestService->calculateActivityAndPerceivedNormative($this->testId, $this->subtestId);
        });

        $next_subtest_id = $this->getNextSubtestId();

        $this->redirectRoute(
            'guest/my-test/{id}/subtest/{subtestId}/instructions',
            [$this->testId, $next_subtest_id, 'test_code' => $this->test_code],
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
            $this->like,
            $this->confident
        );

        $this->careerInterestTestService->calculateActivityAndPerceivedNormative($this->testId, $this->subtestId, true);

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
                    collect($this->like)->every(fn($value) => trim($value) !== '') &&
                    count($this->confident) === 6 &&
                    collect($this->confident)->every(fn($value) => trim($value) !== '')
                ) {
                    return true;
                }

                return false;
            }
        }

        if (count($this->question->choices->items) === 1) {
            return count($this->like) === 1 && collect($this->like)->every(fn($value) => trim($value) !== '');
        }

        return count($this->like) === 6 &&
            collect($this->like)->every(fn($value) => trim($value) !== '') &&
            count($this->confident) === 6 &&
            collect($this->confident)->every(fn($value) => trim($value) !== '');
    }

    public function render()
    {
        return view('livewire.components.normative-questions-guest');
    }
}
