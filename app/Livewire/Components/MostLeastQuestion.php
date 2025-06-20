<?php

namespace App\Livewire\Components;

use App\DTO\Questions\CreateMostLeast;
use App\Services\DimensionScaleServices;
use Livewire\Component;
use App\Services\QuestionServices;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;

class MostLeastQuestion extends Component
{
    private $questionServices;
    private $dimensionScaleService;

    public $inputs = [];
    public $selected_dimension = [];
    public $selected_scales = [];
    public $selected_category;
    public $questionType;
    public $show_custom_models = false;
    public $show_items_table = false;
    public $show_dimensions = false;
    public $show_scales = false;
    public $selected_item_group;

    public $categories = [];
    public $dimensions = [];
    public $scales = [];
    public $item_group = [];
    public $isScaleNameIsSame;

    public $showTextValidationMessage;
    public $showQuestionValidationMessage;

    public $most = '';
    public $least = '';
    public $latestNumberFromMLPrefix;
    public $description;

    public $attachment;
    public $isShowAttachment = false;

    public $show_question_preview = false;
    public $showScaleDimensionModal = false;
    public $showDimensionModal = false;
    public $showScaleModal = false;

    public $all_dimension;
    public $all_scale;

    #[Url(as: 't')]
    public $tabSelected = 'dimensions';
    public $tab = [];

    public $dimension_id = null;
    public $scale_id = null;

    #[Validate('required', message: 'Silahkan isi')]
    public $dimension_name = null;

    #[Validate('required', message: 'Silahkan isi')]
    public $scale_code = null;

    #[Validate('required', message: 'Silahkan isi')]
    public $scale_name = null;

    public $scale_definition = null;

    public $editing_mode = false;
    public $scale_options = [];
    public array $list_of_scale = [];
    public $selected_scale_option;

    public function boot()
    {
        $this->questionServices = new QuestionServices();
        $this->dimensionScaleService = new DimensionScaleServices();
    }

    public function mount()
    {
        $this->categories = [
            (object) [
                'id' => 1,
                'name' => 'Ipsative-Activity Preferences (AM)',
                'type' => 'category',
            ],
            (object) [
                'id' => 2,
                'name' => 'Ipsative-Occupation Preferences (PM)',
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

        $this->selected_dimension[] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->selected_scales[] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->inputs[] = (object) [
            'id' => 1,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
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

        $this->selected_item_group = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->isScaleNameIsSame = false;

        $this->tab = [];

        $this->list_of_scale = $this->dimensionScaleService->getAllScaleByParams();
        $this->selected_scale_option = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'scale-option',
        ];
    }

    public function openScaleDimensionModal()
    {
        $this->showScaleDimensionModal = true;
    }

    public function closeScaleDimensionModal()
    {
        $this->showScaleDimensionModal = false;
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

    public function setCounter($code_target)
    {
        $count = 0;
        foreach ($this->inputs as $item) {
            if (str_contains($item->item_code, $code_target)) {
                $count++;
            }
        }
        return $count;
    }

    public function generateItemCodeWithoutCategory($latestNumberFromMLPrefix, $index = null)
    {
        $prefix = 'ML';
        $index = (int) $index;
        $most_least_persistent_prefix = $latestNumberFromMLPrefix === null ? 1 : $latestNumberFromMLPrefix + 1;
        $latest_prefix = null;

        if ($this->selected_item_group->name === 'Tanpa Dimensi dan Skala') {
            $latest_prefix =  $prefix . $most_least_persistent_prefix . '_' . 'NON' . $index + 1;
        }

        if ($this->selected_item_group->name === 'Berdasarkan Dimensi') {
            $latest_prefix =  $prefix . $most_least_persistent_prefix . '_' . 'DM' . $index + 1;
        }

        if ($this->selected_item_group->name === 'Berdasarkan Skala' || $this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
            $counter = $this->setCounter($this->selected_scales[$index]->code);
            $this->inputs[$index]->scale_code = $this->selected_scales[$index]->code;
            $this->inputs[$index]->last_number_prefix = $counter;

            $latest_prefix =  $prefix . $most_least_persistent_prefix . '_' . $this->selected_scales[$index]->code . $counter;
        }

        return $latest_prefix;
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
    }

    public function redirectToOperationModal()
    {
        if ($this->tabSelected === 'dimensions') {
            $this->showScaleDimensionModal = false;
            $this->showDimensionModal = true;
        }

        if ($this->tabSelected === 'scales') {
            $this->showScaleDimensionModal = false;
            $this->showScaleModal = true;
        }
    }

    public function openEditDimensionModal(string $dimension_id)
    {
        $this->dimension_id = $dimension_id;
        $this->editing_mode = true;
        $this->dimension_name = $this->dimensionScaleService->getDimensionById($dimension_id)->name;
        $this->scale_options = $this->dimensionScaleService->getDimensionById($dimension_id)->scales;
        $this->list_of_scale = $this->dimensionScaleService->getAllScaleByParams();

        $scale_ids =  array_map(fn($scale) => $scale->id, $this->scale_options);
        $filtered_list_of_scale = array_values(
            array_filter($this->list_of_scale, function ($item) use ($scale_ids) {
                return ! in_array($item->id, $scale_ids);
            }),
        );
        $this->list_of_scale = $filtered_list_of_scale;

        $this->showScaleDimensionModal = false;
        $this->showDimensionModal = true;
    }

    public function openEditScaleModal(string $scale_id)
    {
        $this->scale_id = $scale_id;
        $this->editing_mode = true;
        $this->scale_name = $this->dimensionScaleService->getScaleById($scale_id)->name;
        $this->scale_code = $this->dimensionScaleService->getScaleById($scale_id)->code;
        $this->scale_definition = $this->dimensionScaleService->getScaleById($scale_id)->definition;
        $this->showScaleDimensionModal = false;
        $this->showScaleModal = true;
    }

    public function saveDimension()
    {
        $this->validateOnly('dimension_name');
        $dimension_name = trim($this->dimension_name);
        $is_use_category = $this->selected_category->name === 'Tanpa Kategori' ? false : true;

        if (!$this->editing_mode) {
            $this->dimensionScaleService->addNewDimension($dimension_name, $this->scale_options, $is_use_category);
            $this->dispatch('show-toast-success', title: __('Dimensi'), description: __('Dimensi baru berhasil ditambahkan'));
        }

        if ($this->editing_mode) {
            $this->dimensionScaleService->editDimension($this->dimension_id, $dimension_name, $this->scale_options);
            $this->dispatch('show-toast-success', title: __('Dimensi'), description: __('Dimensi berhasil diubah'));
        }

        if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
            $this->all_dimension = $this->dimensionScaleService->getAllDimensionByParams(true);
            $this->dimensions = $this->questionServices->getListOfDimension(false);
            $this->tab[0]->total_data = count($this->all_dimension);
        }

        if ($this->selected_item_group->name === 'Berdasarkan Dimensi') {
            $this->all_dimension = $this->dimensionScaleService->getAllDimensionByParams();
            $this->dimensions = $this->questionServices->getListOfDimension(false, false);

            $this->tab[0]->total_data = count($this->all_dimension);
        }

        $this->reset('dimension_name');
        $this->showDimensionModal = false;
        $this->showScaleDimensionModal = true;
        $this->editing_mode = false;
        $this->dimension_id = null;
        $this->scale_options = [];
    }

    public function cancelAddDimension()
    {
        $this->reset('dimension_name');
        $this->showDimensionModal = false;
        $this->showScaleDimensionModal = true;
        $this->editing_mode = false;
        $this->dimension_id = null;
        $this->scale_options = [];
        $this->list_of_scale = $this->dimensionScaleService->getAllScaleByParams();
    }

    public function filterScaleOption()
    {
        $selectedID = array_map(function ($obj) {
            return $obj->id;
        }, $this->scale_options);

        return array_filter($this->list_of_scale, function ($dimension) use ($selectedID) {
            return ! in_array($dimension->id, $selectedID);
        });
    }

    public function addScaleOption()
    {
        if ($this->selected_scale_option->name === 'Pilih') {
            return;
        }

        $this->scale_options[] = $this->selected_scale_option;
        $this->selected_scale_option = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'scale-option',
        ];
        $filtered_list_of_scale = $this->filterScaleOption();

        $this->list_of_scale = $filtered_list_of_scale;
    }

    public function removeScaleOption(int $index)
    {
        foreach ($this->scale_options as $selectedItem) {
            $exists = false;
            foreach ($this->list_of_scale as $key => $item) {
                if ($item->id === $selectedItem->id) {
                    $exists = true;
                    break;
                }
            }

            if (! $exists) {
                $this->list_of_scale[] = $selectedItem;
            }
        }

        $this->list_of_scale = array_values($this->list_of_scale);

        array_splice($this->scale_options, $index, 1);
    }

    public function saveScale()
    {
        $this->validateOnly('scale_code');
        $this->validateOnly('scale_name');

        $scale_name = trim($this->scale_name);
        $is_use_category = $this->selected_category->name === 'Tanpa Kategori' ? false : true;

        if (!$this->editing_mode) {
            $this->dimensionScaleService->addNewScale($scale_name, $is_use_category, $this->scale_code, $this->scale_definition);
            $this->dispatch('show-toast-success', title: __('Skala'), description: __('Skala berhasil ditambahkan'));
        }

        if ($this->editing_mode) {
            $this->dimensionScaleService->editScale($this->scale_id, $scale_name, $this->scale_code, $this->scale_definition);
            $this->dispatch('show-toast-success', title: __('Skala'), description: __('Skala berhasil diubah'));
        }

        $this->all_scale = $this->dimensionScaleService->getAllScaleByParams();

        if ($this->selected_item_group->name === 'Berdasarkan Skala') {
            $this->tab[0]->total_data = count($this->all_scale);
            $this->scales = $this->questionServices->getListOfScalesWithoutDimension();
        }

        if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
            $this->tab[1]->total_data = count($this->all_scale);
        }
        $this->list_of_scale = $this->all_scale;
        $this->reset('scale_code');
        $this->reset('scale_name');
        $this->reset('scale_definition');
        $this->showScaleModal = false;
        $this->showScaleDimensionModal = true;
        $this->editing_mode = false;
    }

    public function cancelAddScale()
    {
        $this->reset('scale_code');
        $this->reset('scale_name');
        $this->reset('scale_definition');
        $this->showScaleModal = false;
        $this->showScaleDimensionModal = true;
        $this->editing_mode = false;
        $this->scale_code = null;
        $this->scale_name = null;
        $this->scale_definition = null;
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
            $this->show_items_table = true;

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

            $this->isScaleNameIsSame = false;
            $this->showTextValidationMessage = false;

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
            $this->tab = [];
            $this->tabSelected = 'dimensions';


            if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
                $this->show_dimensions = true;
                $this->show_scales = true;
                $this->dimensions = $this->questionServices->getListOfDimension(false);
                $this->all_dimension = $this->dimensionScaleService->getAllDimensionByParams(true);
                $this->all_scale = $this->dimensionScaleService->getAllScaleByParams();
                $this->tab = [
                    (object) [
                        'key' => 'dimensions',
                        'label' => __('Dimensi'),
                        'icon' => 'list-todo-white',
                        'counterColor' => '#DBEAFE',
                        'textCounterColor' => '#1E40AF',
                        'counter' => true,
                        'total_data' => count($this->all_dimension),
                    ],
                    (object) [
                        'key' => 'scales',
                        'label' => __('Skala'),
                        'icon' => 'clipboard-signature',
                        'counter' => true,
                        'counterColor' => '#DBEAFE',
                        'textCounterColor' => '#1E40AF',
                        'total_data' => count($this->all_scale),
                    ],
                ];
            }

            if ($this->selected_item_group->name === 'Berdasarkan Dimensi') {
                $this->show_dimensions = true;
                $this->show_scales = false;
                $this->dimensions = $this->questionServices->getListOfDimension(false, false);
                $this->all_dimension = $this->dimensionScaleService->getAllDimensionByParams(false);
                $this->tab = [
                    (object) [
                        'key' => 'dimensions',
                        'label' => __('Dimensi'),
                        'icon' => 'list-todo-white',
                        'counterColor' => '#DBEAFE',
                        'textCounterColor' => '#1E40AF',
                        'counter' => true,
                        'total_data' => count($this->all_dimension),
                    ],

                ];
            }

            if ($this->selected_item_group->name === 'Berdasarkan Skala') {
                $this->show_dimensions = false;
                $this->show_scales = true;
                $this->scales = $this->questionServices->getListOfScalesWithoutDimension();
                $this->all_scale = $this->dimensionScaleService->getAllScaleByParams();
                $this->tab = [
                    (object) [
                        'key' => 'scales',
                        'label' => __('Skala'),
                        'icon' => 'clipboard-signature',
                        'counter' => true,
                        'counterColor' => '#DBEAFE',
                        'textCounterColor' => '#1E40AF',
                        'total_data' => count($this->all_scale),
                    ],
                ];
                $this->tabSelected = 'scales';
            }

            if ($this->selected_item_group->name === 'Tanpa Dimensi dan Skala') {
                $this->show_dimensions = false;
                $this->show_scales = false;
                $this->latestNumberFromMLPrefix = $this->questionServices->getLatestNumberFromMLLSPrefix('%ML%', 'without-dimension-scale');
                $this->inputs[0]->item_code = $this->generateItemCodeWithoutCategory($this->latestNumberFromMLPrefix);
            }
        }

        if ($selectbox_id === 'scale-option') {
            $this->selected_scale_option = (object) [
                'id' => $option_id,
                'name' => $option_name,
                'type' => 'scale-option',
            ];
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
            $this->latestNumberFromMLPrefix = $this->questionServices->getLatestNumberFromMLLSPrefix('%ML%', 'dimension');
            $this->inputs[$index]->item_code = $this->generateItemCodeWithoutCategory($this->latestNumberFromMLPrefix, $index);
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

        $category_prefix = str_contains($this->selected_category->name, 'Activity') ? 'AM' : 'PM';

        if ($this->selected_category->name === 'Tanpa Kategori') {
            if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
                $this->latestNumberFromMLPrefix = $this->questionServices->getLatestNumberFromMLLSPrefix('%ML%', 'dimension-scale', $code);
            }

            if ($this->selected_item_group->name === 'Berdasarkan Skala') {
                $this->latestNumberFromMLPrefix = $this->questionServices->getLatestNumberFromMLLSPrefix('%ML%', 'scale', $code);
            }

            $this->inputs[$index]->item_code = $this->generateItemCodeWithoutCategory($this->latestNumberFromMLPrefix, $index);
        } else {
            $this->inputs[$index]->item_code = $this->questionServices->getLatestIpsativeActivityPrefix(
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
            'id' => $increment_index,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
            'last_number_prefix' => 0,
            'scale_code' => '',
        ];

        if ($this->selected_category->name === 'Tanpa Kategori' && $this->selected_item_group->name === 'Tanpa Dimensi dan Skala') {
            $this->latestNumberFromMLPrefix = $this->questionServices->getLatestNumberFromMLLSPrefix('%ML%', 'without-dimension-scale');
            $this->inputs[$increment_index]->item_code = $this->generateItemCodeWithoutCategory($this->latestNumberFromMLPrefix, $increment_index);
        }
    }

    public function removeInput($index)
    {
        $target_scale = $this->inputs[$index]->item_code;
        $deleted_scale_code = null;

        if ($target_scale !== '') {
            $exploded_target_scale = explode('_', $target_scale);
            $consistent_prefix = $exploded_target_scale[0];
            preg_match('/[A-Za-z]+/', $exploded_target_scale[1], $deleted_scale_code);
            $deleted_scale_number = intval(substr($exploded_target_scale[1], 1));
        }

        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);

        foreach ($this->inputs as $index => $item) {
            $item->id = $index;

            if ($this->selected_category->name !== 'Tanpa Kategori') {
                $this->selected_dimension[$index] = (object) [
                    'id' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                    'name' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                ];

                $this->selected_scales[$index] = (object) [
                    'id' => $item->scale !== '' ? $item->scale : __('Pilih'),
                    'name' => $item->scale !== '' ? $item->scale : __('Pilih'),
                    'code' => $item->item_code
                ];

                $this->scales[$index] = $this->questionServices->getListOfScales($item->dimension);
                $this->scales = $this->scales[$index];
            }

            if ($this->selected_category->name === 'Tanpa Kategori') {
                if ($this->selected_item_group->name === 'Tanpa Dimensi dan Skala') {
                    $item->item_code = $this->generateItemCodeWithoutCategory($this->latestNumberFromMLPrefix, $index);
                }

                if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala') {
                    $this->selected_dimension[$index] = (object) [
                        'id' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                        'name' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                    ];

                    $this->selected_scales[$index] = (object) [
                        'id' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'name' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'code' => $item->item_code
                    ];

                    $this->scales[$item->id] = $this->questionServices->getListOfScales($item->dimension);
                    $this->scales = $this->scales[$item->id];

                    if ($target_scale !== '') {
                        if ($item->scale_code === $deleted_scale_code[0] && $item->last_number_prefix > $deleted_scale_number) {
                            $item->last_number_prefix -= 1;
                            $item->item_code = $consistent_prefix . '_' . $item->scale_code . $item->last_number_prefix;
                        }
                    }
                }

                if ($this->selected_item_group->name === 'Berdasarkan Dimensi') {
                    $this->selected_dimension[$index] = (object) [
                        'id' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                        'name' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                    ];
                    if ($item->item_code !== '') {
                        $item->item_code = $this->generateItemCodeWithoutCategory($this->latestNumberFromMLPrefix, $index);
                    }
                }

                if ($this->selected_item_group->name === 'Berdasarkan Skala') {
                    $this->selected_scales[$index] = (object) [
                        'id' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'name' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'code' => $item->item_code
                    ];

                    $this->scales[$item->id] = $this->questionServices->getListOfScalesWithoutDimension();
                    $this->scales = $this->scales[$item->id];

                    if ($target_scale !== '') {
                        if ($item->scale_code === $deleted_scale_code[0] && $item->last_number_prefix > $deleted_scale_number) {
                            $item->last_number_prefix -= 1;
                            $item->item_code = $consistent_prefix . '_' . $item->scale_code . $item->last_number_prefix;
                        }
                    }
                }
            }
        }
    }

    public function showPreview()
    {
        $this->show_question_preview = true;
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

        if ($this->most === '' || $this->least === '') {
            $this->showQuestionValidationMessage = true;
            return false;
        }
    }

    public function clearAllValidationMessages()
    {
        $this->showTextValidationMessage = false;
        $this->showQuestionValidationMessage = false;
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
            'most' => trim($this->most, ' '),
            'least' => trim($this->least, ' '),
        ];

        $isUseCategory = $this->selected_category->name !== 'Tanpa Kategori' ? true : false;
        $item_group_description = $this->getItemGroupDescription();

        $categoryType = '';
        if (str_contains($this->selected_category->name, 'AM')) {
            $categoryType = 'AM';
        } else if (str_contains($this->selected_category->name, 'PM')) {
            $categoryType = 'PM';
        } else {
            $categoryType = '';
        }

        $newQuestion = new CreateMostLeast($this->questionType, $this->inputs, $settings, $isUseCategory, $item_group_description, $categoryType, $this->description);
        $this->questionServices->createMostLeastQuestion($newQuestion);
        $this->backToPreviousPage();
    }

    public function backToPreviousPage()
    {
        $this->redirectRoute('question-bank', navigate: true);
    }

    public function render()
    {
        return view('livewire.components.most-least-question');
    }
}
