<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Validate;
use Livewire\Attributes\On;
use App\Services\QuestionServices;
use App\DTO\Questions\UpdateLikertScale;

new #[Layout('layouts.app')] class extends Component {
    private $questionServices;

    #[Locked]
    public $questionId;

    #[Locked]
    public $questionCode;

    public $breadcrumbs = [];
    public $question;
    public $updated_at;
    public $updated_by;

    public $likert_scale_settings;
    public $inputs = [];
    public $uniqueId = 0;
    public $selected_dimension = [];
    public $selected_scales = [];
    public $selected_category;
    public $questionType;

    public $attachment;
    public $isShowAttachment = false;

    public $show_dimensions = false;
    public $show_scales = false;
    public $show_dimension_scales_list = false;

    public $show_scale_description = false;
    public $show_scale_inputs = false;
    public $scale_on_table = false;
    public $scale_on_row = false;

    public $level = [];
    public $minimum_scales = [];
    public $maximum_scales = [];

    public $selected_level;
    public $selected_minimum_scale;
    public $selected_maximum_scale;

    public $dimensions = [];
    public $scales = [];
    public $isScaleNameIsSame;
    public $existing_settings = [];
    public $existing_inputs = [];

    public $showTextValidationMessage;
    public $showLevelValidationMessage;
    public $showMinimumScaleValidationMessage;
    public $showMaximumScaleValidationMessage;
    public $showScaleDescriptionValidationMessage;

    public $showModalScaleDescription = false;

    public $isDeleteModalOpen = false;
    public $delete_message;

    public array $levels = [];
    public array $scale_descriptions = [];
    public array $existing_scale_descriptions = [];

    public function boot(QuestionServices $questionServices)
    {
        $this->questionServices = $questionServices;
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
        ];

        $this->minimum_scales = [
            (object) [
                'id' => 1,
                'name' => '1',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 2,
                'name' => '2',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 3,
                'name' => '3',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 4,
                'name' => '4',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 5,
                'name' => '5',
                'type' => 'minimum-scale',
            ],
            (object) [
                'id' => 6,
                'name' => '6',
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
        ];

        $this->delete_message = 'soal dengan kode' . ' ' . $this->questionCode;
    }

    public function getInitializeDataAfterMount()
    {
        $this->item_group_description = $this->question->choices->item_group;
        $this->likert_scale_settings = $this->question->likert_scale_settings[0];
        $this->show_scale_description = true;
        $this->show_scale_inputs = true;
        $this->scale_on_table = $this->likert_scale_settings->scale_on_table;
        $this->scale_on_row = $this->likert_scale_settings->scale_on_row;

        $this->selected_level = (object) [
            'id' => $this->likert_scale_settings->level,
            'name' => $this->likert_scale_settings->level,
            'type' => 'level',
        ];

        foreach ($this->likert_scale_settings->level_description as $index => $level) {
            $this->levels[$index] = ['name' => $level['name']];
        }

        $this->selected_minimum_scale = (object) [
            'id' => $this->likert_scale_settings->minimum_scale,
            'name' => $this->likert_scale_settings->minimum_scale,
            'type' => 'minimum-scale',
        ];

        $this->selected_maximum_scale = (object) [
            'id' => $this->likert_scale_settings->maximum_scale,
            'name' => $this->likert_scale_settings->maximum_scale,
            'type' => 'maximum-scale',
        ];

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
                    ];

                    $this->dimensions[$index] = $this->questionServices->getListOfDimension(false, false);
                }
            }
        }

        foreach ($this->likert_scale_settings->scale_description as $index => $item) {
            $this->scale_descriptions[$index] = ['name' => $item['name']];
        }

        $this->existing_inputs = $this->inputs;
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
            'name' => 'Pilih',
        ];

        $this->selected_scales[] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'level') {
            $this->selected_level = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'minimum-scale') {
            $this->selected_minimum_scale = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->selected_maximum_scale = (object) [
                'id' => '',
                'name' => 'Pilih',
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
            ];

            $filtered_maximum_scales = array_filter($this->maximum_scales, function ($item) use ($option_id) {
                return isset($item->id) && $item->id > (int) $option_id;
            });

            $this->maximum_scales = $filtered_maximum_scales;
        }

        if ($selectbox_id === 'maximum-scale') {
            $this->selected_maximum_scale = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
            $this->showMaximumScaleValidationMessage = false;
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
    }

    public function selectScales($index, string $name)
    {
        $this->selected_scales[$index] = (object) [
            'id' => $name,
            'name' => $name,
        ];

        $this->inputs[$index]->scale = $name;

        if ($this->question->is_use_category) {
        } else {
            $category_prefix = str_contains($this->selected_category->name, 'Activity') ? 'A' : 'PL';
            if ($category_prefix === 'PL') {
                $scale_name_equal_with_existing_scale = array_values(
                    array_filter($this->existing_inputs, function ($item) use ($name) {
                        return $item->scale === $name;
                    }),
                );

                if (! empty($scale_name_equal_with_existing_scale)) {
                    $prefix_existing_scale = substr($scale_name_equal_with_existing_scale[0]->item_code, 0, 2);

                    if (str_contains($this->selected_category->name, $prefix_existing_scale)) {
                        $this->inputs[$index]->item_code = $scale_name_equal_with_existing_scale[0]->item_code;
                    }

                    if (! str_contains($this->selected_category->name, $prefix_existing_scale)) {
                        $this->inputs[$index]->item_code = $this->questionServices->getLatestIpsativeActivityPrefix(
                            $category_prefix,
                            $this->getScaleAbbrevations($this->selected_scales[$index]->name),
                        );
                    }
                }

                if (empty($scale_name_equal_with_existing_scale)) {
                    $this->inputs[$index]->item_code = $this->questionServices->getLatestIpsativeActivityPrefix(
                        $category_prefix,
                        $this->getScaleAbbrevations($this->selected_scales[$index]->name),
                    );
                }
            }

            if ($category_prefix === 'A') {
                $scale_name_equal_with_existing_scale = array_values(
                    array_filter($this->existing_inputs, function ($item) use ($name) {
                        return $item->scale === $name;
                    }),
                );

                if (! empty($scale_name_equal_with_existing_scale)) {
                    $prefix_existing_scale = substr($scale_name_equal_with_existing_scale[0]->item_code, 0, 1);

                    if (str_contains($this->selected_category->name, $prefix_existing_scale)) {
                        $this->inputs[$index]->item_code = $scale_name_equal_with_existing_scale[0]->item_code;
                    }

                    if (! str_contains($this->selected_category->name, $prefix_existing_scale)) {
                        $this->inputs[$index]->item_code = $this->questionServices->getLatestIpsativeActivityPrefix(
                            $category_prefix,
                            $this->getScaleAbbrevations($this->selected_scales[$index]->name),
                        );
                    }
                }

                if (empty($scale_name_equal_with_existing_scale)) {
                    $this->inputs[$index]->item_code = $this->questionServices->getLatestIpsativeActivityPrefix(
                        $category_prefix,
                        $this->getScaleAbbrevations($this->selected_scales[$index]->name),
                    );
                }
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
        $this->dimensions[$increment_index] = $this->questionServices->getListOfDimension();
        $this->scales[$increment_index] = $this->questionServices->getListOfScales();

        $this->selected_dimension[$increment_index] = (object) [
            'id' => '',
            'name' => 'Pilih',
        ];

        $this->selected_scales[$increment_index] = (object) [
            'id' => '',
            'name' => 'Pilih',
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
        }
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
        if ($this->selected_level->id === '1') {
            $this->validate([
                'level_one_questions' => 'required',
            ]);
        }

        if ($this->selected_level->id === '2') {
            $this->validate([
                'level_one_questions' => 'required',
                'level_two_questions' => 'required',
            ]);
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
            'level' =>
                $this->selected_level->name === '' ? $this->existing_settings[0]->level : $this->selected_level->name,
            'level_one_questions' =>
                $this->level_one_questions === ''
                    ? $this->existing_settings[0]->level_one_questions
                    : $this->level_one_questions,
            'level_two_questions' =>
                $this->level_two_questions === ''
                    ? $this->existing_settings[0]->level_two_questions
                    : $this->level_two_questions,
            'minimum_scale' =>
                $this->selected_minimum_scale->name === ''
                    ? $this->existing_settings[0]->minimum_scale
                    : $this->selected_minimum_scale->name,
            'maximum_scale' =>
                $this->selected_maximum_scale->name === ''
                    ? $this->existing_settings[0]->maximum_scale
                    : $this->selected_maximum_scale->name,
        ];

        $newQuestion = new UpdateLikertScale($this->questionId, $settings, $this->inputs);
        $this->questionServices->updateLikertScaleQuestion($newQuestion);
        $this->backToDetailPage();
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
    public function backToDetailPage()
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
                    name="{{__('Likert Scale')}}"
                    class="border-badge-outline-blue bg-[#DBEAFE] px-3 py-2 font-inter text-xs font-medium text-blue-ui"
                />
            </h2>

            <p class="text-sm text-secondary-gray">
                <span>{{ __('Update Terakhir') }} :</span>
                <span class="font-bold">{{ $this->updated_by }} - {{ $this->updated_at }}</span>
            </p>
        </div>

        <div class="flex flex-col gap-5">
            <div class="flex w-28 flex-col gap-2" x-data="{ isDropdownOpen: false }">
                <p class="text-[14px] font-semibold">{{ __('Tingkat') }}</p>
                <livewire:components.selectbox :data_source="$level" :selected_option="$selected_level->name" />
            </div>

            <div class="flex flex-wrap gap-x-4 gap-y-6">
                @for ($index = 1; $index <= $this->selected_level->id; $index++)
                    <div class="flex w-[40%] flex-col gap-2">
                        <x-forms.input-label
                            for="level.{{ $index }}"
                            :value="__('Pernyataan Tingkat '.($index))"
                            class="font-semibold"
                        />
                        <x-forms.text-input
                            type="text"
                            id="level.{{ $index }}"
                            name="level.{{ $index }}"
                            wire:model="levels.{{ $index }}.name"
                        />
                        <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                            @error('levels.' . $index . '.name')
                                {{ __('Silahkan isi') }}
                            @enderror
                        </span>
                    </div>
                @endfor
            </div>

            <div class="flex w-full flex-col gap-2">
                <div class="pr-12 text-right" wire:show="show_dimension_scales_list" wire:cloak>
                    <span
                        class="transition-300 cursor-pointer text-sm text-blue-ui hover:font-semibold"
                        wire:click="openScaleDimensionModal"
                    >
                        @if ($this->item_group_description === 'dimension-scale')
                            {{ __('Daftar Dimensi dan Skala') }}
                        @elseif ($this->item_group_description === 'dimension')
                            {{ __('Daftar Dimensi') }}
                        @elseif ($this->item_group_description === 'scale')
                            {{ __('Daftar Skala') }}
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
                                                class="relative flex h-[47px] w-full cursor-pointer items-center justify-between gap-2 rounded-lg border bg-white px-4 text-sm font-medium text-secondary-gray"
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
                                                class="relative flex h-[47px] w-full cursor-pointer items-center justify-between gap-2 rounded-lg border bg-white px-4 text-sm font-medium text-secondary-gray"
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

            <div class="flex flex-col gap-1">
                <p class="text-sm font-semibold">{{ __('Skala') }}</p>
                <div class="flex gap-x-5">
                    <div class="z-20 flex w-28 flex-col" x-data="{ isDropdownOpen: false }">
                        <livewire:components.selectbox
                            :data_source="$minimum_scales"
                            :selected_option="$selected_minimum_scale->name"
                            disabled="{{ $selected_level->id === '' ? 'disabled' : '' }}"
                        />
                    </div>

                    <p class="self-center">s/d</p>

                    <div class="z-20 flex w-28 flex-col" x-data="{ isDropdownOpen: false }">
                        <livewire:components.selectbox
                            :data_source="$maximum_scales"
                            :selected_option="$selected_maximum_scale->name"
                            disabled="{{ $selected_level->id === '' || $selected_minimum_scale->id === '' || $selected_minimum_scale->id === '6' ? 'disabled' : '' }}"
                        />
                    </div>
                </div>
            </div>
            <hr />

            <div wire:show="show_scale_description" class="flex gap-2" wire:cloak>
                <x-buttons.primary-button
                    wire:click="showExistingScaleInputs"
                    class="transition-300 flex h-fit w-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                >
                    {{ __('Pilih Skala Yang Tersedia') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    wire:click="showNewScaleInputs"
                    class="transition-300 h-fit w-fit rounded-lg border bg-blue-ui px-3 py-3 text-[15px] font-medium text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Buat Skala Baru') }}
                </x-buttons.primary-button>
            </div>
        </div>

        <div class="flex flex-col flex-wrap gap-y-2" wire:show="show_scale_inputs" wire:cloak>
            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Deskripsikan Skala') }}</p>

            <div class="flex flex-col gap-4 rounded-2xl border border-light-blue bg-[#D9ECFB] p-4">
                @foreach ($this->scale_descriptions as $index => $description)
                    <div class="flex w-2/6 gap-4">
                        <div class="my-auto">
                            <span class="text-sm text-black-ui">{{ $index }}</span>
                        </div>

                        <div class="flex flex-col gap-2">
                            <x-forms.text-input
                                type="text"
                                id="scale_description.{{ $index }}"
                                name="scale_description.{{ $index }}"
                                wire:model="scale_descriptions.{{ $index }}.name"
                            />
                            <span class="text-sm text-red-600 dark:text-red-400">
                                @error('scale_descriptions.' . $index . '.name')
                                    {{ __('Silahkan isi') }}
                                @enderror
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            <hr class="my-2" />

            <div class="mt-5 flex gap-4">
                <label
                    for="scale_on_table"
                    class="transition-300 {{ $this->scale_on_row ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                >
                    <label
                        for="scale_on_table"
                        class="transition-300 {{ $this->scale_on_row ? 'cursor-not-allowed' : 'cursor-pointer' }} h-[100%] w-1/2 rounded-full bg-white has-[:checked]:translate-x-full"
                    >
                        <input
                            wire:change="checkScaleOnTable"
                            type="checkbox"
                            class="hidden"
                            name="scale_on_table"
                            id="scale_on_table"
                            wire:model.live="scale_on_table"
                            {{ $this->scale_on_row ? 'disabled' : '' }}
                        />
                    </label>
                </label>
                <div class="my-auto">
                    <span class="text-sm">
                        {{ __('Jadikan deskripsi skala sebagai informasi skala pada tabel pengerjaan soal') }}
                    </span>
                </div>
            </div>
            <div class="flex gap-4">
                <label
                    for="scale_on_row"
                    class="transition-300 {{ $this->scale_on_table ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                >
                    <label
                        for="scale_on_row"
                        class="transition-300 {{ $this->scale_on_table ? 'cursor-not-allowed' : 'cursor-pointer' }} h-[100%] w-1/2 rounded-full bg-white has-[:checked]:translate-x-full"
                    >
                        <input
                            type="checkbox"
                            wire:change="checkScaleOnRow"
                            class="hidden"
                            name="scale_on_row"
                            id="scale_on_row"
                            wire:model.live="scale_on_row"
                            {{ $this->scale_on_table ? 'disabled' : '' }}
                        />
                    </label>
                </label>
                <div class="my-auto">
                    <span class="text-sm">
                        {{ __('Tambahkan informasi deskripsi skala yaitu skala nilai terkecil dan skala nilai terbesar pada kedua sisi item soal') }}
                    </span>
                </div>
            </div>

            <span
                class="space-y-1 text-sm text-red-600 dark:text-red-400"
                wire:show="showScaleDescriptionValidationMessage"
            >
                {{ __('Silahkan pilih salah satu opsi untuk menampilkan Deskripsi Skala') }}
            </span>
        </div>

        <div class="flex gap-2">
            <x-buttons.primary-button
                wire:click="save"
                class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] text-white hover:bg-slightly-dark-blue-ui"
                wire:loading.attr="disabled"
            >
                {{ __('Simpan Soal') }}
            </x-buttons.primary-button>

            <x-buttons.primary-button
                class="transition-300 h-fit border-none px-4 py-[14px] text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                wire:click="backToDetailPage"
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
        <livewire:components.delete-modal
            title="{{ __('Soal') }}"
            :message="$this->delete_message"
            :data="$this->questionId"
        />
    @endif
</div>
