<?php
namespace App\Livewire\Components;
use App\Services\MyTestServices;
use Livewire\Component;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;

class InterestQuestions extends Component
{
    public string $testId;
    public string $subtestId;
    public $subtest;
    private $testServices;

    public $questionAt;
    public $questionsLists;
    public $totalQuestions;
    public $questionsParagraph;
    public $answer;
    public $selectedAnswer;
    public $selectedAnswers = [];
    public $like1;
    public $like2;
    public $like3;
    public $like4;
    public $like5;
    public $like6;
    public $confident1;
    public $confident2;
    public $confident3;
    public $confident4;
    public $confident5;
    public $confident6;
    public $questionID;
    public $isNextButtonDisabled = true;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount()
    {
        $this->questionAt = Session::get('questionAt') ?? 1;

        foreach ($this->subtest->questions as $items) {
            $this->questionsLists = array_merge(
                ...array_map(
                    fn($items) => $items->detail,
                    $this->subtest->questions
                )
            );
            $this->totalQuestions = count($this->questionsLists);

            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->instructions;
                    break;
                }
            }
        }

        $this->questionID = $this->questionsLists[$this->questionAt - 1]->id;
        // dd(Session::get('answer'));
        $this->renderPreviousAnswer();
    }
    public function debug()
    {
        Session::put('answers', []);
        // dd($this->selectedAnswers, $this->questionID);
    }

    public function render()
    {
        $this->renderPreviousAnswer();
        return view('livewire.components.interest-questions');
    }
    public function renderPreviousAnswer()
    {
        if (!empty(Session::get('answers'))) {
            $allAnswer = Session::get('answers');
            foreach ($allAnswer as $answer) {
                if ($answer['question_id'] == $this->questionID) {
                    $this->selectPreviousScalesAnswers($answer['answer']);
                }
            }
        }
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        $this->dispatch('reload-browser');
        $this->scalesAnswerHandler();
        $this->selectedAnswers = [];
        if (!empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->saveAnswer();
            $this->selectedAnswer = '';
        }
        $this->questionAt = $value;
        $this->changeSelectedAnswer($value);
        foreach ($this->subtest->questions as $items) {
            $this->questionsLists = array_merge(
                ...array_map(
                    fn($items) => $items->detail,
                    $this->subtest->questions
                )
            );
            $this->totalQuestions = count($this->questionsLists);
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->instructions;
                    break;
                }
            }
        }
    }

    public function changeSelectedAnswer(int $at)
    {
        $allAnswer = Session::get('answer');
        $this->questionAt = $at;
        Session::put('questionAt', $at);
        $this->questionID = $this->questionsLists[$at - 1]->id;
        if (!empty($allAnswer)) {
            foreach ($allAnswer as $answer) {
                if ($answer->questionId == $this->questionID) {
                    $this->selectedAnswer = $answer->answer;
                }
            }
        }
    }

    public function previous()
    {
        $this->dispatch('reload-browser');

        if (!empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->saveAnswer();
            $this->selectedAnswer = '';
        }

        if ($this->questionAt <= 1) {
            return;
        }
        $this->scalesAnswerHandler();
        $this->changeSelectedAnswer($this->questionAt - 1);
        foreach ($this->subtest->questions as $items) {
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->instructions;
                    break;
                }
            }
        }
        $this->selectedAnswers = [];
    }

    public function next()
    {
        $this->dispatch('reload-browser');
        // save answer
        if (!empty($this->selectedAnswer)) {
            $this->answer = $this->selectedAnswer;
            $this->saveAnswer();
            $this->selectedAnswer = '';

            if ($this->questionAt === $this->totalQuestions) {
                $this->calculateSubtestScore();
            }
        }

        $this->scalesAnswerHandler();
        $this->changeSelectedAnswer($this->questionAt + 1);

        foreach ($this->subtest->questions as $items) {
            foreach ($items->detail as $item) {
                if (
                    $item->id ===
                    $this->questionsLists[$this->questionAt - 1]->id
                ) {
                    $this->questionsParagraph = $items->instructions;
                    break;
                }
            }
        }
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
        $subtestScore = $this->testServices->calculateSubtestScore(
            $this->testId,
            $this->subtestId
        );

        Session::forget('answer');
        Session::forget('questionAt');
        Session::put('subtestScore', $subtestScore);

        $this->redirectRoute(
            'my-test/{id}/results',
            $this->testId,
            navigate: true
        );
    }
    public function scalesAnswerHandler()
    {
        $isAllValid = $this->checkIfAllScalesAnswerValid();
        if (!$isAllValid) {
            $this->resetScalesAnswer();
            return;
        }
        $sessionAnswers = Session::get('answers', []);
        $finalAnswers = [
            '_comment' => 'jawaban bagian 1 & 2',
            'question_id' => $this->questionID,
            'answer' => [],
        ];
        foreach (
            $this->questionsLists[$this->questionAt - 1]->choices
            as $index => $item
        ) {
            $finalAnswers['answer'][] = (object) [
                'item_code' => $item->item_code,
                'like' => $this->{'like' . $index + 1},
                'confident' => $this->{'confident' . $index + 1},
            ];
        }
        $isUpdated = false;
        $allAnswers = Session::get('answers');
        if (!empty($allAnswers)) {
            foreach ($allAnswers as &$answer) {
                if ($answer['question_id'] == $this->questionID) {
                    $answer = $finalAnswers;
                    $isUpdated = true;
                }
            }
        }
        if ($isUpdated) {
            $sessionAnswers = $allAnswers;
        } else {
            $sessionAnswers[] = $finalAnswers;
        }
        Session::put('answers', $sessionAnswers);
        $this->resetScalesAnswer();
    }
    public function resetScalesAnswer()
    {
        $this->like1 = '';
        $this->like2 = '';
        $this->like3 = '';
        $this->like4 = '';
        $this->like5 = '';
        $this->like6 = '';
        $this->confident1 = '';
        $this->confident2 = '';
        $this->confident3 = '';
        $this->confident4 = '';
        $this->confident5 = '';
        $this->confident6 = '';
    }
    public function checkIfAllScalesAnswerValid()
    {
        if (
            $this->like1 &&
            $this->like2 &&
            $this->like3 &&
            $this->like4 &&
            $this->like5 &&
            $this->like6 &&
            $this->confident1 &&
            $this->confident2 &&
            $this->confident3 &&
            $this->confident4 &&
            $this->confident5 &&
            $this->confident6
        ) {
            return true;
        }
        return false;
    }
    public function selectPreviousScalesAnswers(array $prevArray)
    {
        foreach ($prevArray as $index => $answer) {
            $this->{'like' . $index + 1} = $answer->like;
            $this->{'confident' . $index + 1} = $answer->confident;
        }
    }
    public function seeAnswer()
    {
        dd(Session::get('answers'));
        // dd($this->questionsLists);
        dd(
            $this->like1,
            $this->like2,
            $this->like3,
            $this->like4,
            $this->like5,
            $this->like6,
            $this->confident1,
            $this->confident2,
            $this->confident3,
            $this->confident4,
            $this->confident5,
            $this->confident6
        );
        dd(Session::get('answers'));
    }
}
