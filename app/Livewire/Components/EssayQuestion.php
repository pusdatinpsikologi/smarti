<?php

namespace App\Livewire\Components;

use App\DTO\Questions\CreateEssay;
use Livewire\Attributes\On;
use Livewire\Component;
use App\Services\QuestionServices;

class EssayQuestion extends Component
{
    private $questionService;
    public $questionLevel;
    public $content;
    public $questionType;

    public $inputs = [];
    public $uniqueId = 0;

    public $attachment;
    public $isShowAttachment = false;

    public $showLevelValidationMessage;
    public $showContentValidationMessage;
    public $showTextValidationMessage;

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
                'name' => __('Mudah'),
                'type' => 'question-level',
            ],
            (object) [
                'id' => 'Sedang',
                'name' => __('Sedang'),
                'type' => 'question-level',
            ],
            (object) [
                'id' => 'Sulit',
                'name' => __('Sulit'),
                'type' => 'question-level',
            ],
        ];

        $this->selected_question_level = (object) [
            'id' => '',
            'name' => __('Pilih Level'),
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
        $this->showLevelValidationMessage = false;
    }

    #[On('content already changed')]
    public function checkContentUpdate()
    {
        if ($this->content !== null) {
            $this->showContentValidationMessage = false;
        }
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
        $this->uniqueId--;
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
        foreach ($this->inputs as $i => $input) {
            $this->inputs[$i]->id = $i;
        }
    }

    public function checkIfAllInputValid()
    {
        if ($this->selected_question_level->id === '') {
            $this->showLevelValidationMessage = true;
            return false;
        }

        if ($this->content === null || $this->content === '<p></p>') {
            $this->showContentValidationMessage = true;
            return false;
        }

        foreach ($this->inputs as $input) {
            if ($input->text === '') {
                $this->showTextValidationMessage = true;
                return false;
            }
        }
    }

    public function save()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

        $newQuestion = new CreateEssay(
            $this->selected_question_level->id,
            $this->content,
            $this->questionType,
            $this->inputs
        );

        $this->questionService->createEssayQuestion($newQuestion);
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function cancel()
    {
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.essay-question');
    }
}
