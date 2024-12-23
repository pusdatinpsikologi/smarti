<?php

namespace App\Livewire\Components;

use App\DTO\Questions\CreateMultipleChoiceReading;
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
    public $question;
    public $uniqueId = 0;
    public $questionUniqueId = 0;
    public array $list_of_questions = [];

    public $questionType;
    public $literature_title;
    public $literature_content;
    public $question_content;

    public $image;
    public $dontWannaAddQuestion = true;
    public $isQuestionListReady = false;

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
                'id' => 'Teks',
                'name' => 'Teks',
                'type' => 'question-type',
            ],
            (object) [
                'id' => 'Gambar',
                'name' => 'Gambar',
                'type' => 'question-type',
            ],
        ];

        $this->question = true;

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'checked' => false,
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

    public function wannaAddQuestion()
    {
        $this->dontWannaAddQuestion = false;
    }

    public function addQuestion()
    {
        $this->dontWannaAddQuestion = false;
        $this->isQuestionListReady = false;

        $this->question = (object) [
            'id' => $this->questionUniqueId++,
            'level' => $this->questionLevel,
            'content' => $this->question_content,
            'inputs' => $this->inputs,
        ];
    }

    public function resetQuestionForm()
    {
        $this->reset('question_content');

        $this->reset('inputs');
        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'checked' => false,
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

    public function addTemporaryQuestion()
    {
        $this->list_of_questions[] = (object) [
            'level' => $this->selected_question_level->name,
            'content' => $this->question_content,
            'choice_type' => $this->selected_choice_type->name,
            'inputs' => $this->inputs,
        ];
        $this->resetQuestionForm();
        $this->dontWannaAddQuestion = true;
        $this->isQuestionListReady = true;
    }

    public function save()
    {
        $new_multiple_choice_reading = new CreateMultipleChoiceReading(
            $this->questionType,
            $this->literature_title,
            $this->literature_content,
            $this->list_of_questions
        );

        $this->questionService->createMultipleChoiceReadingQuestion($new_multiple_choice_reading);

        $this->redirectRoute('question-bank', navigate: true);
    }

    public function cancel()
    {
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.multiple-choice-reading-question');
    }
}
