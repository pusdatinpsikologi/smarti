<?php

namespace App\Livewire\Components;

use App\DTO\Questions\CreateMultipick;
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
            $this->subquestion_inputs = [];

            if ($option_id === '1') {
                $this->show_radio_button_options = true;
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
        $this->selected_option_questions[] =
            (object) [
                'id' => '',
                'name' => __('Pilih'),
            ];

        $this->subquestion_inputs[] = (object) [
            'id' => count($this->subquestion_inputs),
            'title' => 'Subsoal' . ' ' . count($this->subquestion_inputs) + 1,
            'text' => '',
            'mode' => '',
            'show_option_questions' => false,
            'options' => []
        ];

        if (count($this->subquestion_inputs) > 1) {
            foreach ($this->subquestion_inputs as $index => $subquestion) {
                if ($index >= 0) {
                    if ($subquestion->mode === '') {
                        $this->selected_option_type_child[$index] = (object) [
                            'id' => '',
                            'name' => __('Pilih'),
                        ];
                        $this->selected_option_questions[$index] = (object) [
                            'id' => '',
                            'name' => __('Pilih'),
                        ];
                    }
                }
            }
        } else {
            foreach ($this->subquestion_inputs as $index => $subquestion) {
                $this->selected_option_type_child[$index] = (object) [
                    'id' => '',
                    'name' => __('Pilih'),
                ];
                $this->selected_option_questions[$index] = (object) [
                    'id' => '',
                    'name' => __('Pilih'),
                ];
            }
        }
    }

    public function removeSubQuestionInput($index)
    {
        unset($this->subquestion_inputs[$index]);
        $this->subquestion_inputs = array_values($this->subquestion_inputs);

        foreach ($this->subquestion_inputs as $i => $input) {
            $this->subquestion_inputs[$i]->id = $i;
            $this->subquestion_inputs[$i]->title = 'Subsoal' . ' ' . $i + 1;
            $this->subquestion_inputs[$i]->text = '';
            $this->subquestion_inputs[$i]->mode = '';
            $this->subquestion_inputs[$i]->show_option_questions = false;
            $this->subquestion_inputs[$i]->options = [];
            $this->selected_option_type_child[$i] = (object) [
                'id' => '',
                'name' => __('Pilih'),
            ];
            $this->selected_option_questions[$i] = (object) [
                'id' => '',
                'name' => __('Pilih'),
            ];
        }
    }

    public function filterSubQuestionInputs($index)
    {
        $filtered_subquestion_inputs = array_values(array_filter($this->subquestion_inputs, function ($subquestion) use ($index) {
            return $subquestion->id <= $this->subquestion_inputs[$index]->id;
        }));

        foreach ($filtered_subquestion_inputs as $i => $input) {
            $filtered_subquestion_inputs[$i]->id = $i;
        }

        return $filtered_subquestion_inputs;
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

        $this->subquestion_inputs = $this->filterSubQuestionInputs($index);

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
                    'title' => $this->subquestion_inputs[$index]->title . ' ' . 'Opsi 1',
                    'text' => '',
                    'mode' => $this->selected_option_type_child[$index]->name,
                ],
                (object) [
                    'id' => 1,
                    'title' =>  $this->subquestion_inputs[$index]->title . ' ' . 'Opsi 2',
                    'text' => '',
                    'mode' => $this->selected_option_type_child[$index]->name,
                ],
            ];
        }

        if ($this->subquestion_inputs[$index]->id > 0) {
            if ($this->subquestion_inputs[$subquestion_before]->mode === 'Pilihan Tunggal') {
                $this->subquestion_inputs[$index]->show_option_questions = true;

                $this->all_options_questions[$index] = [
                    (object) [
                        'id' =>  $this->subquestion_inputs[$subquestion_before]->options[0]->title,
                        'name' => $this->subquestion_inputs[$subquestion_before]->options[0]->title,
                        'type' => 'option-question',
                    ],
                    (object) [
                        'id' =>  $this->subquestion_inputs[$subquestion_before]->options[1]->title,
                        'name' =>  $this->subquestion_inputs[$subquestion_before]->options[1]->title,
                        'type' => 'option-question',
                    ],
                ];

                if ($this->selected_option_type->name === 'Pilihan Lebih dari satu') {
                    if ($subquestion_before > 0) {
                        $not_assigned_options = array_values(array_filter($this->all_options_questions[$subquestion_before], function ($item) use ($subquestion_before) {
                            if (isset($this->subquestion_inputs[$subquestion_before]->option_question)) {
                                return $item->name !== $this->subquestion_inputs[$subquestion_before]->option_question;
                            }
                            return null;
                        }));

                        if ($not_assigned_options) {
                            foreach ($not_assigned_options as $options) {
                                array_unshift($this->all_options_questions[$index], $options);
                            }
                        }
                    }
                }

                if ($this->selected_option_type->name === 'Pilihan Tunggal') {
                    if ($subquestion_before >= 0) {
                        $not_assigned_options = array_values(array_filter($this->all_options_questions[$subquestion_before], function ($item) use ($subquestion_before) {
                            if (isset($this->subquestion_inputs[$subquestion_before]->option_question)) {
                                return $item->name !== $this->subquestion_inputs[$subquestion_before]->option_question;
                            }
                            return null;
                        }));

                        if ($not_assigned_options) {
                            foreach ($not_assigned_options as $options) {
                                array_unshift($this->all_options_questions[$index], $options);
                            }
                        }
                    }
                }
            } else {
                $this->subquestion_inputs[$index]->show_option_questions = false;
            }
        } else {
            if ($this->selected_option_type->name === 'Pilihan Tunggal') {
                $this->subquestion_inputs[$index]->show_option_questions = true;

                if ($this->selected_option_type->name === 'Pilihan Tunggal') {
                    $this->all_options_questions[$index] = [
                        (object) [
                            'id' => 'Soal Opsi 1',
                            'name' => 'Soal Opsi 1',
                            'type' => 'option-question',
                        ],
                        (object) [
                            'id' => 'Soal Opsi 2',
                            'name' =>  'Soal Opsi 2',
                            'type' => 'option-question',
                        ],
                    ];
                }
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
            $this->all_options_questions[$index] = [];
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

        $radioOptions = [];
        if ($this->selected_option_type->name === 'Pilihan Tunggal') {
            $radioOptions = [$this->first_radio_button, $this->second_radio_button];
        }

        $newQuestion = new CreateMultipick(
            $this->questionType,
            $this->content,
            $radioOptions,
            $this->subquestion_inputs
        );

        $this->questionService->createMultipickQuestion($newQuestion);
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
