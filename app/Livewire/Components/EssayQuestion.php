<?php

namespace App\Livewire\Components;

use App\DTO\Questions\CreateEssay;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Services\QuestionServices;

class EssayQuestion extends Component
{
    private $questionService;
    public $isLockAnswer;
    public $questionLevel;
    public $content;
    public $questionType;

    public $inputs = [];
    public $uniqueId = 0;

    public $selected_question_level;

    public function boot(QuestionServices $questionServices)
    {
        $this->questionService = $questionServices;
    }

    public function mount()
    {
        $this->questionLevel = [
            (object) [
                'id' => 'Mudah',
                'name' => 'Mudah',
                'type' => 'question-level',
            ],
            (object) [
                'id' => 'Susah',
                'name' => 'Susah',
                'type' => 'question-level',
            ],
        ];

        $this->selected_question_level = (object) [
            'id' => '',
            'name' => 'Pilih Level',
            'type' => 'question-level',
        ];

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id)
    {
        $this->selected_question_level = (object) [
            'id' => $option_id,
            'name' => $option_name,
        ];
    }

    public function addInput()
    {
        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
    }

    public function save()
    {
        $newQuestion = new CreateEssay(
            $this->selected_question_level->name,
            $this->content,
            $this->questionType,
            $this->inputs
        );

        $this->questionService->createEssayQuestion($newQuestion);
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.essay-question');
    }
}
