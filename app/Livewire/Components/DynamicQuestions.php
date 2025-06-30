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
    public array $most_least = [];
    public string $essay = '';
    public array|null $multiple_essay = [];
    public $multiple_choice = '';
    public $checkbox = false;
    public $checkbox_options = '';
    public $radio_confirmation = '';
    public array $multiple_checkbox = [];

    public $isModalOpen = false;
    public $is_back_to_previous_question = false;
    public $is_show_test_result = false;
    public $is_guest = false;
    public $test_code = '';
    public $other_options = '';

    public function boot()
    {
        $this->dynamicTestService = new DynamicTestService();
    }

    public function mount()
    {
        $this->questionAt = 1;
        // atur ulang index array dari 1, bukan dari 0
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);

        if ($this->subtest->have_many_measuring_instrument) {
            foreach ($this->questionList as $key => $question) {
                $question->order = $key;
            }
        }

        $this->question = $this->questionList[$this->questionAt];

        $this->totalQuestions = $this->subtest->settings->number_of_questions;

        $this->subtestOrder = $this->subtest->order;
        $this->subtestName = $this->subtest->name;
        $this->is_back_to_previous_question = $this->subtest->settings->is_back_to_previous_question;

        $this->currentQuestionId = $this->question->id;
        $this->test_code = request()->query('test_code');

        if ($this->question->choices->userAnswer !== null) {
            $this->checkIfUserAnswerNotNull();
        }
    }

    public function checkIfUserAnswerNotNull()
    {
        if ($this->question->type === 'Skala Likert') {
            $this->likert_scale = $this->question->choices->userAnswer ?? null;
            return $this->likert_scale;
        }

        if ($this->question->type === 'Essay') {
            $userAnswer =  $this->question->choices->userAnswer;

            if (is_string($userAnswer)) {
                $this->essay = $userAnswer;
                return $this->essay;
            }

            if (is_array($userAnswer)) {
                $this->multiple_essay = $userAnswer;
                return $this->multiple_essay;
            }
        }

        if ($this->question->type === 'Pilihan Ganda' || $this->question->type === 'Pilihan Ganda Bacaan') {
            $this->multiple_choice = $this->question->choices->userAnswer ?? null;
            return $this->multiple_choice;
        }

        if ($this->question->type === 'Most-Least') {
            $this->most_least = (array) $this->question->choices->userAnswer ?? [];
            return $this->most_least;
        }

        if ($this->question->type === 'Multi Pick') {
            $items = $this->question->choices->items[0];
            $user_answer = $this->question->choices->userAnswer;

            if (!empty($items->subquestions)) {
                if (!empty($user_answer)) {
                    if (empty($items->radio_option)) {
                        $this->checkbox = true;
                        $this->checkbox_options = '';
                    } else {
                        $this->checkbox = false;
                        $this->checkbox_options = $user_answer[0]->checkbox_options;
                    }

                    $this->other_options = $user_answer[0]->other_options;
                    $this->multiple_checkbox = $user_answer[0]->multiple_checkbox;
                    $this->radio_confirmation = $user_answer[0]->radio_confirmation;
                } else {
                    $this->checkbox = false;
                }
            } else {
                if (is_string($user_answer)) {
                    $this->checkbox = true;
                    $this->checkbox_options = $user_answer;
                } else {
                    $this->checkbox = false;
                    $this->checkbox_options = '';
                }
            }
        }
    }

    public function resetAllFields()
    {
        if ($this->question->type === 'Skala Likert') {
            $this->reset('likert_scale');
        }

        if ($this->question->type === 'Essay') {
            $this->reset('essay', 'multiple_essay');
        }

        if ($this->question->type === 'Pilihan Ganda' || $this->question->type === 'Pilihan Ganda Bacaan') {
            $this->reset('multiple_choice');
        }

        if ($this->question->type === 'Most-Least') {
            $this->reset('most_least');
        }

        if ($this->question->type === 'Multi Pick') {
            $this->checkbox = false;
            $this->reset('checkbox_options');
        }
    }


    public function setUserAnswer()
    {
        $user_answer = null;

        if ($this->question->type === 'Skala Likert') {
            $user_answer = $this->likert_scale;
        }

        if ($this->question->type === 'Essay') {
            if (!empty($this->multiple_essay)) {
                $user_answer = $this->multiple_essay;
            }

            if ($this->essay !== '') {
                $user_answer = $this->essay;
            }
        }

        if ($this->question->type === 'Pilihan Ganda' || $this->question->type === 'Pilihan Ganda Bacaan') {
            $user_answer = $this->multiple_choice;
        }

        if ($this->question->type === 'Most-Least') {
            $user_answer = $this->most_least;
        }

        if ($this->question->type === 'Multi Pick') {
            $items = $this->question->choices->items[0];

            if (!empty($items->subquestions)) {
                $answer_object = (object)[
                    'checkbox_options' => $this->checkbox_options,
                    'radio_confirmation' => $this->radio_confirmation,
                    'multiple_checkbox' => $this->multiple_checkbox,
                    'other_options' => $this->other_options,
                ];
                $user_answer = [$answer_object];
            } else {
                if ($this->checkbox === true && $this->checkbox_options !== '') {
                    $user_answer = $this->checkbox_options;
                } else if ($this->checkbox === true && $this->checkbox_options === '') {
                    $user_answer = $this->checkbox;
                } else {
                    $user_answer = null;
                }
            }
        }

        return $user_answer;
    }

    public function moveToPreviousQuestion()
    {
        if ($this->questionAt > 1) {
            $this->answerTheQuestion(false); // with unoptimistic answer
        }

        if ($this->question->choices->userAnswer !== null) {
            $this->checkIfUserAnswerNotNull();
        }
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        $this->questionAt = $value;
        $this->question = $this->questionList[$this->questionAt];

        if ($this->question->choices->userAnswer !== null) {
            $this->checkIfUserAnswerNotNull();
        } else {
            $this->resetAllFields();
        }
    }

    public function getLatestSubtest($updated_subtest, $is_optimistic)
    {
        $this->subtest = $updated_subtest;
        $this->subtest = array_find($this->subtest, function ($item) {
            return $item->id === $this->subtestId;
        });
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);
        if ($this->subtest->have_many_measuring_instrument) {
            foreach ($this->questionList as $key => $question) {
                $question->order = $key;
            }
        }
        $this->questionAt = min($this->questionList, $is_optimistic ?  $this->questionAt + 1 :  $this->questionAt - 1);
        $this->question = $this->questionList[$this->questionAt];
    }

    public function answerTheQuestion($is_optimistic)
    {
        $user_answer = $this->setUserAnswer();
        $this->currentQuestionId = $this->question->id;

        $updated_subtest = $this->dynamicTestService->answerQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $user_answer,
            $this->is_guest
        );

        $this->getLatestSubtest($updated_subtest, $is_optimistic ? true : false);
    }

    public function moveToNextQuestion()
    {
        $this->answerTheQuestion(true);
        $this->resetAllFields();
        if ($this->question->choices->userAnswer !== null) {
            $this->checkIfUserAnswerNotNull();
        }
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
        $user_answer = $this->setUserAnswer();
        $this->currentQuestionId = $this->question->id;
        $this->dynamicTestService->answerQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $user_answer,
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
                    $this->redirectRoute('guest/my-test/{id}/dynamic-live-results', [$this->testId, 'test_code' => $this->test_code], navigate: true);
                } else {
                    $this->redirectRoute('guest/my-test/{id}/results', [$this->testId, 'test_code' => $this->test_code], navigate: true);
                }
            }
        }
    }

    public function getAllInputsFilledProperty()
    {
        if ($this->question->type === 'Skala Likert') {
            if ($this->likert_scale !== null) {
                return true;
            }
        }

        if ($this->question->type === 'Essay') {
            if ($this->essay !== null && $this->essay !== '') {
                return true;
            }

            if (!empty($this->multiple_essay)) {
                foreach ($this->multiple_essay as $essay) {
                    if ($essay !== '') {
                        return true;
                    }
                }
            }
        }

        if ($this->question->type === 'Pilihan Ganda' || $this->question->type === 'Pilihan Ganda Bacaan') {
            if ($this->multiple_choice !== '') {
                return true;
            }
        }

        if ($this->question->type === 'Most-Least') {
            if (!empty($this->most_least)) {
                return true;
            }
        }

        if ($this->question->type === 'Multi Pick') {
            return true;
        }

        return false;
    }

    public function render()
    {
        return view('livewire.components.dynamic-questions');
    }
}
