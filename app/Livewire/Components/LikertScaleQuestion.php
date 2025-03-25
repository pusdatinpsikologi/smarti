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

    public $selected_item_group;

    public $categories = [];
    public $scales = [];
    public $item_group = [];
    public $isScaleNameIsSame;
    public $selected_category;

    public array $levels = [];
    public array $scale_descriptions = [];
    public array $existing_scale_descriptions = [];

    public $showLevelValidationMessage;
    public $showMinimumScaleValidationMessage;
    public $showMaximumScaleValidationMessage;
    public $showScaleDescriptionValidationMessage;

    public $showTextValidationMessage;
    public $showModalScaleDescription = false;

    public $show_level = false;
    public $show_level_inputs = false;
    public $show_fix_models = false;
    public $show_custom_models = false;
    public $show_scale_description = false;
    public $show_scale_inputs = false;
    public $show_items_table = false;
    public $show_dimensions = false;
    public $show_scales = false;

    public $latestItemCodeWithoutDimensionAndScale;
    public $latestItemCodeDimensionOnly;
    public $latestItemCodeScaleOnly;
    public $latestItemCodeDimensionAndScale;

    public $show_question_preview = false;
    public $attachment;
    public $isShowAttachment = false;

    public $scale_on_table = false;
    public $scale_on_row = false;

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

        $this->item_group = [
            (object) [
                'id' => 1,
                'name' => __('Berdasarkan Dimensi dan Skala'),
                'type' => 'item-group',
            ],
            (object) [
                'id' => 2,
                'name' => __('Berdasarkan Dimensi'),
                'type' => 'item-group',
            ],
            (object) [
                'id' => 3,
                'name' => __('Berdasarkan Skala'),
                'type' => 'item-group',
            ],
            (object) [
                'id' => 4,
                'name' => __('Tanpa Dimensi dan Skala'),
                'type' => 'item-group',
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

        $this->selected_item_group = (object) [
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

        $this->existing_scale_descriptions = include base_path('app/Static-Data/scale-description.php');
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

    public function setCounter($index, $initial_counter)
    {
        $count = $initial_counter;
        foreach ($this->inputs as $item) {
            if (str_contains($item->item_code, $this->selected_scales[$index]->code)) {
                $count++;
            }
        }
        return $count;
    }

    public function getLastNumberAndMostLeastPrefix($latestItemCode)
    {
        preg_match('/\d+$/', $latestItemCode->scale_prefix, $last_number);
        preg_match('/\d+$/', $latestItemCode->most_least_prefix, $most_least_prefix);

        $last_number = (int) $last_number[0];
        $most_least_persistent_prefix = (int) $most_least_prefix[0] + 1;

        return (object)[
            'last_number' => $last_number,
            'most_least_persistent_prefix' => $most_least_persistent_prefix,
        ];
    }

    public function generateItemCodeWithoutCategory($latestItemCodeDimensionAndScale, $index = null)
    {
        $prefix = 'ML';
        $increment_index = $index + 1;

        if ($this->selected_item_group->name === 'Tanpa Dimensi dan Skala') {
            if ($this->latestItemCodeWithoutDimensionAndScale === null) {
                return $prefix . $increment_index;
            } else {
                preg_match('/\d+$/', $this->latestItemCodeWithoutDimensionAndScale, $last_number);
                $last_number = (int) $last_number[0];

                return $prefix . $last_number + $increment_index;
            }
        }

        if ($this->selected_item_group->name === 'Berdasarkan Dimensi') {
            if ($this->latestItemCodeDimensionOnly === null) {
                return $prefix . 1 . '_' . 'DM' . $increment_index;
            } else {
                $last_number = $this->getLastNumberAndMostLeastPrefix($this->latestItemCodeDimensionOnly)->last_number;
                $most_least_persistent_prefix = $this->getLastNumberAndMostLeastPrefix($this->latestItemCodeDimensionOnly)->most_least_persistent_prefix;

                return $prefix . $most_least_persistent_prefix . '_' . 'DM' . $last_number + $increment_index;
            }
        }

        if ($this->selected_item_group->name === 'Berdasarkan Skala') {
            if ($this->latestItemCodeScaleOnly === null) {
                $counter = $this->setCounter($index, 0);
                return $prefix . 1 . '_' . $this->selected_scales[$index]->code . $counter;
            } else {
                $last_number = $this->getLastNumberAndMostLeastPrefix($this->latestItemCodeScaleOnly)->last_number;
                $most_least_persistent_prefix = $this->getLastNumberAndMostLeastPrefix($this->latestItemCodeScaleOnly)->most_least_persistent_prefix;
                $counter = $this->setCounter($index, $last_number);

                return $prefix . $most_least_persistent_prefix . '_' . $this->selected_scales[$index]->code . $counter;
            }
        }

        if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
            if ($latestItemCodeDimensionAndScale === null) {
                $counter = $this->setCounter($index, 0);

                return $prefix . 1 . '_' . $this->selected_scales[$index]->code . $counter;
            } else {
                $last_number = $this->getLastNumberAndMostLeastPrefix($latestItemCodeDimensionAndScale)->last_number;
                $most_least_persistent_prefix = $this->getLastNumberAndMostLeastPrefix($latestItemCodeDimensionAndScale)->most_least_persistent_prefix;
                $counter = $this->setCounter($index, $last_number);

                return $prefix . $most_least_persistent_prefix . '_' . $this->selected_scales[$index]->code . $counter;
            }
        }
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

            $this->show_custom_models = false;
            $this->show_level = true;

            if ($this->selected_category->name === 'Tanpa Kategori') {
                $this->selected_item_group = (object) [
                    'id' => '',
                    'name' => __('Pilih'),
                ];

                $this->show_custom_models = true;
                $this->show_items_table = false;
            } else {
                $this->dimensions = $this->questionServices->getListOfDimension();
                $this->show_dimensions = true;
                $this->show_scales = true;
            }

            if (count($this->inputs) > 1 || $this->inputs[0]->item_code !== '') {
                $this->resetFilledInput();
            }
        }

        if ($selectbox_id === 'item-group') {
            $this->selected_item_group = (object) [
                'id' => $option_id,
                'name' => $option_name,
                'type' => 'item-group',
            ];

            $this->show_items_table = true;
            $this->resetFilledInput();

            if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
                $this->show_dimensions = true;
                $this->show_scales = true;
                $this->dimensions = $this->questionServices->getListOfDimension(false);
            }

            if ($this->selected_item_group->name === 'Berdasarkan Dimensi') {
                $this->show_dimensions = true;
                $this->show_scales = false;
                $this->dimensions = $this->questionServices->getListOfDimension(false, false);
            }

            if ($this->selected_item_group->name === 'Berdasarkan Skala') {
                $this->show_dimensions = false;
                $this->show_scales = true;
                $this->scales = $this->questionServices->getListOfScalesWithoutDimension();
            }

            if ($this->selected_item_group->name === 'Tanpa Dimensi dan Skala') {
                $this->show_dimensions = false;
                $this->show_scales = false;
                $this->latestItemCodeWithoutDimensionAndScale = $this->questionServices->getLatestItemCodeMostLeast('without-dimension-scale');
                $this->inputs[0]->item_code = $this->generateItemCodeWithoutCategory($this->latestItemCodeWithoutDimensionAndScale);
            }
        }

        if ($selectbox_id === 'level') {
            $this->selected_level = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->showLevelValidationMessage = false;
            $this->show_level_inputs = true;

            $this->levels = [];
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

        $this->selected_scales[$index] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->inputs[$index]->item_code = '';

        $this->isScaleNameIsSame = false;

        $this->inputs[$index]->dimension = $name;
        $this->scales[$index] = $this->questionServices->getListOfScales($name);
        $this->scales = $this->scales[$index];

        if ($this->selected_category->name === 'Tanpa Kategori' && $this->selected_item_group->name === 'Berdasarkan Dimensi') {
            $this->latestItemCodeDimensionOnly = $this->questionServices->getLatestItemCodeMostLeast('dimension');
            $this->inputs[$index]->item_code = $this->generateItemCodeWithoutCategory($this->latestItemCodeDimensionOnly, $index);
        }
    }

    public function selectScales($index, string $name, string $code)
    {
        $this->selected_scales[$index] = (object) [
            'id' => $name,
            'name' => $name,
            'code' => $code
        ];
        $this->inputs[$index]->scale = $name;
        $this->inputs[$index]->item_code = $code;

        $category_prefix = str_contains($this->selected_category->name, 'Activity') ? 'A' : 'PL';

        if ($this->selected_category->name === 'Tanpa Kategori') {
            if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
                $this->latestItemCodeDimensionAndScale = $this->questionServices->getLatestItemCodeMostLeast('dimension-scale', $code);
                $this->inputs[$index]->item_code = $this->generateItemCodeWithoutCategory($this->latestItemCodeDimensionAndScale, $index);
            }

            if ($this->selected_item_group->name === 'Berdasarkan Skala') {
                $this->latestItemCodeScaleOnly = $this->questionServices->getLatestItemCodeMostLeast('scale');
                $this->inputs[$index]->item_code = $this->generateItemCodeWithoutCategory($this->latestItemCodeScaleOnly, $index);
            }
        } else {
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

        if ($this->selected_category->name === 'Tanpa Kategori' && $this->selected_item_group->name === 'Tanpa Dimensi dan Skala') {
            $this->latestItemCodeWithoutDimensionAndScale = $this->questionServices->getLatestItemCodeMostLeast('without-dimension-scale');
            $this->inputs[$increment_index]->item_code = $this->generateItemCodeWithoutCategory($this->latestItemCodeWithoutDimensionAndScale, $increment_index);
        }
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
        $this->uniqueId--;

        foreach ($this->inputs as $index => $item) {
            $item->id = $index;

            if ($this->selected_category->name !== 'Tanpa Kategori') {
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

            if ($this->selected_category->name === 'Tanpa Kategori') {
                if ($this->selected_item_group->name === 'Tanpa Dimensi dan Skala') {
                    $item->item_code = $this->generateItemCodeWithoutCategory($this->latestItemCodeWithoutDimensionAndScale, $index);
                }

                if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
                    // $item->item_code = $this->generateItemCodeWithoutCategory($this->latestItemCodeDimensionAndScale, $index);
                }

                if ($this->selected_item_group->name === 'Berdasarkan Dimensi') {
                    $this->selected_dimension[$index] = (object) [
                        'id' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                        'name' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                    ];
                    $item->item_code = $this->generateItemCodeWithoutCategory($this->latestItemCodeDimensionOnly, $index);
                }

                if ($this->selected_item_group->name === 'Berdasarkan Skala') {
                    $this->selected_scales[$index] = (object) [
                        'id' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'name' => $item->scale !== '' ? $item->scale : __('Pilih'),
                    ];
                    $item->item_code = $this->generateItemCodeWithoutCategory($this->latestItemCodeScaleOnly, $index);
                }
            }
        }
    }

    public function showPreview()
    {
        $this->show_question_preview = true;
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

        $this->scale_descriptions = [];
        for ($i = $this->selected_minimum_scale->id; $i <= $this->getScaleAmount(); $i++) {
            $this->scale_descriptions[$i] = ['name' => ''];
        }
    }

    public function showExistingScaleInputs()
    {
        $this->showModalScaleDescription = true;
    }

    public function selectExistingScale($items)
    {
        $existing_scale = json_decode($items);

        foreach ($existing_scale as $item) {
            $this->scale_descriptions[$item->id] = ['name' => $item->name];
        }

        $this->showModalScaleDescription = false;
        $this->show_scale_inputs = true;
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
                'scale_descriptions.*.name' => 'required|string',
            ]
        );

        foreach ($this->inputs as $input) {
            if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala' || $this->selected_category->name !== 'Tanpa Kategori') {
                if ($input->dimension === '' || $input->scale === '' || ($input->item_name === '' || $input->item_name === '<p></p>')) {
                    $this->showTextValidationMessage = true;
                    return false;
                }
            }

            if ($this->selected_item_group->name === 'Berdasarkan Skala') {
                if ($input->scale === '' || ($input->item_name === '' || $input->item_name === '<p></p>')) {
                    $this->showTextValidationMessage = true;
                    return false;
                }
            }

            if ($this->selected_item_group->name === 'Berdasarkan Dimensi') {
                if ($input->dimension === '' || ($input->item_name === '' || $input->item_name === '<p></p>')) {
                    $this->showTextValidationMessage = true;
                    return false;
                }
            }

            if ($this->selected_item_group->name === 'Tanpa Dimensi dan Skala') {
                if (($input->item_name === '' || $input->item_name === '<p></p>')) {
                    $this->showTextValidationMessage = true;
                    return false;
                }
            }
        }

        if ($this->selected_minimum_scale->id === '') {
            $this->showMinimumScaleValidationMessage = true;
            return false;
        }

        if ($this->selected_maximum_scale->id === '') {
            $this->showMaximumScaleValidationMessage = true;
            return false;
        }

        if ($this->scale_on_row === false && $this->scale_on_table === false) {
            $this->showScaleDescriptionValidationMessage = true;
            return false;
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

    public function getItemGroupDescription()
    {
        if ($this->selected_category->name === 'Tanpa Kategori') {
            if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
                return 'dimension-scale';
            }
            if ($this->selected_item_group->name === 'Berdasarkan Dimensi') {
                return 'dimension';
            }
            if ($this->selected_item_group->name === 'Berdasarkan Skala') {
                return 'scale';
            }
            if ($this->selected_item_group->name === 'Tanpa Dimensi dan Skala') {
                return 'without-dimension-scale';
            }
        }

        return 'dimension-scale';
    }

    public function save()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

        if ($this->selected_category->name !== 'Tanpa Kategori') {
            if ($this->checkScaleNameIsSame($this->inputs)) {
                return;
            }
        }

        $this->clearAllValidationMessages();

        $settings[] = (object) [
            'level' => $this->selected_level->name,
            'minimum_scale' => $this->selected_minimum_scale->name,
            'maximum_scale' => $this->selected_maximum_scale->name,
            'scale_on_row' => $this->scale_on_row,
            'scale_on_table' => $this->scale_on_table,
            'level_description' => $this->levels
        ];

        $isUseCategory = $this->selected_category->name !== 'Tanpa Kategori' ? true : false;
        $item_group_description = $this->getItemGroupDescription();

        $newQuestion = new CreateLikertScale($this->questionType, $settings, $this->inputs, $isUseCategory, $item_group_description);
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
