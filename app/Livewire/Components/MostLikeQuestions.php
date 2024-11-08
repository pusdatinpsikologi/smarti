<?php
namespace App\Livewire\Components;
use App\Services\MyTestServices;
use Livewire\Component;
use Livewire\Attributes\On;

class MostLikeQuestions extends Component
{
    public string $testId;
    public string $subtestId;
    public $subtest;
    private $testServices;

    public $question;
    public $questionAt;
    public $currentQuestionId;

    public $questionList;
    public $totalQuestions;
    public $questionsParagraph;
    public $answer;
    public $selectedAnswer;

    public $selectedLike;
    public $selectedDislike;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount()
    {
        $this->questionAt = 1;
        // atur ulang index array dari 1, bukan dari 0
        $this->questionList = array_combine(range(1, count($this->subtest->questions)), $this->subtest->questions);

        $this->question = $this->questionList[$this->questionAt];

        $this->totalQuestions = $this->subtest->settings->number_of_questions;

        $this->currentQuestionId = $this->question->id;

        $this->selectedAnswer = $this->question->choices->userAnswer ?? null;
    }

    public function moveToPreviousQuestion()
    {
        $this->questionAt = max(1, $this->questionAt - 1);
        $this->question = $this->questionList[$this->questionAt];
        $this->selectedAnswer = $this->question->choices->userAnswer ?? null;
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        $this->questionAt = $value;
        $this->question = $this->questionList[$this->questionAt];
        $this->selectedAnswer = $this->question->choices->userAnswer ?? null;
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
    }

    public function answerTheQuestion()
    {
        $this->currentQuestionId = $this->question->id;

        $array_of_answer = [];
        if (is_array($this->selectedAnswer)) {
            $array_of_answer = $this->selectedAnswer; // jawaban dalam bentuk array of string.
        } else {
            $array_of_answer[] = $this->selectedAnswer; // jawaban dalam bentuk string.
        }

        $updated_subtest = $this->testServices->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $array_of_answer
        );

        $this->getLatestSubtest($updated_subtest);
    }

    public function moveToNextQuestion()
    {
        dd($this->selectedLike, $this->selectedDislike);

        $this->answerTheQuestion();
        $this->selectedAnswer = $this->question->choices->userAnswer ?? null;
    }

    public function getNextSubtestId()
    {
        // $next_order = $this->subtestOrder + 1;
        // $next_subtest_id = $this->testServices->getSubtestByOrder($this->testId, $next_order);

        // return $next_subtest_id;
    }

    public function submit()
    {
        $this->currentQuestionId = $this->question->id;

        $array_of_answer = [];
        if (is_array($this->selectedAnswer)) {
            $array_of_answer = $this->selectedAnswer; // jawaban dalam bentuk array of string.
        } else {
            $array_of_answer[] = $this->selectedAnswer; // jawaban dalam bentuk string.
        }

        $this->testServices->answerTheQuestion(
            $this->testId,
            $this->subtestId,
            $this->currentQuestionId,
            $array_of_answer ?? []
        );

        $this->testServices->calculateSubtestScore($this->testId, $this->subtestId);
        $next_subtest_id = $this->getNextSubtestId();

        $this->redirectRoute(
            'my-test/{id}/subtest/{subtestId}/instructions',
            [$this->testId, $next_subtest_id],
            navigate: true
        );
    }

    public function selectLikeAndDislike()
    {
        // dd($this->selectedLike, $this->selectedDislike);
        // $like = json_decode($this->selectedLike);
        // $dislike = json_decode($this->selectedDislike);

        // $this->likedAndDisliked->isLiked[$this->questionAt - 1]->selected_choice = $like;

        // $this->likedAndDisliked->isDisliked[$this->questionAt - 1]->selected_choice = $dislike;
    }

    public function render()
    {
        return view('livewire.components.most-like-question');
    }
}
