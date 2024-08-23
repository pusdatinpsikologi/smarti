<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Services\MyTestServices;
use Illuminate\Support\Facades\Session;

class PerceptualSpeedQuestions extends Component
{
    public $subtest;
    public string $testId;
    public string $subtestId;
    public $questionsLists;
    public $totalQuestions;
    public $questionsParagraph;
    public $questionAt;

    private $testServices;
    public function boot()
    {
        // dd($this->subtest);
        $this->testServices = new MyTestServices();
        $this->questionAt = Session::get('questionAt') ?? 1;
        foreach ($this->subtest->questions as $items) {
            $this->questionsLists = array_merge(
                ...array_map(
                    fn($items) => $items->detail,
                    $this->subtest->questions
                )
            );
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
        $this->totalQuestions = count($this->questionsLists);
    }
    public function render()
    {
        return view('livewire.components.perceptual-speed-questions');
    }
}
