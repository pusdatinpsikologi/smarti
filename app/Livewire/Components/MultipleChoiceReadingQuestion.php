<?php

namespace App\Livewire\Components;

use App\DTO\Questions\CreateMultipleChoiceReading;
use Livewire\Component;
use App\Services\QuestionServices;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;

class MultipleChoiceReadingQuestion extends Component
{
    private $questionService;

    public $questionLevel = [];
    public $choiceType = [];

    public $selected_question_level;
    public $selected_choice_type;

    public $attachment;
    public $isShowAttachment = false;
    public $inputs = [];
    public $question;
    public $uniqueId = 0;
    public $questionUniqueId = 0;
    public array $list_of_questions = [];

    public $questionType;

    #[Validate]
    public $literature_title;

    public $literature_content;
    public $question_content;

    public $image;
    public $dontWannaAddQuestion = true;
    public $isQuestionListReady = false;
    public $showButtonForNewQuestion = false;

    public $showContentValidationMessage;
    public $showTextValidationMessage;
    public $showQuestionContentValidationMessage;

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

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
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
            'type' => 'question-type',
        ];
    }

    public function rules()
    {
        return [
            'literature_title' => 'required',
            'literature_content' => 'required',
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

    #[On('content already changed')]
    public function checkContentUpdate()
    {
        if ($this->literature_content !== null) {
            $this->showContentValidationMessage = false;
        }

        if ($this->question_content !== null) {
            $this->showQuestionContentValidationMessage = false;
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
        $this->showButtonForNewQuestion = false;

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
            'name' => __('Pilih Level'),
            'type' => 'question-level',
        ];

        $this->selected_choice_type = (object) [
            'id' => '',
            'name' => __('Pilih Tipe'),
            'type' => 'question-type',
        ];
    }

    public function addTemporaryQuestion()
    {
        $question_is_valid = $this->checkIfQuestionIsValid();
        if ($question_is_valid === false) {
            return;
        }

        $this->list_of_questions[] = (object) [
            'level' => $this->selected_question_level->name,
            'content' => $this->question_content,
            'choice_type' => $this->selected_choice_type->name,
            'inputs' => $this->inputs,
        ];

        $this->resetQuestionForm();
        $this->clearAllQuestionValidationMessages();

        $this->dontWannaAddQuestion = true;
        $this->isQuestionListReady = true;
        $this->showButtonForNewQuestion = true;
    }

    public function checkIfQuestionIsValid()
    {
        if ($this->question_content === null || $this->question_content === '<p></p>') {
            $this->showQuestionContentValidationMessage = true;
            return false;
        }

        foreach ($this->inputs as $input) {
            if ($input->text === '') {
                $this->showTextValidationMessage = true;
                return false;
            }
        }
    }

    public function checkLiteratureNameAndContentIsValid()
    {
        try {
            $this->validate([
                'literature_title' => 'required',
                'literature_content' => 'required',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $invalidFields = array_keys($e->validator->failed());
            $this->dispatch('validationFailed', $invalidFields);
            return 'not valid';
        }
    }

    public function clearAllQuestionValidationMessages()
    {
        $this->showQuestionContentValidationMessage = false;
        $this->showTextValidationMessage = false;
    }

    public function checkIfAllInputValid()
    {
        $literature_title_and_content_is_valid = $this->checkLiteratureNameAndContentIsValid();
        if ($literature_title_and_content_is_valid === 'not valid') {
            return false;
        }

        if ($this->literature_content === null || $this->literature_content === '<p></p>') {
            $this->showContentValidationMessage = true;
            return false;
        }
    }

    public function save()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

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
