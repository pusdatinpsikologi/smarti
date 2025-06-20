<?php

namespace App\Livewire\Components;

use App\DTO\Questions\CreateMultipleChoice;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Services\QuestionServices;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;

class MultipleChoiceQuestion extends Component
{
    use WithFileUploads;

    private $questionService;

    public $inputs = [];

    public $content;

    public $isShowAttachment = true;
    public $showLevelValidationMessage;
    public $showContentValidationMessage;
    public $showAnswerValidationMessage;
    public $showTextValidationMessage;
    public $showImageValidationMessage;

    #[Validate('image|max:2048')]
    public $attachment;

    public $questionType;

    public $questionLevel = [];
    public $questionTypes = [];
    public $choiceType = [];

    public $selected_question_level;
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

        $this->questionTypes = [
            (object) [
                'id' => 'Teks',
                'name' => __('Teks'),
                'type' => 'question-type',
            ],
            (object) [
                'id' => 'Gambar',
                'name' => __('Gambar'),
                'type' => 'question-type',
            ],
        ];

        $this->choiceType = [
            (object) [
                'id' => 'Teks',
                'name' => __('Teks'),
                'type' => 'choice-type',
            ],
            (object) [
                'id' => 'Gambar',
                'name' => __('Gambar'),
                'type' => 'choice-type',
            ],
        ];

        $this->inputs[] = (object) [
            'text' => '',
            'image' => '',
            'checked' => false,
        ];

        $this->selected_question_level = (object) [
            'id' => '',
            'name' => __('Pilih Level'),
            'type' => 'question-level',
        ];

        $this->selected_choice_type = (object) [
            'id' => '',
            'name' => __('Pilih Tipe'),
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
            $this->showLevelValidationMessage = false;
        }

        if ($selectbox_id === 'choice-type') {
            $this->selected_choice_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
            $this->showAnswerValidationMessage = false;
        }
    }

    public function showImageValidation()
    {
        $this->dispatch('show-toast-error', title: __('File'), description: __('Ukuran File terlalu besar, maksimum 2MB'));
    }

    public function addInput()
    {
        $this->inputs[] = (object) [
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

    public function getImageFileName()
    {
        return array_map(function ($input) {
            $input->image->storeAs('private/questions/choices', $input->image->getClientOriginalName());
            $input->image = '/private/questions/choices/' . $input->image->getClientOriginalName();
        }, $this->inputs);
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

        if ($this->selected_choice_type->id === '') {
            $this->showAnswerValidationMessage = true;
            return false;
        }

        if ($this->selected_choice_type->id === 'Teks') {
            foreach ($this->inputs as $input) {
                if ($input->text === '') {
                    $this->showTextValidationMessage = true;
                    return false;
                }
            }
        }

        if ($this->selected_choice_type->id === 'Gambar') {
            foreach ($this->inputs as $input) {
                if ($input->image === '') {
                    $this->showImageValidationMessage = true;
                    return false;
                }
            }
        }
    }

    #[On('content already changed')]
    public function checkContentUpdate()
    {
        if ($this->attachment) {
            $this->reset('attachment');
        }
        if ($this->content !== null) {
            $this->showContentValidationMessage = false;
        }
    }

    public function clearAllValidationMessages()
    {
        $this->showLevelValidationMessage = false;
        $this->showContentValidationMessage = false;
        $this->showTextValidationMessage = false;
        $this->showImageValidationMessage = false;
    }

    public function save()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

        $this->clearAllValidationMessages();

        if ($this->attachment !== null) {
            $this->attachment->storeAs('private/questions', $this->attachment->getClientOriginalName());
        }

        if ($this->selected_choice_type->name === 'Gambar') {
            $this->getImageFileName();
        }

        $newQuestion = new CreateMultipleChoice(
            $this->selected_question_level->id,
            $this->content ?? '',
            $this->questionType,
            $this->selected_choice_type->id,
            $this->inputs,
            $this->selected_choice_type->id === 'Gambar' ? 'image' : 'text',
            $this->attachment !== null ? '/private/questions/' . $this->attachment->getClientOriginalName() : null
        );

        $this->questionService->createMultipleChoiceQuestion($newQuestion);
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function cancel()
    {
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.multiple-choice-question');
    }
}
