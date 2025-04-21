<?php

namespace App\Livewire\Components;

use App\Services\QuestionServices;
use Livewire\Attributes\On;
use Livewire\Component;

class MultiPickQuestion extends Component
{
    private $questionService;
    public $questionLevel;
    public $content;
    public $questionType;

    public $inputs = [];
    public $uniqueId = 0;

    public $subquestion_inputs = [];
    public $uniqueSubQuestionId = 0;

    public $uniqueOptionId = 0;

    public $attachment;
    public $isShowAttachment = false;

    public $showLevelValidationMessage;
    public $showContentValidationMessage;
    public $showTextValidationMessage;
    public $show_radio_button_options = false;

    public $selected_question_level;
    public $selected_option_type;
    public $selected_option_type_child = [];
    public $options_type = [];
    public $selected_option_questions = [];

    public $first_radio_button;
    public $second_radio_button;
    public $all_options_questions = [];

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

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
        ];

        $this->options_type = [
            (object) [
                'id' => '1',
                'name' => __('Pilihan Tunggal'),
                'type' => 'option-type',
            ],
            (object) [
                'id' => '2',
                'name' => __('Pilihan Lebih dari satu'),
                'type' => 'option-type',
            ],
        ];

        $this->selected_option_type = (object) [
            'id' => '2',
            'name' => __('Pilihan Lebih dari satu'),
            'type' => 'option-type',
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'option-type') {
            $this->selected_option_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->show_radio_button_options = false;
            $this->all_options_questions = [];
            $this->subquestion_inputs = [];

            if ($option_id === '1') {
                $this->show_radio_button_options = true;

                if ($this->selected_option_type->name === 'Pilihan Tunggal') {
                    $this->all_options_questions = [
                        (object) [
                            'id' => '1',
                            'name' => __('Opsi 1'),
                            'type' => 'option-question',
                        ],
                        (object) [
                            'id' => '2',
                            'name' => __('Opsi 2'),
                            'type' => 'option-question',
                        ],
                    ];
                }

                $this->reset('first_radio_button');
                $this->reset('second_radio_button');
            }
        }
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

    public function addSubQuestionInput()
    {
        $this->selected_option_type_child[] =
            (object) [
                'id' => '',
                'name' => __('Pilih'),
            ];

        $this->selected_option_questions[] =
            (object) [
                'id' => '',
                'name' => __('Pilih'),
            ];

        $this->subquestion_inputs[] = (object) [
            'id' => $this->uniqueSubQuestionId++,
            'title' => 'Subsoal' . ' ' . $this->uniqueSubQuestionId,
            'text' => '',
            'mode' => '',
            'show_option_questions' => false
        ];

        if ($this->selected_option_type->id === '2') {
        }
    }

    public function removeSubQuestionInput($index)
    {
        $this->uniqueSubQuestionId--;
        unset($this->subquestion_inputs[$index]);
        $this->subquestion_inputs = array_values($this->subquestion_inputs);

        if (count($this->subquestion_inputs) > 0) {
            foreach ($this->subquestion_inputs as $i => $input) {
                $this->subquestion_inputs[$i]->id = $i;
                $this->selected_option_type_child[$index] = (object) [
                    'id' => $input->mode,
                    'name' => $input->mode,
                ];
                $this->subquestion_inputs[$i]->title = 'Subsoal' . ' ' . $this->uniqueSubQuestionId;
            }
        } else {
            $this->selected_option_type_child[$index] =
                (object) [
                    'id' => '',
                    'name' => __('Pilih'),
                ];
        }
    }

    public function selectOptionTypeChild($index, string $name)
    {
        $this->selected_option_type_child[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];

        $this->subquestion_inputs[$index]->mode = $name;

        $this->subquestion_inputs[$index]->options = [];

        $subquestion_before = $this->subquestion_inputs[$index]->id === 0 ? 0 : $this->subquestion_inputs[$index]->id - 1;

        if ($name === 'Pilihan Lebih dari satu') {
            $this->uniqueOptionId = 0;
            $this->subquestion_inputs[$index]->options[] = (object) [
                'id' => $this->uniqueOptionId++,
                'text' => '',
                'mode' => $this->selected_option_type_child[$index]->name,
            ];
        }

        if ($name === 'Pilihan Tunggal') {
            $this->subquestion_inputs[$index]->options = [
                (object) [
                    'id' => 0,
                    'title' => $this->subquestion_inputs[$subquestion_before]->title . ' ' . 'Opsi 1',
                    'text' => '',
                    'mode' => $this->selected_option_type_child[$index]->name,
                ],
                (object) [
                    'id' => 1,
                    'title' =>  $this->subquestion_inputs[$subquestion_before]->title . ' ' . 'Opsi 2',
                    'text' => '',
                    'mode' => $this->selected_option_type_child[$index]->name,
                ],
            ];
        }

        $filtered_subquestion_inputs = array_values(array_filter($this->subquestion_inputs, function ($subquestion) use ($index) {
            return $subquestion->id <= $this->subquestion_inputs[$index]->id;
        }));

        foreach ($filtered_subquestion_inputs as $i => $input) {
            $filtered_subquestion_inputs[$i]->id = $i;
            $filtered_subquestion_inputs[$i]->title = 'Subsoal ' . ($i + 1);
        }

        $this->subquestion_inputs = $filtered_subquestion_inputs;

        if ($this->subquestion_inputs[$index]->id > 0) {
            if ($this->subquestion_inputs[$subquestion_before]->mode === 'Pilihan Tunggal') {
                $this->subquestion_inputs[$index]->show_option_questions = true;
            } else {
                $this->subquestion_inputs[$index]->show_option_questions = false;
            }
        } else {
            if ($this->selected_option_type->name === 'Pilihan Tunggal') {
                $this->subquestion_inputs[$index]->show_option_questions = true;
            } else {
                $this->subquestion_inputs[$index]->show_option_questions = false;
            }
        }
    }

    public function selectOptionQuestions($index, string $name)
    {
        $this->selected_option_questions[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];
        $this->subquestion_inputs[$index]->option_question = $name;
    }

    public function addSubQuestionOptions($index)
    {
        $this->subquestion_inputs[$index]->options[] = (object) [
            'id' => $this->uniqueOptionId++,
            'text' => '',
            'mode' => $this->selected_option_type_child[$index]->name,
        ];
    }

    public function removeSubQuestionOption($index, $option_index)
    {
        $this->uniqueOptionId--;
        unset($this->subquestion_inputs[$index]->options[$option_index]);
        $this->subquestion_inputs[$index]->options = array_values($this->subquestion_inputs[$index]->options);
        foreach ($this->subquestion_inputs[$index]->options as $i => $option) {
            $this->subquestion_inputs[$index]->options[$i]->id = $i;
        }
    }

    public function checkIfAllInputValid()
    {
        if ($this->content === null || $this->content === '<p></p>') {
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
        dd($this->inputs, $this->subquestion_inputs, $this->all_options_questions);

        // $newQuestion = new CreateEssay(
        //     $this->selected_question_level->id,
        //     $this->content,
        //     $this->questionType,
        //     $this->inputs
        // );

        // $this->questionService->createEssayQuestion($newQuestion);
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function cancel()
    {
        $this->redirectRoute('question-bank', navigate: true);
    }


    public function render()
    {
        return view('livewire.components.multi-pick-question');
    }
}
