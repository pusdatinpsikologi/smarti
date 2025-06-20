<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use App\Services\QuestionServices;
use App\Services\DimensionScaleServices;
use App\DTO\Questions\UpdateMostLeast;

new #[Layout('layouts.app')] class extends Component {
    private $questionServices;
    private $dimensionScaleService;

    #[Locked]
    public $questionId;

    #[Locked]
    public $questionCode;

    public $breadcrumbs = [];
    public $question;
    public $updated_at;
    public $updated_by;

    public $inputs = [];
    public $selected_dimension = [];
    public $selected_scales = [];
    public $selected_category;
    public $questionType;

    public $show_dimensions = false;
    public $show_scales = false;
    public $show_dimension_scales_list = false;

    public $dimensions = [];
    public $scales = [];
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

    public $existing_inputs = [];

    public $isDeleteModalOpen = false;
    public $delete_message;
    public $item_group_description = null;

    public function boot(QuestionServices $questionServices)
    {
        $this->questionServices = $questionServices;
        $this->dimensionScaleService = new DimensionScaleServices();
    }

    public function mount($id)
    {
        $this->questionId = $id;

        $this->breadcrumbs = [
            (object) [
                'name' => 'Bank Soal',
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detail Soal',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->question = $this->questionServices->getQuestionById($this->questionId);
        $this->questionCode = $this->question->code;

        $this->updated_at = date_format(new DateTime($this->question->updated_at), 'd/m/y');
        $this->updated_by = $this->question->updated_by;

        $this->getInitializeDataAfterMount();

        $this->delete_message = 'soal dengan kode' . ' ' . $this->questionCode;

        $this->list_of_scale = $this->dimensionScaleService->getAllScaleByParams();
        $this->selected_scale_option = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'scale-option',
        ];
    }

    public function getInitializeDataAfterMount()
    {
        $this->description = $this->question->description;
        $this->most = $this->question->settings->most;
        $this->least = $this->question->settings->least;
        $this->item_group_description = $this->question->choices->item_group;
        $this->show_question_preview = true;

        $this->selected_dimension[] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $this->selected_scales[] = (object) [
            'id' => '',
            'name' => __('Pilih'),
        ];

        $most_least_prefix = explode('_', $this->question->choices->items[0]->item_code)[0];
        $this->latestNumberFromMLPrefix = $most_least_prefix;

        $this->show_dimension_scales_list = true;
        $this->tabSelected = 'dimensions';

        if ($this->item_group_description === 'without-dimension-scale') {
            $this->show_dimension_scales_list = false;
        }

        if ($this->item_group_description === 'dimension-scale') {
            $this->show_dimensions = true;
            $this->show_scales = true;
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

        if ($this->item_group_description === 'scale') {
            $this->show_scales = true;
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

        if ($this->item_group_description === 'dimension') {
            $this->show_dimensions = true;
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

        foreach ($this->question->choices->items as $index => $item) {
            if ($this->question->is_use_category) {
                $this->dimensions[$index] = $this->questionServices->getListOfDimension();
                $this->scales[$index] = $this->questionServices->getListOfScales(
                    $this->getDimensionName($item->item_code),
                );

                $this->selected_dimension[$index] = (object) [
                    'id' => $this->getDimensionName($item->item_code),
                    'name' => $this->getDimensionName($item->item_code),
                ];

                $this->selected_scales[$index] = (object) [
                    'id' => $this->getScaleName($item->item_code),
                    'name' => $this->getScaleName($item->item_code),
                ];

                $this->inputs[$index] = (object) [
                    'id' => $item->id,
                    'dimension' => $this->getDimensionName($item->item_code),
                    'scale' => $this->getScaleName($item->item_code),
                    'item_code' => $item->item_code,
                    'item_name' => $item->text,
                    'disabled' => true,
                ];
            }

            $scale_prefix = explode('_', $item->item_code)[1];
            preg_match('/\d+$/', $scale_prefix, $last_number);
            preg_match('/[A-Za-z]+/', $scale_prefix, $scale_code);

            $scale_code = $scale_code[0];
            $prefix_number = (int) $last_number[0];

            if (! $this->question->is_use_category) {
                if ($this->item_group_description == 'without-dimension-scale') {
                    $this->inputs[$index] = (object) [
                        'id' => $item->id,
                        'dimension' => '',
                        'scale' => '',
                        'item_code' => $item->item_code,
                        'item_name' => $item->text,
                        'disabled' => true,
                    ];
                }

                if ($this->item_group_description == 'dimension-scale') {
                    $this->selected_dimension[$index] = (object) [
                        'id' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                        'name' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                    ];

                    $this->selected_scales[$index] = (object) [
                        'id' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'name' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'code' => $item->item_code,
                    ];

                    $this->inputs[$index] = (object) [
                        'id' => $item->id,
                        'dimension' => $item->dimension,
                        'scale' => $item->scale,
                        'item_code' => $item->item_code,
                        'item_name' => $item->text,
                        'last_number_prefix' => $prefix_number,
                        'scale_code' => $scale_code,
                        'disabled' => true,
                    ];

                    $this->dimensions[$index] = $this->questionServices->getListOfDimension(false);
                    $this->scales[$index] = $this->questionServices->getListOfScales($item->dimension);
                }

                if ($this->item_group_description == 'scale') {
                    $this->selected_scales[$index] = (object) [
                        'id' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'name' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'code' => $item->item_code,
                    ];

                    $this->inputs[$index] = (object) [
                        'id' => $item->id,
                        'dimension' => $item->dimension,
                        'scale' => $item->scale,
                        'item_code' => $item->item_code,
                        'item_name' => $item->text,
                        'last_number_prefix' => $prefix_number,
                        'scale_code' => $scale_code,
                        'disabled' => true,
                    ];

                    $this->scales[$index] = $this->questionServices->getListOfScalesWithoutDimension();
                }

                if ($this->item_group_description == 'dimension') {
                    $this->selected_dimension[$index] = (object) [
                        'id' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                        'name' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                    ];

                    $this->inputs[$index] = (object) [
                        'id' => $item->id,
                        'dimension' => $item->dimension,
                        'scale' => $item->scale,
                        'item_code' => $item->item_code,
                        'item_name' => $item->text,
                        'last_number_prefix' => $prefix_number,
                        'scale_code' => $scale_code,
                        'disabled' => true,
                    ];

                    $this->dimensions[$index] = $this->questionServices->getListOfDimension(false, false);
                }
            }
        }

        $this->existing_inputs = $this->inputs;
    }

    public function openScaleDimensionModal()
    {
        $this->showScaleDimensionModal = true;
    }

    public function closeScaleDimensionModal()
    {
        $this->showScaleDimensionModal = false;
    }

    public function getDimensionName($item_code): string
    {
        if (str_contains($item_code, 'MN') || str_contains($item_code, 'SF')) {
            return 'People-Data';
        }

        if (str_contains($item_code, 'AR') || str_contains($item_code, 'HL')) {
            return 'People-Ideas';
        }

        if (str_contains($item_code, 'BD') || str_contains($item_code, 'DP')) {
            return 'Things-Data';
        }

        if (str_contains($item_code, 'MC') || str_contains($item_code, 'NO')) {
            return 'Things-Ideas';
        }

        if (
            str_contains($item_code, 'BV') ||
            str_contains($item_code, 'CR') ||
            str_contains($item_code, 'MW') ||
            str_contains($item_code, 'PS') ||
            str_contains($item_code, 'QC')
        ) {
            return 'Low Prestige';
        }

        if (
            str_contains($item_code, 'FA') ||
            str_contains($item_code, 'BY') ||
            str_contains($item_code, 'IF') ||
            str_contains($item_code, 'SC') ||
            str_contains($item_code, 'SS')
        ) {
            return 'High Prestige';
        }
    }

    public function getScaleName($item_code)
    {
        switch ($item_code) {
            case str_contains($item_code, 'SF'):
                return 'Social Facilitating';
                break;
            case str_contains($item_code, 'MN'):
                return 'Managing';
                break;
            case str_contains($item_code, 'FA'):
                return 'Financial Analysis';
                break;
            case str_contains($item_code, 'BV'):
                return 'Basic Service';
                break;
            case str_contains($item_code, 'HL'):
                return 'Helping';
                break;
            case str_contains($item_code, 'AR'):
                return 'Artistic';
                break;
            case str_contains($item_code, 'SS'):
                return 'Social Sciences';
                break;
            case str_contains($item_code, 'PS'):
                return 'Personal Service';
                break;
            case str_contains($item_code, 'BD'):
                return 'Business Detail';
                break;
            case str_contains($item_code, 'DP'):
                return 'Data Processing';
                break;
            case str_contains($item_code, 'BY'):
                return 'Business Systems';
                break;
            case str_contains($item_code, 'QC'):
                return 'Quality Control';
                break;
            case str_contains($item_code, 'NO'):
                return 'Nature/Outdoor';
                break;
            case str_contains($item_code, 'MC'):
                return 'Mechanical';
                break;
            case str_contains($item_code, 'SC'):
                return 'Science';
                break;
            case str_contains($item_code, 'CR'):
                return 'Construction/Repair';
                break;
            case str_contains($item_code, 'IF'):
                return 'Influence';
                break;
            case str_contains($item_code, 'MW'):
                return 'Manual Work';
                break;
        }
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
        $index = (int) $index;
        $latest_prefix = null;

        if ($this->item_group_description === 'without-dimension-scale') {
            $latest_prefix = $latestNumberFromMLPrefix . '_' . 'NON' . $index + 1;
        }

        if ($this->item_group_description === 'dimension') {
            $latest_prefix = $latestNumberFromMLPrefix . '_' . 'DM' . $index + 1;
        }

        if ($this->item_group_description === 'scale' || $this->item_group_description === 'dimension-scale') {
            $counter = $this->setCounter($this->selected_scales[$index]->code);
            $this->inputs[$index]->scale_code = $this->selected_scales[$index]->code;
            $this->inputs[$index]->last_number_prefix = $counter;

            $latest_prefix = $latestNumberFromMLPrefix . '_' . $this->selected_scales[$index]->code . $counter;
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

        $scale_ids = array_map(fn ($scale) => $scale->id, $this->scale_options);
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
        $is_use_category = ! $this->question->is_use_category ? false : true;

        if (! $this->editing_mode) {
            $this->dimensionScaleService->addNewDimension($dimension_name, $this->scale_options, $is_use_category);
            foreach ($this->inputs as $index => $item) {
                if ($this->item_group_description === 'dimension-scale') {
                    $this->dimensions[$index] = $this->questionServices->getListOfDimension(false);
                }

                if ($this->item_group_description === 'dimension') {
                    $this->dimensions[$index] = $this->questionServices->getListOfDimension(false, false);
                }
            }

            $this->dispatch(
                'show-toast-success',
                title: __('Dimensi'),
                description: __('Dimensi baru berhasil ditambahkan'),
            );
        }

        if ($this->editing_mode) {
            $this->dimensionScaleService->editDimension($this->dimension_id, $dimension_name, $this->scale_options);
            $this->dispatch('show-toast-success', title: __('Dimensi'), description: __('Dimensi berhasil diubah'));
        }

        if ($this->item_group_description === 'dimension-scale') {
            $this->all_dimension = $this->dimensionScaleService->getAllDimensionByParams(true);
            $this->dimensions[$index] = $this->questionServices->getListOfDimension(false);
            $this->tab[0]->total_data = count($this->all_dimension);
        }

        if ($this->item_group_description === 'dimension') {
            $this->all_dimension = $this->dimensionScaleService->getAllDimensionByParams();
            $this->dimensions[$index] = $this->questionServices->getListOfDimension(false, false);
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
        $is_use_category = ! $this->question->is_use_category ? false : true;

        if (! $this->editing_mode) {
            $this->dimensionScaleService->addNewScale(
                $scale_name,
                $is_use_category,
                $this->scale_code,
                $this->scale_definition,
            );

            foreach ($this->inputs as $index => $item) {
                if ($this->item_group_description === 'dimension-scale') {
                    $this->scales[$index] = $this->questionServices->getListOfScales($item->dimension);
                }

                if ($this->item_group_description === 'scale') {
                    $this->scales[$index] = $this->questionServices->getListOfScalesWithoutDimension();
                }
            }

            $this->dispatch('show-toast-success', title: __('Skala'), description: __('Skala berhasil ditambahkan'));
        }

        if ($this->editing_mode) {
            $this->dimensionScaleService->editScale(
                $this->scale_id,
                $scale_name,
                $this->scale_code,
                $this->scale_definition,
            );
            $this->dispatch('show-toast-success', title: __('Skala'), description: __('Skala berhasil diubah'));
        }

        $this->all_scale = $this->dimensionScaleService->getAllScaleByParams();
        if ($this->question->choices->item_group === 'scale') {
            $this->tab[0]->total_data = count($this->all_scale);
        }

        if ($this->question->choices->item_group === 'dimension-scale') {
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

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'scale-option') {
            $this->selected_scale_option = (object) [
                'id' => $option_id,
                'name' => $option_name,
                'type' => 'scale-option',
            ];
        }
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

        if (! $this->question->is_use_category && $this->question->choices->item_group === 'dimension') {
            $this->inputs[$index]->item_code = $this->generateItemCodeWithoutCategory(
                $this->latestNumberFromMLPrefix,
                $index,
            );
        }
    }

    public function selectScales($index, string $name, string $code)
    {
        $this->selected_scales[$index] = (object) [
            'id' => $name,
            'name' => $name,
            'code' => $code,
        ];
        $this->inputs[$index]->scale = $name;
        $this->inputs[$index]->item_code = $code;

        if (! $this->question->is_use_category) {
            $this->inputs[$index]->item_code = $this->generateItemCodeWithoutCategory(
                $this->latestNumberFromMLPrefix,
                $index,
            );
        } else {
            $scale_name_equal_with_existing_scale = array_values(
                array_filter($this->existing_inputs, function ($item) use ($name) {
                    return $item->scale === $name;
                }),
            );

            if (! empty($scale_name_equal_with_existing_scale)) {
                $prefix_existing_scale = substr($scale_name_equal_with_existing_scale[0]->item_code, 0, 2);

                if (str_contains($this->question->category_type, $prefix_existing_scale)) {
                    $this->inputs[$index]->item_code = $scale_name_equal_with_existing_scale[0]->item_code;
                }

                if (! str_contains($this->question->category_type, $prefix_existing_scale)) {
                    $category_prefix = str_contains($this->question->category_type, 'Activity') ? 'AM' : 'PM';
                    $this->inputs[$index]->item_code = $this->questionServices->getLatestIpsativeActivityPrefix(
                        $category_prefix,
                        $this->getScaleAbbrevations($this->selected_scales[$index]->name),
                    );
                }
            }

            if (empty($scale_name_equal_with_existing_scale)) {
                $category_prefix = str_contains($this->question->category_type, 'Activity') ? 'AM' : 'PM';
                $this->inputs[$index]->item_code = $this->questionServices->getLatestIpsativeActivityPrefix(
                    $category_prefix,
                    $this->getScaleAbbrevations($this->selected_scales[$index]->name),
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
            'name' => 'Pilih',
        ];

        $this->selected_scales[$increment_index] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->inputs[$increment_index] = (object) [
            'id' => $increment_index,
            'dimension' => '',
            'scale' => '',
            'item_code' => '',
            'item_name' => '',
            'last_number_prefix' => 0,
            'scale_code' => '',
            'disabled' => false,
        ];

        if ($this->question->choices->item_group === 'without-dimension-scale') {
            $this->inputs[$increment_index]->item_code = $this->generateItemCodeWithoutCategory(
                $this->latestNumberFromMLPrefix,
                $increment_index,
            );
        }

        if ($this->question->choices->item_group === 'dimension-scale') {
            if (! $this->question->is_use_category) {
                $this->dimensions[$increment_index] = $this->questionServices->getListOfDimension(false);
            } else {
                $this->dimensions[$increment_index] = $this->questionServices->getListOfDimension();
            }
            $this->scales[$increment_index] = [];
        }

        if ($this->question->choices->item_group === 'scale') {
            $this->scales[$increment_index] = $this->questionServices->getListOfScalesWithoutDimension();
        }

        if ($this->question->choices->item_group === 'dimension') {
            if (! $this->question->is_use_category) {
                $this->dimensions[$increment_index] = $this->questionServices->getListOfDimension(false, false);
            } else {
                $this->dimensions[$increment_index] = $this->questionServices->getListOfDimension(true, false);
            }
        }
    }

    public function removeInput($index)
    {
        $target_scale = $this->inputs[$index]->item_code;
        $deleted_scale_code = null;

        if ($target_scale !== '') {
            $exploded_target_scale = explode('_', $target_scale);
            $constistent_prefix = $exploded_target_scale[0];
            preg_match('/[A-Za-z]+/', $exploded_target_scale[1], $deleted_scale_code);
            $deleted_scale_number = intval(substr($exploded_target_scale[1], 1));
        }

        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);

        foreach ($this->inputs as $index => $item) {
            $item->id = $index;

            if ($this->question->is_use_category) {
                $this->selected_dimension[$index] = (object) [
                    'id' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                    'name' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                ];

                $this->selected_scales[$index] = (object) [
                    'id' => $item->scale !== '' ? $item->scale : __('Pilih'),
                    'name' => $item->scale !== '' ? $item->scale : __('Pilih'),
                    'code' => $item->item_code,
                ];

                $this->scales[$index] = $this->questionServices->getListOfScales($item->dimension);
            }

            if (! $this->question->is_use_category) {
                if ($this->item_group_description === 'without-dimension-scale') {
                    $item->item_code = $this->generateItemCodeWithoutCategory($this->latestNumberFromMLPrefix, $index);
                }

                if ($this->item_group_description === 'dimension-scale') {
                    $this->selected_dimension[$index] = (object) [
                        'id' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                        'name' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                    ];

                    $this->selected_scales[$index] = (object) [
                        'id' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'name' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'code' => $item->item_code,
                    ];

                    $this->scales[$index] = $this->questionServices->getListOfScales($item->dimension);

                    if ($target_scale !== '') {
                        if (
                            $item->scale_code === $deleted_scale_code[0] &&
                            $item->last_number_prefix > $deleted_scale_number
                        ) {
                            $item->last_number_prefix -= 1;
                            $item->item_code =
                                $constistent_prefix . '_' . $item->scale_code . $item->last_number_prefix;
                        }
                    }
                }

                if ($this->item_group_description === 'dimension') {
                    $this->selected_dimension[$index] = (object) [
                        'id' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                        'name' => $item->dimension !== '' ? $item->dimension : __('Pilih'),
                    ];
                    $item->item_code = $this->generateItemCodeWithoutCategory($this->latestNumberFromMLPrefix, $index);
                }

                if ($this->item_group_description === 'scale') {
                    $this->selected_scales[$index] = (object) [
                        'id' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'name' => $item->scale !== '' ? $item->scale : __('Pilih'),
                        'code' => $item->item_code,
                    ];

                    $this->scales[$index] = $this->questionServices->getListOfScalesWithoutDimension($item->dimension);

                    if ($target_scale !== '') {
                        if (
                            $item->scale_code === $deleted_scale_code[0] &&
                            $item->last_number_prefix > $deleted_scale_number
                        ) {
                            $item->last_number_prefix -= 1;
                            $item->item_code =
                                $constistent_prefix . '_' . $item->scale_code . $item->last_number_prefix;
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
        $scales = array_map(fn ($item) => $item->scale, $inputs);
        $item_code = array_map(fn ($item) => $item->item_code, $inputs);

        if (count($scales) !== count(array_unique($scales)) && count($item_code) !== count(array_unique($item_code))) {
            $this->isScaleNameIsSame = true;
            return true;
        }
        return false;
    }

    public function checkIfAllInputValid()
    {
        foreach ($this->inputs as $input) {
            if ($this->item_group_description === 'dimension-scale' || $this->question->is_use_category) {
                if (
                    $input->dimension === '' ||
                    $input->scale === '' ||
                    ($input->item_name === '' || $input->item_name === '<p></p>')
                ) {
                    $this->showTextValidationMessage = true;
                    return false;
                }
            }

            if ($this->item_group_description === 'scale') {
                if ($input->scale === '' || ($input->item_name === '' || $input->item_name === '<p></p>')) {
                    $this->showTextValidationMessage = true;
                    return false;
                }
            }

            if ($this->item_group_description === 'dimension') {
                if ($input->dimension === '' || ($input->item_name === '' || $input->item_name === '<p></p>')) {
                    $this->showTextValidationMessage = true;
                    return false;
                }
            }

            if ($this->item_group_description === 'without-dimension-scale') {
                if ($input->item_name === '' || $input->item_name === '<p></p>') {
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

    public function save()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

        if ($this->question->is_use_category) {
            if ($this->checkScaleNameIsSame($this->inputs)) {
                return;
            }
        }

        $this->clearAllValidationMessages();

        $settings[] = (object) [
            'most' => trim($this->most, ' '),
            'least' => trim($this->least, ' '),
        ];

        $newQuestion = new UpdateMostLeast(
            $this->questionId,
            $this->inputs,
            $settings,
            $this->question->choices->item_group,
            $this->description,
        );
        $this->questionServices->updateMostLeastQuestion($newQuestion);
        $this->backToPreviousPage();
    }

    public function showDeleteModal()
    {
        $this->isDeleteModalOpen = true;
    }

    #[On('delete')]
    public function deleteQuestion($title, $data, $close)
    {
        if (! $close) {
            $this->questionServices->deleteQuestionById($data);
            $this->redirectRoute('question-bank', navigate: true);
        }
        $this->isDeleteModalOpen = false;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('question/{id}/detail', $this->questionId, navigate: true);
    }
}; ?>

<div class="w-full gap-5 overflow-y-auto pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    <div class="flex flex-col gap-[30px]">
        <div class="flex flex-col gap-[10px]">
            <h2 class="mt-[10px] flex items-center gap-x-4 font-quicksand text-3xl font-bold">
                {{ __('Kode Soal') }} : {{ $this->questionCode }}
                <x-badge
                    name="{{__('Most-Least')}}"
                    class="border-badge-outline-blue bg-[#DBEAFE] px-3 py-2 font-inter text-xs font-medium text-blue-ui"
                />
            </h2>

            <p class="text-sm text-secondary-gray">
                <span>{{ __('Update Terakhir') }} :</span>
                <span class="font-bold">{{ $this->updated_by }} - {{ $this->updated_at }}</span>
            </p>
        </div>

        <div class="flex w-full flex-col gap-4">
            <x-toast-success />

            <div>
                <x-forms.input-label :value="__('Pertanyaan')" class="mb-2 font-semibold" />
                <x-tiptap-editor
                    class="w-full"
                    wire:model="description"
                    isShowAttachment="$isShowAttachment"
                    :isShowButtonStrike="false"
                    :isShowButtonLink="false"
                    :isShowButtonOrderedList="false"
                    :isShowButtonAlignment="false"
                />
            </div>

            <div class="flex w-full flex-col gap-2">
                <div class="pr-12 text-right" wire:show="show_dimension_scales_list" wire:cloak>
                    <span
                        class="transition-300 cursor-pointer text-sm text-blue-ui hover:font-semibold"
                        wire:click="openScaleDimensionModal"
                    >
                        @if ($this->question->category_type === null)
                            @if ($this->item_group_description === 'dimension-scale')
                                {{ __('Daftar Dimensi dan Skala') }}
                            @elseif ($this->item_group_description === 'dimension')
                                {{ __('Daftar Dimensi') }}
                            @elseif ($this->item_group_description === 'scale')
                                {{ __('Daftar Skala') }}
                            @endif
                        @endif
                    </span>
                </div>
                @foreach ($inputs as $index => $input)
                    <div class="flex gap-2">
                        <div
                            class="mb-2 flex flex-1 flex-col gap-4 rounded-lg border border-light-blue bg-[#D9ECFB] p-[30px]"
                            wire:key="{{ $index }}"
                        >
                            <div class="flex gap-4">
                                @if ($this->show_dimensions)
                                    <div class="flex-1">
                                        <span class="text-sm">{{ __('Dimensi') }}</span>
                                        <div x-data="{ isSelectBoxOpen: false }">
                                            <div
                                                x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                                @class([
                                                    'relative flex h-[47px] w-full cursor-pointer items-center justify-between gap-2 rounded-lg border px-4 text-sm font-medium text-secondary-gray',
                                                    $inputs[$index]->disabled ? 'pointer-events-none bg-medium-gray' : 'cursor-pointer bg-white',
                                                ])
                                            >
                                                <p>{{ $selected_dimension[$index]->name }}</p>

                                                <ul
                                                    wire:key="dimensions-{{ $index }}"
                                                    class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                                    x-show="isSelectBoxOpen"
                                                >
                                                    @foreach ($dimensions[$index] as $item)
                                                        <li
                                                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                                            wire:click="selectDimension('{{ $index }}', '{{ $item->name }}')"
                                                        >
                                                            {{ $item->name }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                <x-icon-chevrons-up-down class="h-4 w-4" />
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if ($this->show_scales)
                                    <div class="flex-1">
                                        <span class="text-sm">{{ __('Skala') }}</span>
                                        <div x-data="{ isSelectBoxOpen: false }">
                                            <div
                                                x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                                @class([
                                                    'relative flex h-[47px] w-full cursor-pointer items-center justify-between gap-2 rounded-lg border px-4 text-sm font-medium text-secondary-gray',
                                                    $inputs[$index]->disabled ? 'pointer-events-none bg-medium-gray' : 'cursor-pointer bg-white',
                                                ])
                                            >
                                                <p>{{ $selected_scales[$index]->name }}</p>

                                                <ul
                                                    wire:key="scales-{{ $index }}"
                                                    class="medium-scrollbar absolute left-0 top-[45px] z-40 flex max-h-[250px] min-h-fit w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                                    x-show="isSelectBoxOpen"
                                                >
                                                    @foreach ($scales[$index] as $item)
                                                        <li
                                                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                                            wire:click="selectScales('{{ $index }}', '{{ $item->name }}', '{{ $item->code }}')"
                                                        >
                                                            {{ $item->name }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                                <x-icon-chevrons-up-down class="h-4 w-4" />
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="flex-1">
                                    <span class="text-sm">{{ __('Kode Item') }}</span>
                                    <input
                                        type="text"
                                        disabled
                                        wire:model.defer="inputs.{{ $index }}.item_code"
                                        class="h-[47px] w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                                    />
                                </div>
                            </div>

                            <div class="flex flex-1 gap-2">
                                <div class="flex-1">
                                    <span class="text-sm">Item</span>
                                    <x-tiptap-editor
                                        class="w-full"
                                        wire:model="inputs.{{ $index }}.item_name"
                                        isShowAttachment="$isShowAttachment"
                                        :isShowButtonStrike="false"
                                        :isShowButtonLink="false"
                                        :isShowButtonOrderedList="false"
                                        :isShowButtonAlignment="false"
                                    />
                                </div>
                            </div>
                        </div>

                        @if ($index === count($inputs) - 1)
                            <x-buttons.primary-button
                                wire:click="addInput({{$index}})"
                                class="border-none bg-transparent"
                                type="button"
                            >
                                <x-icon-plus class="h-7 w-7 text-gray-700" />
                            </x-buttons.primary-button>
                        @else
                            <x-buttons.primary-button
                                type="button"
                                wire:click.prevent="removeInput({{ $index }})"
                                class="border-none bg-transparent"
                            >
                                <x-icon-trash-2 class="h-7 w-7 text-solid-red" />
                            </x-buttons.primary-button>
                        @endif
                    </div>
                @endforeach

                <p
                    class="space-y-1 text-sm text-red-600 dark:text-red-400"
                    wire:show="showTextValidationMessage"
                    wire:cloak
                >
                    {{ __('Silahkan isi bidang yang masih kosong') }}
                </p>
            </div>

            <p class="space-y-1 text-sm text-red-600 dark:text-red-400" wire:show="isScaleNameIsSame" wire:cloak>
                {{ __('Terdapat Skala yang sama, silahkan isi dengan Skala yang berbeda') }}
            </p>
        </div>

        <div class="mt-2">
            <p class="text-base font-medium text-gray-700">{{ __('Deskripsikan Pilihan Most Least') }}</p>
            <hr class="my-5" />
            <div class="mb-3 flex flex-1 gap-4">
                <div class="flex-1">
                    <x-forms.input-label for="most" :value="__('Most')" class="font-semibold" />
                    <x-forms.text-input
                        id="most"
                        class="mt-1 w-full"
                        type="text"
                        name="most"
                        autocomplete="off"
                        wire:model="most"
                    />
                </div>
                <div class="flex-1">
                    <x-forms.input-label for="least" :value="__('Least')" class="font-semibold" />
                    <x-forms.text-input
                        id="least"
                        class="mt-1 w-full"
                        type="text"
                        name="least"
                        autocomplete="off"
                        wire:model="least"
                    />
                </div>
            </div>

            <p
                class="space-y-1 text-sm text-red-600 dark:text-red-400"
                wire:show="showQuestionValidationMessage"
                wire:cloak
            >
                {{ __('Silahkan isi Pernyataan Most dan Least') }}
            </p>
        </div>

        <div class="mt-10 text-center">
            <span
                wire:click="showPreview"
                class="transition-300 cursor-pointer font-semibold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
            >
                {{ $this->show_question_preview ? __('Pratinjau Ulang Soal') : __('Pratinjau Soal') }}
            </span>
        </div>

        <div class="space-y-5 rounded-lg border border-light-blue p-5" wire:show="show_question_preview">
            <h6 class="w-full text-right text-sm">
                <span class="inline-block w-1/5 text-center">{!! $this->most !!}</span>
                <span class="inline-block w-1/5 text-center">{!! $this->least !!}</span>
            </h6>

            @foreach ($this->inputs as $key => $input)
                <li
                    class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-sm text-gray-800"
                >
                    <div class="col-span-3 bg-white px-5 py-2.5">
                        {!! $input->item_name !!}
                    </div>

                    <label
                        for="__{{ $input->id }}"
                        class="col-span-1 grid cursor-pointer place-items-center bg-blue-100 has-[:disabled]:cursor-not-allowed"
                    >
                        <input
                            id="__{{ $input->id }}"
                            name="most"
                            type="radio"
                            value="{{ $input->item_code }}"
                            disabled
                        />
                    </label>
                    <label
                        for="{{ $input->id }}__"
                        class="col-span-1 grid cursor-pointer place-items-center bg-red-100 has-[:disabled]:cursor-not-allowed"
                    >
                        <input
                            id="{{ $input->id }}__"
                            name="least"
                            type="radio"
                            disabled
                            value="{{ $input->item_code }}"
                        />
                    </label>
                </li>
            @endforeach
        </div>

        <div class="flex gap-2">
            <hr class="my-2" />
            <x-buttons.primary-button
                wire:click="save"
                class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] text-white hover:bg-slightly-dark-blue-ui"
                wire:loading.attr="disabled"
            >
                {{ __('Simpan Soal') }}
            </x-buttons.primary-button>

            <x-buttons.primary-button
                class="transition-300 h-fit border-none px-4 py-[14px] text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                wire:click="backToPreviousPage"
            >
                {{ __('Batal') }}
            </x-buttons.primary-button>
        </div>

        <hr class="mb-2" />
        <div class="mx-auto my-4">
            <x-buttons.primary-button
                type="button"
                wire:click="showDeleteModal"
                class="transition-300 flex h-fit items-center gap-x-[10px] rounded-lg border border-none bg-[#E9F5FF] bg-transparent px-3 py-3 text-[15px] text-medium-red hover:bg-red-200"
            >
                <x-icon-trash-2 class="h-6 w-6" />
                <span class="text-[15px] font-semibold">{{ __('Hapus Soal') }}</span>
            </x-buttons.primary-button>
        </div>
    </div>

    @if ($this->isDeleteModalOpen)
        <livewire:components.delete-modal :title="'Soal'" :message="$this->delete_message" :data="$this->questionId" />
    @endif

    {{-- ================= DIMENSION && SCALE MODAL ================= --}}
    @if ($this->showScaleDimensionModal)
        <div class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center bg-black/40">
            <div
                class="thin-scrollbar flex h-[70%] w-[70%] flex-col gap-8 overflow-y-auto rounded-[20px] bg-soft-blue-ui px-8 pt-2"
            >
                <div class="relative">
                    <div class="transition-300 absolute right-0 cursor-pointer rounded-full p-2 hover:bg-gray-200">
                        <x-icon-x class="h-5 w-5" wire:click="closeScaleDimensionModal" />
                    </div>
                </div>
                <div class="flex w-full items-end justify-center">
                    <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
                </div>

                <div class="flex flex-col gap-4 px-8">
                    <div class="flex justify-end">
                        <x-buttons.primary-button
                            class="transition-300 shrink-0 rounded-lg bg-blue-ui px-4 py-2 text-sm font-medium text-white hover:bg-slightly-dark-blue-ui"
                            wire:click="redirectToOperationModal"
                        >
                            {{ $this->tabSelected === 'dimensions' ? __('Tambah Dimensi') : __('Tambah Skala') }}
                        </x-buttons.primary-button>
                    </div>

                    @if ($this->tabSelected === 'dimensions' && ($this->item_group_description === 'dimension' || $this->item_group_description === 'dimension-scale'))
                        <div class="flex h-full flex-col gap-[15px]">
                            @foreach ($this->all_dimension as $index => $dimension)
                                <div
                                    class="h-fit w-full rounded-xl border"
                                    wire:key="{{ $dimension->id }}"
                                    x-data="{ isCollapsed: false }"
                                >
                                    <div
                                        class="flex h-[74px] w-full overflow-hidden rounded-xl border bg-white shadow-sm"
                                    >
                                        <div
                                            class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#FFD503]"
                                        >
                                            <x-icon-puzzle class="h-6 w-6" />
                                        </div>
                                        <div
                                            class="flex h-full w-full items-center justify-between p-5 hover:bg-[#FFFEF7]"
                                        >
                                            <div class="flex gap-3">
                                                <p class="flex-1 text-sm font-semibold text-[#1F2937]">
                                                    {{ $dimension->name }}
                                                </p>
                                                <x-icon-pencil-line
                                                    class="my-auto h-5 w-5 cursor-pointer text-[#1F2937]"
                                                    wire:click="openEditDimensionModal('{{ $dimension->id }}')"
                                                />
                                            </div>

                                            @if ($this->item_group_description === 'dimension-scale')
                                                <div class="flex items-center">
                                                    <x-icon-list-line class="mr-2" />
                                                    <p class="mr-10 text-sm">
                                                        {{ $dimension->total_scales }} {{ __('Skala') }}
                                                    </p>
                                                    <div
                                                        x-on:click="isCollapsed = ! isCollapsed"
                                                        class="transition-transform duration-500 ease-in-out"
                                                        :class="isCollapsed ?'rotate-90 ' : 'rotate-0'"
                                                    >
                                                        <x-icon-chevron-right
                                                            height="17"
                                                            class="h-[35px] w-[35px] cursor-pointer text-[#1F2937]"
                                                        />
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    @if ($this->item_group_description === 'dimension-scale')
                                        <div
                                            class="max-h-[500px] w-full rounded-xl bg-white p-[30px]"
                                            x-show="isCollapsed"
                                            wire:key="{{ $dimension->id }}"
                                        >
                                            <div
                                                class="h-fit w-full rounded-xl border border-light-blue bg-[#D9ECFB] p-8"
                                            >
                                                @if (count($dimension->scales) > 0)
                                                    @foreach ($dimension->scales as $scale)
                                                        <div
                                                            class="flex h-[46px] w-full items-center gap-x-5"
                                                            wire:key="{{ $scale->id }}"
                                                        >
                                                            <div class="relative flex h-full flex-1 items-center">
                                                                <p class="text-sm font-medium text-secondary-gray">
                                                                    {{ $scale->name }}
                                                                </p>
                                                                <div
                                                                    class="absolute bottom-0 h-[1px] w-full bg-light-blue"
                                                                ></div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif

                                                @if (count($dimension->scales) === 0)
                                                    <p class="text-center text-sm font-medium text-secondary-gray">
                                                        {{ __('Tidak ada Skala') }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($this->tabSelected === 'scales' && ($this->item_group_description === 'scale' || $this->item_group_description === 'dimension-scale'))
                        <div class="flex h-full flex-col gap-[15px]">
                            @foreach ($this->all_scale as $index => $scale)
                                <div
                                    class="h-fit w-full rounded-xl border"
                                    wire:key="{{ $scale->id }}"
                                    x-data="{ isCollapsed: false }"
                                >
                                    <div
                                        class="flex h-[74px] w-full overflow-hidden rounded-xl border bg-white shadow-sm"
                                    >
                                        <div
                                            class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#FFD503]"
                                        >
                                            <x-icon-puzzle class="h-6 w-6" />
                                        </div>
                                        <div
                                            class="flex h-full w-full items-center justify-between p-5 hover:bg-[#FFFEF7]"
                                        >
                                            <div class="flex gap-3">
                                                <p class="flex-1 text-sm font-semibold text-[#1F2937]">
                                                    {{ $scale->name }}
                                                </p>
                                                <x-icon-pencil-line
                                                    class="my-auto h-5 w-5 cursor-pointer text-[#1F2937]"
                                                    wire:click="openEditScaleModal('{{ $scale->id }}')"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- ================= DIMENSION MODAL ================= --}}
    <div
        wire:show="showDimensionModal"
        wire:cloak
        class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center bg-black/40"
    >
        <div class="w-full max-w-lg space-y-8 rounded-[20px] bg-white px-10 pb-4 pt-10 shadow">
            <div class="flex-1">
                <x-forms.input-label for="dimension_name" :value="__('Nama Dimensi')" class="font-semibold" />
                <x-forms.text-input
                    id="dimension_name"
                    class="mt-1 w-full"
                    type="text"
                    name="dimension_name"
                    autocomplete="off"
                    wire:model.live="dimension_name"
                />
                <x-forms.input-error class="mt-2" :messages="$errors->get('dimension_name')" />
            </div>

            @if ($this->item_group_description === 'dimension-scale')
                <div class="flex flex-1 flex-col gap-y-1">
                    <x-forms.input-label :value="__('Daftar Skala (Opsional)')" class="font-semibold" />
                    <div class="h-fit w-full rounded-xl border border-light-blue bg-[#D9ECFB] px-[30px] pt-[15px]">
                        @foreach ($this->scale_options as $index => $scale)
                            <div class="flex h-[46px] w-full items-center gap-x-5" wire:key="{{ $scale->id }}">
                                <div class="relative flex h-full flex-1 items-center">
                                    <p class="text-[15px] text-sm font-medium text-secondary-gray">
                                        {{ $scale->name }}
                                    </p>
                                    <div class="absolute bottom-0 h-[1px] w-full bg-light-blue"></div>
                                </div>
                                <div
                                    class="cursor-pointer rounded-full border-solid-red p-2 hover:border hover:bg-soft-red"
                                    wire:click="removeScaleOption({{ $index }})"
                                >
                                    <x-icon-trash-2 class="text-solid-red" />
                                </div>
                            </div>
                        @endforeach

                        <div class="mb-[30px] mt-[15px] flex h-[46px] w-full items-center gap-x-5">
                            <div class="flex-1" x-data="{ isDropdownOpen: false }">
                                <livewire:components.selectbox
                                    :data_source="$list_of_scale"
                                    :selected_option="$selected_scale_option->name"
                                />
                            </div>
                            <x-icon-plus
                                class="{{ $this->selected_scale_option->name === 'Pilih' ? 'cursor-not-allowed' : 'cursor-pointer' }} h-5 w-5 text-[#14B8A6]"
                                wire:click="addScaleOption"
                            />
                        </div>
                    </div>
                </div>
            @endif

            <div class="space-y-3">
                <x-buttons.primary-button
                    type="button"
                    class="transition-300 w-full rounded-lg bg-blue-ui py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    wire:click="saveDimension"
                >
                    {{ __('Simpan') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit w-full border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancelAddDimension"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>

    {{-- ================= SCALE MODAL ================= --}}
    <div
        wire:show="showScaleModal"
        wire:cloak
        class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center bg-black/40"
    >
        <div class="w-full max-w-lg space-y-8 rounded-[20px] bg-white px-10 pb-4 pt-10 shadow">
            <div class="flex-1">
                <x-forms.input-label for="scale_code" :value="__('Kode Skala')" class="font-semibold" />
                <x-forms.text-input
                    id="scale_code"
                    class="mt-1 w-full"
                    type="text"
                    name="scale_code"
                    autocomplete="off"
                    wire:model.live="scale_code"
                    oninput="this.value = this.value.toUpperCase()"
                />
                <x-forms.input-error class="mt-2" :messages="$errors->get('scale_code')" />
            </div>

            <div class="flex-1">
                <x-forms.input-label for="scale_name" :value="__('Nama Skala')" class="font-semibold" />
                <x-forms.text-input
                    id="scale_name"
                    class="mt-1 w-full"
                    type="text"
                    name="scale_name"
                    autocomplete="off"
                    wire:model.live="scale_name"
                />
                <x-forms.input-error class="mt-2" :messages="$errors->get('scale_name')" />
            </div>

            <div class="flex-1">
                <x-forms.input-label
                    for="scale_definition"
                    :value="__('Definisi Skala (Opsional)')"
                    class="font-semibold"
                />
                <x-forms.text-area
                    id="scale_definition"
                    class="mt-1 w-full"
                    type="text"
                    placeholder=""
                    name="scale_definition"
                    autocomplete="off"
                    wire:model.live="scale_definition"
                />
            </div>

            <div class="space-y-3">
                <x-buttons.primary-button
                    type="button"
                    class="transition-300 w-full rounded-lg bg-blue-ui py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    wire:click="saveScale"
                >
                    {{ __('Simpan') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit w-full border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancelAddScale"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>
</div>
