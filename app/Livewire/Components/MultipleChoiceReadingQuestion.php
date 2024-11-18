<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Services\QuestionServices;
use Livewire\Attributes\On;

class MultipleChoiceReadingQuestion extends Component
{
    private $questionService;

    public $questionLevel = [];
    public $choiceType = [];

    public $selected_question_level;
    public $selected_choice_type;

    public $inputs = [];
    public $questions = [];
    public $uniqueId = 0;
    public $questionUniqueId = 0;

    public $literature_content;
    public $question_content;

    public $image;
    public $isAddingQuestions = true;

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

        $this->choiceType = [
            (object) [
                'id' => 'Teks-$this->questionUniqueId++',
                'name' => 'Teks-$this->questionUniqueId++',
                'type' => 'question-type',
            ],
            (object) [
                'id' => 'Gambar-$this->questionUniqueId++',
                'name' => 'Gambar-$this->questionUniqueId++',
                'type' => 'question-type',
            ],
        ];

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'checked' => false,
        ];

        $this->questions[] = (object) [
            'id' => $this->questionUniqueId++,
            'level' => $this->questionLevel,
            'content' => $this->question_content,
            'inputs' => [
                (object) [
                    'id' => $this->uniqueId++,
                    'text' => '',
                    'checked' => false,
                ],
            ],
        ];

        $this->selected_question_level = (object) [
            'id' => '',
            'name' => 'Pilih Level',
            'type' => 'question-level',
        ];

        $this->selected_choice_type = (object) [
            'id' => '',
            'name' => 'Pilih Tipe',
            'type' => 'question-type',
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'question-level') {
            $this->selected_question_level = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'question-type') {
            $this->selected_choice_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }
    }

    public function addInput()
    {
        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'checked' => false,
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
    }

    public function addQuestion()
    {
        $this->questions[] = (object) [
            'id' => $this->questionUniqueId++,
            'level' => $this->questionLevel,
            'content' => $this->question_content,
            'inputs' => [
                (object) [
                    'id' => $this->questionUniqueId++,
                    'text' => '',
                    'checked' => false,
                ],
            ],
        ];
    }

    public function render()
    {
        return view('livewire.components.multiple-choice-reading-question');
    }
}
