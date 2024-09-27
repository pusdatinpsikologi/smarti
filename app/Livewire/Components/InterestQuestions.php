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
    public $interest1;
    public $interest2;
    public $interest3;
    public $interest4;
    public $interest5;
    public $interest6;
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
            // dd($allAnswer[0]['question_id']);k
            foreach ($allAnswer as $answer) {
                if ($answer['question_id'] == $this->questionID) {
                    $this->selectPreviousAnswer($answer['answer']);
                }
            }
        }
    }

    #[On('select question')]
    public function selectQuestion(int $value)
    {
        $this->dispatch('reload-browser');
        // $this->scalesAnswerHandler();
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
        $this->scalesAnswerHandler();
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
                'interest' => $this->{'interest' . $index + 1},
            ];
        }
        $sessionAnswers[] = $finalAnswers;
        Session::put('answers', $sessionAnswers);
        $this->resetAnswer();
    }
    public function resetAnswer()
    {
        $this->like1 = '';
        $this->like2 = '';
        $this->like3 = '';
        $this->like4 = '';
        $this->like5 = '';
        $this->like6 = '';
        $this->interest1 = '';
        $this->interest2 = '';
        $this->interest3 = '';
        $this->interest4 = '';
        $this->interest5 = '';
        $this->interest6 = '';
    }
    public function selectPreviousAnswer(array $prevArray)
    {
        foreach ($prevArray as $index => $answer) {
            // dd($answer);
            $this->{'like' . $index + 1} = $answer->like;
            $this->{'interest' . $index + 1} = $answer->interest;
        }
    }

    // public function scalesAnswerHandler()
    // {
    //     if (count($this->selectedAnswers) < 6) {
    //         return;
    //     }
    //     // Ambil data jawaban yang tersimpan di session
    //     $sessionAnswers = Session::get('answers', []);

    //     // Struktur untuk jawaban baru yang ingin disimpan
    //     $finalAnswers = [
    //         '_comment' => 'jawaban bagian 1 & 2',
    //         'question_id' => $this->questionID,
    //         'answer' => [],
    //     ];

    //     // Buat array dari jawaban yang dipilih
    //     foreach ($this->selectedAnswers as $itemId => $answer) {
    //         $finalAnswers['answer'][] = (object) [
    //             'item_code' => $itemId,
    //             'like_score' => (int) $answer['like'],
    //             'confident_score' => (int) $answer['confident'],
    //         ];
    //     }

    //     // Cari apakah question_id sudah ada di session
    //     $key = null;
    //     foreach ($sessionAnswers as $index => $answerSet) {
    //         if ($answerSet['question_id'] === $this->questionID) {
    //             $key = $index; // Index ditemukan
    //             break;
    //         }
    //     }

    //     // Jika question_id sudah ada, perbarui answer yang ada
    //     if ($key !== null) {
    //         // Jika question_id sudah ada, cek dan update setiap item_code
    //         foreach ($this->selectedAnswers as $itemId => $answer) {
    //             $found = false;
    //             foreach (
    //                 $sessionAnswers[$key]['answer']
    //                 as $index => $existingAnswer
    //             ) {
    //                 if ($existingAnswer->item_code === $itemId) {
    //                     // Update jika item_code ditemukan
    //                     $sessionAnswers[$key]['answer'][$index]->like_score =
    //                         (int) $answer['like'];
    //                     $sessionAnswers[$key]['answer'][
    //                         $index
    //                     ]->confident_score = (int) $answer['confident'];
    //                     $found = true;
    //                     break;
    //                 }
    //             }

    //             // Jika item_code belum ada, tambahkan ke answer tanpa duplikasi
    //             if (!$found) {
    //                 $sessionAnswers[$key]['answer'][] = (object) [
    //                     'item_code' => $itemId,
    //                     'like_score' => (int) $answer['like'],
    //                     'confident_score' => (int) $answer['confident'],
    //                 ];
    //             }
    //         }
    //     } else {
    //         $sessionAnswers[] = $finalAnswers;
    //     }

    //     $this->selectedAnswers = [];
    //     $finalAnswers = [];
    //     Session::put('answers', $sessionAnswers);
    // }
    public function seeAnswer()
    {
        // dd(Session::get('answers'));
        // dd($this->questionsLists);
        dd(
            $this->like1,
            $this->like2,
            $this->like3,
            $this->like4,
            $this->like5,
            $this->like6,
            $this->interest1,
            $this->interest2,
            $this->interest3,
            $this->interest4,
            $this->interest5,
            $this->interest6
        );
        dd(Session::get('answers'));
    }
    // public function checkIfNextDisabled()
    // {
    //     foreach ($this->selectedAnswers as $answer) {
    //         if (!isset($answer['like']) || !isset($answer['confident'])) {
    //             $this->isNextButtonDisabled = true;
    //             return false;
    //         }
    //     }
    //     // Contoh logika: Cek apakah semua pertanyaan telah dijawab
    //     $this->isNextButtonDisabled =
    //         count($this->selectedAnswers) <
    //         count($this->questionsLists[$this->questionAt - 1]->choices);
    // }
}
