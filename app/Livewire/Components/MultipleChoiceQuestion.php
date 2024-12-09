<?php

namespace App\Livewire\Components;

use App\DTO\Questions\CreateMultipleChoice;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Services\QuestionServices;
use Livewire\WithFileUploads;

class MultipleChoiceQuestion extends Component
{
    use WithFileUploads;

    private $questionService;

    public $inputs = [];
    public $uniqueId = 0;
    public $content;
    public $attachment;
    public $questionType;

    public $questionLevel = [];
    public $questionTypes = [];
    public $choiceType = [];

    public $selected_question_level;
    public $selected_question_type;
    public $selected_choice_type;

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

        $this->questionTypes = [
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

        $this->choiceType = [
            (object) [
                'id' => 'Teks',
                'name' => 'Teks',
                'type' => 'choice-type',
            ],
            (object) [
                'id' => 'Gambar',
                'name' => 'Gambar',
                'type' => 'choice-type',
            ],
        ];

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'image' => '',
            'checked' => false,
        ];

        $this->selected_question_level = (object) [
            'id' => '',
            'name' => 'Pilih Level',
            'type' => 'question-level',
        ];

        $this->selected_question_type = (object) [
            'id' => '',
            'name' => 'Pilih Tipe',
            'type' => 'question-type',
        ];

        $this->selected_choice_type = (object) [
            'id' => '',
            'name' => 'Pilih Tipe',
            'type' => 'choice-type',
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
            $this->selected_question_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'choice-type') {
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
            'image' => '',
            'checked' => false,
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
    }

    public function rules()
    {
        return [
            'questionLevel' => 'required',
        ];
    }

    public function getImageFileName()
    {
        return array_map(function ($input) {
            $input->image = $input->image->getClientOriginalName();
        }, $this->inputs);
    }

    public function save()
    {
        if ($this->selected_choice_type->name === 'Gambar') {
            $this->getImageFileName();
        }

        $newQuestion = new CreateMultipleChoice(
            $this->selected_question_level->name,
            $this->content ?? '',
            $this->questionType,
            $this->selected_choice_type->name,
            $this->inputs,
            $this->attachment->getClientOriginalName() ?? null
        );

        $this->questionService->createMultipleChoiceQuestion($newQuestion);
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.multiple-choice-question');
    }
}
