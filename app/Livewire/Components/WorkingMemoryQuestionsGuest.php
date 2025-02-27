<?php

namespace App\Livewire\Components;

use App\Services\MyTestForGuestService;
use App\Services\IntelligenceTestGuestService;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class WorkingMemoryQuestionsGuest extends Component
{
    #[Locked]
    public string $test_code;

    private $testServices;
    private $intelligenceTestService;

    public $question;
    public $questionLevel;
    public $examinationTimeText = '00:00';
    public $examinationTime = 0;

    public $description;
    public $subtest;
    public $subtestName;
    public $totalSubtest;

    public int $questionAt;
    public string $testId;
    public string $subtestId;

    public $answer;
    public int $subtestOrder;
    public $isModalOpen = false;
    public $is_show_test_result;

    public $selectedAnswer;
    public array $questionList = [];
    public int $totalQuestions;
    public string $currentQuestionId;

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
        $this->questionLevel = $this->question->level;
        $this->getExaminationTime();

        $this->subtestName = $this->subtest->name;
        $this->totalQuestions = $this->subtest->settings->number_of_questions;

        $this->currentQuestionId = $this->question->id;
        $this->dispatchStartQuestion();
    }

    public function getExaminationTime()
    {
        if ($this->questionLevel === 'Easy') {
            $this->examinationTime = 8;
            $this->examinationTimeText = "00:0$this->examinationTime";
        }

        if ($this->questionLevel === 'Medium') {
            $this->examinationTime = 10;
            $this->examinationTimeText = "00:$this->examinationTime";
        }

        if ($this->questionLevel === 'Hard') {
            $this->examinationTime = 12;
            $this->examinationTimeText = "00:$this->examinationTime";
        }
    }

    public function dispatchStartQuestion()
    {
        $this->description = strip_tags($this->question->description);
        $this->dispatch('start-question', description: $this->description, selectedAnswer: $this->selectedAnswer);
    }

    public function dispatchStopQuestion()
    {
        $this->dispatch('stop-question');
    }

    public function getLatestSubtest($updated_subtest)
    {
        $this->subtest = $updated_subtest;
        $this->subtest = array_values(
            array_filter($this->subtest, function ($item) {
                return $item->id === $this->subtestId;
            })
        )[0];
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);
        $this->questionAt = min($this->questionList, $this->questionAt + 1);
        $this->question = $this->questionList[$this->questionAt];
        $this->questionLevel = $this->question->level;
        $this->description = strip_tags($this->question->description);

        $this->dispatch('start-question', description: $this->description, selectedAnswer: $this->selectedAnswer);
        $this->dispatch('question level updated', $this->questionLevel);
        $this->getExaminationTime();
    }

    public function answerTheQuestion()
    {
        $this->currentQuestionId = $this->question->id;

        $updated_subtest = $this->intelligenceTestService->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->selectedAnswer
        );

        $this->getLatestSubtest($updated_subtest);
    }

    public function moveToNextQuestion()
    {
        $this->answerTheQuestion();
        $this->reset('selectedAnswer');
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

        $this->intelligenceTestService->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->selectedAnswer ?? ''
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

    #[On('Interruption on Working Memory')]
    public function submitBecauseInterruption()
    {
        $this->currentQuestionId = $this->question->id;

        $this->intelligenceTestService->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $this->selectedAnswer ?? ''
        );

        $isAllSubtestComplete = $this->totalSubtest === 6;

        $final_score_response = $this->intelligenceTestService->calculateSubtestScore($this->testId, $this->subtestId, true, $isAllSubtestComplete, true);

        if ($final_score_response === 'Final score added!') {
            $this->dispatch('stream already ended because of interruption');
        }
    }

    public function render()
    {
        return view('livewire.components.working-memory-questions-guest');
    }
}
