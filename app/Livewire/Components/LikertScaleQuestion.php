<?php

namespace App\Livewire\Components;

use App\DTO\Questions\CreateLikertScale;
use App\Services\QuestionServices;
use Livewire\Attributes\On;
use Livewire\Component;

class LikertScaleQuestion extends Component
{
    private $questionServices;

    public $questionType;
    public $inputs = [];
    public $uniqueId = 0;
    public $selected_dimension = [];
    public $selected_scales = [];

    public $dimensions = [];

    public $level = [];
    public $minimum_scales = [];
    public $maximum_scales = [];

    public $selected_level;
    public $selected_minimum_scale;
    public $selected_maximum_scale;

    public $categories = [];
    public $scales = [];
    public $isScaleNameIsSame;
    public $selected_category;

    public array $levels = [];
    public array $scale_descriptions = [];

    public $showLevelValidationMessage;
    public $showMinimumScaleValidationMessage;
    public $showMaximumScaleValidationMessage;

    public $showTextValidationMessage;

    public $show_level = false;
    public $show_level_inputs = false;
    public $show_fix_models = false;
    public $show_custom_models = false;
    public $show_scale_description = false;
    public $show_scale_inputs = false;

    public function boot()
    {
        $this->questionServices = new QuestionServices();
    }

    public function mount()
    {
        $this->level = [
            (object) [
                'id' => '1',
                'name' => '1',
                'type' => 'level',
            ],
            (object) [
                'id' => '2',
                'name' => '2',
                'type' => 'level',
            ],
            (object) [
                'id' => '3',
                'name' => '3',
                'type' => 'level',
            ],
            (object) [
                'id' => '4',
                'name' => '4',
                'type' => 'level',
            ],
            (object) [
                'id' => '5',
                'name' => '5',
                'type' => 'level',
            ],
            (object) [
                'id' => '6',
                'name' => '6',
                'type' => 'level',
            ],
        ];

        $this->minimum_scales = [
            (object) [
                'id' => 0,
                'name' => '0',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 1,
                'name' => '1',
                'type' => 'minimum-scale',
            ],
        ];

        $this->maximum_scales = [
            (object) [
                'id' => 1,
                'name' => '1',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 2,
                'name' => '2',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 3,
                'name' => '3',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 4,
                'name' => '4',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 6,
                'name' => '6',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 7,
                'name' => '7',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 8,
                'name' => '8',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 9,
                'name' => '9',
                'type' => 'maximum-scale',
            ],
            (object) [
                'id' => 10,
                'name' => '10',
                'type' => 'maximum-scale',
            ],
        ];

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
        ];

        $this->dimensions = $this->questionServices->getListOfDimension();
        $this->scales = $this->questionServices->getListOfScales();

        $this->selected_level = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'level',
        ];

        $this->selected_minimum_scale = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'minimum-scale',
        ];

        $this->selected_maximum_scale = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'maximum-scale',
        ];

        $this->selected_dimension[] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->selected_scales[] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->categories = [
            (object) [
                'id' => 1,
                'name' => 'Normative-Activity Preferences & Perceived Competence (A)',
                'type' => 'category',
            ],
            (object) [
                'id' => 2,
                'name' => 'Normative-Occupation Preferences (PL)',
                'type' => 'category',
            ],
            (object) [
                'id' => 3,
                'name' => 'Tanpa Kategori',
                'type' => 'category',
            ],
        ];

        $this->selected_category = (object) [
            'id' => '',
            'name' => __('Pilih Kategori'),
            'type' => 'category',
        ];
    }

    public function resetFilledInput()
    {
        $this->inputs = [];
        $this->selected_dimension = [];
        $this->selected_scales = [];

        $this->inputs[] = (object) [
            'id' => 0,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
        ];

        $this->selected_dimension[] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->selected_scales[] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'category') {
            $this->selected_category = (object) [
                'id' => $option_id,
                'name' => $option_name,
                'type' => 'category',
            ];

            $this->show_level = true;


            if (count($this->inputs) > 1 || $this->inputs[0]->item_code !== '') {
                $this->resetFilledInput();
            }
        }

        if ($selectbox_id === 'level') {
            $this->selected_level = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->showLevelValidationMessage = false;
            $this->show_level_inputs = true;

            for ($i = 1; $i <= (int)$option_id; $i++) {
                $this->levels[$i] = ['name' => ''];
            }
        }

        if ($selectbox_id === 'minimum-scale') {
            $this->selected_minimum_scale = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->show_scale_inputs = false;

            $this->selected_maximum_scale = (object) [
                'id' => '',
                'name' => __('Pilih'),
                'type' => 'maximum-scale',
            ];

            $this->maximum_scales = [
                (object) [
                    'id' => 1,
                    'name' => '1',
                    'type' => 'maximum-scale',
                ],
                (object) [
                    'id' => 2,
                    'name' => '2',
                    'type' => 'maximum-scale',
                ],
                (object) [
                    'id' => 3,
                    'name' => '3',
                    'type' => 'maximum-scale',
                ],
                (object) [
                    'id' => 4,
                    'name' => '4',
                    'type' => 'maximum-scale',
                ],
                (object) [
                    'id' => 5,
                    'name' => '5',
                    'type' => 'maximum-scale',
                ],
                (object) [
                    'id' => 6,
                    'name' => '6',
                    'type' => 'maximum-scale',
                ],
                (object) [
                    'id' => 7,
                    'name' => '7',
                    'type' => 'maximum-scale',
                ],
                (object) [
                    'id' => 8,
                    'name' => '8',
                    'type' => 'maximum-scale',
                ],
                (object) [
                    'id' => 9,
                    'name' => '9',
                    'type' => 'maximum-scale',
                ],
                (object) [
                    'id' => 10,
                    'name' => '10',
                    'type' => 'maximum-scale',
                ],
            ];

            $filtered_maximum_scales = array_filter($this->maximum_scales, function ($item) use ($option_id) {
                return isset($item->id) && $item->id > (int) $option_id;
            });

            $this->maximum_scales = $filtered_maximum_scales;
            $this->showMinimumScaleValidationMessage = false;
        }

        if ($selectbox_id === 'maximum-scale') {
            $this->selected_maximum_scale = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
            $this->showMaximumScaleValidationMessage = false;
            $this->show_scale_description = true;
            $this->show_scale_inputs = false;
        }
    }

    public function selectDimension($index, string $name)
    {
        $this->selected_dimension[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];

        $this->isScaleNameIsSame = false;

        $this->inputs[$index]->dimension = $name;
        $this->scales[$index] = $this->questionServices->getListOfScales($name);
        $this->scales = $this->scales[$index];
    }

    public function selectScales($index, string $name)
    {
        $this->selected_scales[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];

        $this->inputs[$index]->scale = $name;
        $category_prefix = str_contains($this->selected_category->name, 'Activity') ? 'A' : 'PL';

        if ($category_prefix === 'PL') {
            $this->inputs[$index]->item_code = $this->questionServices->getLatestNormativeOccupationPrefix(
                $category_prefix,
                $this->getScaleAbbrevations($this->selected_scales[$index]->name)
            );
        }

        if ($category_prefix === 'A') {
            $this->inputs[$index]->item_code = $this->questionServices->getLatestNormativeActivityPerceivedPrefix(
                $category_prefix,
                $this->getScaleAbbrevations($this->selected_scales[$index]->name)
            );
        }
    }

    public function getScaleAbbrevations($scale)
    {
        switch ($scale) {
            case 'Social Facilitating':
                return 'SF';
                break;
            case 'Managing':
                return 'MN';
                break;
            case 'Financial Analysis':
                return 'FA';
                break;
            case 'Basic Service':
                return 'BV';
                break;
            case 'Helping':
                return 'HL';
                break;
            case 'Artistic':
                return 'AR';
                break;
            case 'Social Sciences':
                return 'SS';
                break;
            case 'Personal Service':
                return 'PS';
                break;
            case 'Business Detail':
                return 'BD';
                break;
            case 'Data Processing':
                return 'DP';
                break;
            case 'Business Systems':
                return 'BY';
                break;
            case 'Quality Control':
                return 'QC';
                break;
            case 'Nature/Outdoor':
                return 'NO';
                break;
            case 'Mechanical':
                return 'MC';
                break;
            case 'Science':
                return 'SC';
                break;
            case 'Construction/Repair':
                return 'CR';
                break;
            case 'Influence':
                return 'IF';
                break;
            case 'Manual Work':
                return 'MW';
                break;
        }
    }

    public function addInput($index)
    {
        $increment_index = $index + 1;

        $this->selected_dimension[$increment_index] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->selected_scales[$increment_index] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->inputs[$increment_index] = (object) [
            'id' => $this->uniqueId++,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);

        foreach ($this->inputs as $index => $item) {
            $item->id = $index;
            $this->selected_dimension[$index] = (object) [
                'id' => $item->dimension !== '' ? $item->dimension : 'Pilih',
                'name' => $item->dimension !== '' ? $item->dimension : 'Pilih',
            ];

            $this->selected_scales[$index] = (object) [
                'id' => $item->scale !== '' ? $item->scale : 'Pilih',
                'name' => $item->scale !== '' ? $item->scale : 'Pilih',
            ];

            $this->scales[$index] = $this->questionServices->getListOfScales($item->dimension);
            $this->scales = $this->scales[$index];
        }
    }

    public function getScaleAmount()
    {
        if ($this->selected_minimum_scale->id === 0 && $this->selected_maximum_scale->id > 0) {
            return $this->selected_maximum_scale->id + 1;
        }

        return $this->selected_maximum_scale->id;
    }

    public function showNewScaleInputs()
    {
        $this->show_scale_inputs = true;

        for ($i = 1; $i <= $this->getScaleAmount(); $i++) {
            $this->scale_descriptions[$i] = ['name' => ''];
        }
    }

    public function checkScaleNameIsSame($inputs)
    {
        $values = array_map(fn($item) => $item->scale, $inputs);

        if (count($values) !== count(array_unique($values))) {
            $this->isScaleNameIsSame = true;
            return true;
        }
        return false;
    }

    public function checkIfAllInputValid()
    {
        if ($this->selected_level->id === '') {
            $this->showLevelValidationMessage = true;
            return false;
        }

        $this->validate(
            [
                'levels.*.name' => 'required|string',
            ]
        );

        if ($this->selected_minimum_scale->id === '') {
            $this->showMinimumScaleValidationMessage = true;
            return false;
        }

        if ($this->selected_maximum_scale->id === '') {
            $this->showMaximumScaleValidationMessage = true;
            return false;
        }

        foreach ($this->inputs as $input) {
            if ($input->dimension === '' || $input->scale === '' || $input->item_name === '') {
                $this->showTextValidationMessage = true;
                return false;
            }
        }
    }

    public function clearAllValidationMessages()
    {
        $this->showLevelValidationMessage = false;
        $this->showMinimumScaleValidationMessage = false;
        $this->showMaximumScaleValidationMessage = false;
        $this->showTextValidationMessage = false;
        $this->isScaleNameIsSame = false;
    }

    public function save()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false || $this->checkScaleNameIsSame($this->inputs)) {
            return;
        }

        $this->clearAllValidationMessages();

        $settings = [];
        $settings[] = (object) [
            'level' => $this->selected_level->name,
            'level_one_questions' => $this->level_one_questions,
            'level_two_questions' => $this->level_two_questions,
            'minimum_scale' => $this->selected_minimum_scale->name,
            'maximum_scale' => $this->selected_maximum_scale->name,
        ];

        $newQuestion = new CreateLikertScale($this->questionType, $settings, $this->inputs);
        $this->questionServices->createLikertScaleQuestion($newQuestion);
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function cancel()
    {
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.likert-scale-question');
    }
}
