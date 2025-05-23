<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Attributes\Validate;
use App\DTO\Tests\UpdateTest;
use App\Services\TestService;
use App\Services\SubtestService;
use App\Services\NormService;
use App\Services\TestComponentService;
use App\Services\TestCategoryService;
use App\Services\MeasuringInstrumentService;
use App\DTO\Subtests\CreateSubtest;
use App\DTO\Subtests\Settings;

new #[Layout('layouts.app')] class extends Component {
    private $testService;
    private $subtestService;
    private $testComponentService;
    private $testCategoryService;
    private $measuringInstrumentService;
    private $normService;

    public array $list_of_subtest;
    public $list_of_test_category;
    public $list_of_component;
    public $existing_list_of_component;
    public $list_of_measuring_instrument;
    public $list_of_norm;
    public $component_id;

    public $test_type;
    public $selected_test_type;
    public $selected_test_category;
    public $existing_test_category;
    public string $selected_test_component;
    public $selected_measuring_instrument;
    public $selected_subtest;
    public $selected_norm;
    public $targeted_norm = null;
    public array $selected_dynamic_subtest = [];
    public $question_type;
    public $subtest_component_index;
    public $subtest_id;
    public $editSubtestModal = false;
    public $test_location = null;
    public $show_test_location = false;
    public $test_calculation_type;
    public $selected_test_calculation_type;
    public $show_informed_subtest_modal = false;
    public $informed_question = '';
    public $informed_consent = [];
    public $attachment;
    public $isShowAttachment = false;
    public $norm_indicator = '';

    public $inputs = [];
    public $uniqueId = 0;

    #[Url(as: 's')]
    public $queryParamSubtest;

    public $breadcrumbs = [];

    public $test;

    #[Locked]
    public $test_id;

    #[Validate]
    public string $test_name;

    #[Validate]
    public string $test_description;

    public $image;
    public $existing_image;
    public int $test_duration;
    public int $existing_test_duration;
    public int $total_score;
    public bool $is_use_camera;
    public bool $is_show_test_result;

    public $selectSubtestModal = false;
    public $addSubtestModal = false;

    public $newSubtest;

    public $testComponentsOptions;
    public $selectedTestComponents;

    public $measuringInstrumentData;
    public $selectedMeasuringInstruments;

    #[Validate]
    public string $subtest_name;

    public $is_random_answers = false;
    public $is_random_questions = false;
    public $is_back_to_previous_question = false;
    public $is_have_time_limit = false;

    #[Validate]
    public $subtest_total_question;

    #[Validate]
    public $total_subtest_duration;

    #[Validate]
    public $total_subtest_easy_questions;

    #[Validate]
    public $total_subtest_medium_questions;

    #[Validate]
    public $total_subtest_hard_questions;

    public int $measuring_instrument_index;
    public string $measuring_instrument_code = '';
    public array $targeted_measuring_instrument = [];

    public $isDeleteSubtestComponentModalOpen = false;
    public $isDeleteMeasuringModalOpen = false;
    public $isDeleteSubtestModalOpen = false;

    public $showTestTypeValidationMessage = false;
    public $showTestCategoryValidationMessage = false;
    public $showTestComponentValidationMessage = false;

    public $all_selected_subtests = [];

    public function boot(
        TestService $testService,
        TestCategoryService $testCategoryService,
        SubtestService $subtestService,
        TestComponentService $testComponentService,
        MeasuringInstrumentService $measuringInstrumentService,
        NormService $normService,
    ) {
        $this->testService = $testService;
        $this->testCategoryService = $testCategoryService;
        $this->subtestService = $subtestService;
        $this->testComponentService = $testComponentService;
        $this->measuringInstrumentService = $measuringInstrumentService;
        $this->normService = $normService;
    }

    public function mount($id)
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes Psikologi',
                'icon' => 'file-text',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detail Tes',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->test_id = $id;
        $this->test = $this->testService->getTestById($this->test_id);
        $this->test_name = $this->test->name;
        $this->test_description = $this->test->description;
        $this->test_duration = $this->test->duration;
        $this->existing_test_duration = $this->test->duration;
        $this->total_score = 0;
        $this->is_use_camera = $this->test->is_use_camera;
        $this->is_show_test_result = $this->test->is_show_test_result;
        $this->question_type = '';
        $this->existing_image = $this->test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg';

        $this->list_of_subtest = $this->subtestService->getAllSubtest();
        $this->list_of_test_category = $this->testCategoryService->getTestCategoryOptions();

        $test_category = $this->getTestCategory($this->list_of_test_category, $this->test->test_category_id);

        $this->existing_list_of_component = array_map(function ($component) {
            $subtest = array_filter($this->test->subtests, function ($subtest) use ($component) {
                return $subtest->component_id === $component->id;
            });

            return (object) [
                'id' => $component->id,
                'app_id' => $component->app_id,
                'name' => $component->name,
                'subtest' => array_values($subtest)[0] ?? null,
            ];
        }, $test_category->components);

        $this->list_of_component = $this->existing_list_of_component;
        $this->list_of_measuring_instrument = $this->measuringInstrumentService->getListOfMeasuringInstrument();
        $this->list_of_norm = $this->normService->getAllNormOptions();

        $this->test_type = [
            (object) [
                'id' => 'online',
                'name' => 'Online',
                'type' => 'test-type',
            ],
            (object) [
                'id' => 'offline',
                'name' => 'Offline',
                'type' => 'test-type',
            ],
        ];

        $this->test_calculation_type = [
            (object) [
                'id' => 'Norma tanpa Kalibrasi',
                'name' => 'Norma tanpa Kalibrasi',
                'type' => 'test-calculation-type',
            ],
            (object) [
                'id' => 'Norma Kalibrasi',
                'name' => 'Norma Kalibrasi',
                'type' => 'test-calculation-type',
            ],
        ];

        $this->selected_test_type = (object) [
            'id' => $this->test->type,
            'name' => ucfirst($this->test->type),
            'type' => 'test-type',
        ];

        $this->existing_test_category = $test_category->name;
        $this->selected_test_category = (object) [
            'id' => $test_category->id,
            'name' => $test_category->name,
            'type' => 'test-category',
        ];

        $this->selected_measuring_instrument = (object) [
            'id' => '',
            'name' => __('Pilih Alat Ukur'),
            'total_question' => '',
            'question_type' => '',
        ];

        $this->selected_test_calculation_type = (object) [
            'id' => $this->test->calculation_type,
            'name' => $this->test->calculation_type,
            'type' => 'test-calculation-type',
        ];

        $this->show_test_location = $this->test->location === null ? false : true;
        $this->test_location = $this->test->location;

        $this->selected_subtest = (object) [
            'id' => '',
            'name' => __('Pilih Subtes'),
            'type' => 'subtest-option',
        ];

        $this->selected_norm = (object) [
            'id' => '',
            'name' => __('Pilih Norma'),
            'type' => 'norm-option',
        ];

        $this->selected_dynamic_subtest[] = (object) [
            'id' => '',
            'name' => __('Pilih Subtes'),
            'type' => 'subtest-dynamic',
        ];

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'subtest' => '',
        ];

        if ($this->test->informed_consent !== null) {
            $this->informed_consent = $this->test->informed_consent;
        }
    }

    public function getTestCategory($list_of_category, $category_id)
    {
        foreach ($list_of_category as $category) {
            if ($category_id === $category->id) {
                return $category;
            }
        }
    }

    public function reduceTotalQuestion()
    {
        if (isset($this->targeted_measuring_instrument)) {
            if (count($this->targeted_measuring_instrument) === 1) {
                return $this->targeted_measuring_instrument[0]->total_question;
            }

            if (count($this->targeted_measuring_instrument) > 1) {
                return array_reduce(
                    $this->targeted_measuring_instrument,
                    function ($carry, $item) {
                        return $carry + $item->total_question;
                    },
                    0,
                );
            }
        }
    }

    public function reduceTotalEasyQuestion()
    {
        if (isset($this->targeted_measuring_instrument)) {
            if (count($this->targeted_measuring_instrument) === 1) {
                return $this->targeted_measuring_instrument[0]->total_easy_questions;
            }

            if (count($this->targeted_measuring_instrument) > 1) {
                return array_reduce(
                    $this->targeted_measuring_instrument,
                    function ($carry, $item) {
                        return $carry + $item->total_easy_questions;
                    },
                    0,
                );
            }
        }
    }

    public function reduceTotalMediumQuestion()
    {
        if (isset($this->targeted_measuring_instrument)) {
            if (count($this->targeted_measuring_instrument) === 1) {
                return $this->targeted_measuring_instrument[0]->total_medium_questions;
            }

            if (count($this->targeted_measuring_instrument) > 1) {
                return array_reduce(
                    $this->targeted_measuring_instrument,
                    function ($carry, $item) {
                        return $carry + $item->total_medium_questions;
                    },
                    0,
                );
            }
        }
    }

    public function reduceTotalHardQuestion()
    {
        if (isset($this->targeted_measuring_instrument)) {
            if (count($this->targeted_measuring_instrument) === 1) {
                return $this->targeted_measuring_instrument[0]->total_hard_questions;
            }

            if (count($this->targeted_measuring_instrument) > 1) {
                return array_reduce(
                    $this->targeted_measuring_instrument,
                    function ($carry, $item) {
                        return $carry + $item->total_hard_questions;
                    },
                    0,
                );
            }
        }
    }

    protected function rules()
    {
        return [
            'test_name' => 'required',
            'test_description' => 'required',
            'subtest_name' => 'required',
            'subtest_total_question' => "required|numeric|max:{$this->reduceTotalQuestion()}",
            'total_subtest_duration' => 'required',
            'total_subtest_easy_questions' => "required|numeric|max:{$this->reduceTotalEasyQuestion()}",
            'total_subtest_medium_questions' => "required|numeric|max:{$this->reduceTotalMediumQuestion()}",
            'total_subtest_hard_questions' => "required|numeric|max:{$this->reduceTotalHardQuestion()}",
        ];
    }

    protected function messages()
    {
        return [
            'test_name.required' => __('Silahkan isi'),
            'test_description.required' => __('Silahkan isi'),
            'subtest_name.required' => __('Silahkan isi'),
            'subtest_total_question.required' => __('Silahkan isi'),
            'total_subtest_duration.required' => __('Silahkan isi'),
            'subtest_total_question.max' => __('Jumlah soal maksimal adalah') . ' ' . $this->reduceTotalQuestion(),
            'total_subtest_easy_questions.required' => __('Silahkan isi'),
            'total_subtest_easy_questions.max' =>
                __('Jumlah soal maksimal adalah') . ' ' . $this->reduceTotalEasyQuestion(),
            'total_subtest_medium_questions.required' => __('Silahkan isi'),
            'total_subtest_medium_questions.max' =>
                __('Jumlah soal maksimal adalah') . ' ' . $this->reduceTotalMediumQuestion(),
            'total_subtest_hard_questions.required' => __('Silahkan isi'),
            'total_subtest_hard_questions.max' =>
                __('Jumlah soal maksimal adalah') . ' ' . $this->reduceTotalHardQuestion(),
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'test-type') {
            $this->show_test_location = false;
            $this->selected_test_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            if ($option_id === 'offline') {
                $this->show_test_location = true;
            } else {
                $this->test_location = $this->test->location ?? null;
            }
        }

        if ($selectbox_id === 'test-category-component') {
            $this->selected_test_category = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            if ($this->existing_test_category !== $option_name) {
                $test_category = $this->getTestCategory($this->list_of_test_category, $option_id);
                $this->list_of_component = array_map(function ($component) use ($test_category) {
                    return (object) [
                        'id' => $component->id,
                        'name' => $component->name,
                        'subtest' => null,
                    ];
                }, $test_category->components);
                $this->test_duration = 0;
            }

            if ($this->existing_test_category === $option_name) {
                $this->list_of_component = $this->existing_list_of_component;
                $this->test_duration = $this->existing_test_duration;
            }
        }

        if ($selectbox_id === 'measuring-instrument') {
            $measuring_instrument_index = array_search(
                $option_id,
                array_column($this->list_of_measuring_instrument, 'id'),
            );

            $this->question_type = $this->list_of_measuring_instrument[$measuring_instrument_index]->question_category;
            $total_questions = $this->list_of_measuring_instrument[$measuring_instrument_index]->total_questions;
            $total_easy_questions =
                $this->list_of_measuring_instrument[$measuring_instrument_index]->total_easy_questions;
            $total_medium_questions =
                $this->list_of_measuring_instrument[$measuring_instrument_index]->total_medium_questions;
            $total_hard_questions =
                $this->list_of_measuring_instrument[$measuring_instrument_index]->total_hard_questions;

            $this->selected_measuring_instrument = (object) [
                'id' => $option_id,
                'name' => $option_name,
                'total_question' => $total_questions,
                'total_easy_questions' => $total_easy_questions,
                'total_medium_questions' => $total_medium_questions,
                'total_hard_questions' => $total_hard_questions,
                'question_type' => $this->question_type,
            ];
        }

        if ($selectbox_id === 'test-calculation-type') {
            $this->selected_test_calculation_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'subtest-option') {
            $this->selected_subtest = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'norm-option') {
            $this->selected_norm = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $norm_index = array_search($option_id, array_column($this->list_of_norm, 'id'));
            $this->norm_indicator = $this->list_of_norm[$norm_index]->norm_indicator ?? '';
            $this->targeted_norm = (object) [
                'name' => $this->list_of_norm[$norm_index]->name,
                'indicator' => $this->norm_indicator,
            ];
            $this->subtest_total_question = $this->list_of_norm[$norm_index]->number_of_questions;
        }
    }

    public function showModalEditSubtest(string $subtest)
    {
        $this->editSubtestModal = true;
        $subtest_object = json_decode($subtest);

        $this->subtest_id = $subtest_object->id;
        $this->subtest_name = $subtest_object->title;

        if (! empty($subtest_object->measuring_instrument)) {
            foreach ($subtest_object->measuring_instrument as $measuring_instrument) {
                $this->targeted_measuring_instrument[] = (object) [
                    'id' => $measuring_instrument->id,
                    'name' => $measuring_instrument->name,
                    'total_question' => $measuring_instrument->total_questions,
                    'total_easy_questions' => $measuring_instrument->total_easy_questions,
                    'total_medium_questions' => $measuring_instrument->total_medium_questions,
                    'total_hard_questions' => $measuring_instrument->total_hard_questions,
                    'question_type' => $measuring_instrument->type,
                ];
            }
        }

        if ($subtest_object->norm !== null) {
            $this->selected_norm = (object) [
                'id' => $subtest_object->norm->id,
                'name' => $subtest_object->norm->name,
            ];
            $this->norm_indicator = $subtest_object->norm->norm_indicator;
            $this->targeted_norm = (object) [
                'name' => $subtest_object->norm->name,
                'indicator' => $subtest_object->norm->norm_indicator,
            ];
            $this->subtest_total_question = $subtest_object->norm->number_of_questions;
        }

        $this->is_random_answers = $subtest_object->is_random_answers;
        $this->is_random_questions = $subtest_object->is_random_questions;
        $this->is_back_to_previous_question = $subtest_object->is_back_to_previous_question;
        $this->is_have_time_limit = $subtest_object->is_have_time_limit;
        $this->subtest_total_question = $subtest_object->number_of_questions;
        $this->total_subtest_duration = $subtest_object->duration;
        $this->total_subtest_easy_questions = $subtest_object->number_of_easy_questions;
        $this->total_subtest_medium_questions = $subtest_object->number_of_medium_questions;
        $this->total_subtest_hard_questions = $subtest_object->number_of_hard_questions;
    }

    #[On('delete')]
    public function deleteSubtestInComponent($title, $data, $close)
    {
        if (! $close) {
            if ($data === 'subtest-component') {
                if (isset($this->list_of_component[$this->subtest_component_index])) {
                    $this->subtractTestDuration(
                        $this->list_of_component[$this->subtest_component_index]->subtest->duration,
                    );

                    $this->dispatch(
                        'show-toast-success',
                        title: __('Subtes'),
                        description: __('Subtes berhasil dihapus'),
                    );
                    $this->isDeleteSubtestComponentModalOpen = false;
                    return $this->list_of_component[$this->subtest_component_index]->subtest = null;
                }
            }

            if ($data === 'measuring-instrument') {
                $this->removeTargetMeasuringInstrument($this->measuring_instrument_index);
                $this->dispatch(
                    'show-toast-success',
                    title: __('Alat Ukur'),
                    description: __('Alat Ukur berhasil dihapus'),
                );
                $this->isDeleteMeasuringModalOpen = false;
            }

            if ($data === 'subtest') {
                $delete_subtest_response = $this->subtestService->deleteSubtest($this->subtest_id);

                if ($delete_subtest_response === 'Subtest is used in test') {
                    $this->dispatch(
                        'show-toast-error',
                        title: __('Subtes'),
                        description: __('Subtes tidak dapat dihapus karna masih digunakan oleh Tes yang aktif'),
                    );
                    return;
                }

                $this->subtestService->deleteSubtest($this->subtest_id);
                $this->dispatch('show-toast-success', title: __('Subtes'), description: __('Subtes berhasil dihapus'));

                $this->list_of_subtest = $this->subtestService->getAllSubtest($this->component_id);
                if (! empty($this->list_of_component)) {
                    $subtest_target = array_filter($this->list_of_component, function ($item) {
                        return $item->subtest?->id === $this->subtest_id;
                    });

                    if (! empty($subtest_target)) {
                        $subtest_target_values = array_values($subtest_target);
                        $subtest_target_values[0]->subtest = null;
                        $this->list_of_component = array_values($this->list_of_component);
                    }
                }
                $this->isDeleteSubtestModalOpen = false;
            }
        }

        $this->isDeleteSubtestComponentModalOpen = false;
        $this->isDeleteSubtestModalOpen = false;
    }

    public function modalHandler($source, $secondSource = false, $index = null)
    {
        if ($this->test->status === 'activated') {
            return;
        }

        $this->component_id = (int) $index;

        $this->list_of_subtest = $this->subtestService->getAllSubtest($this->component_id);
        $this->selected_test_component = $this->testComponentService->getAllTestComponent($this->component_id)[0]->name;

        if (! empty($this->list_of_subtest)) {
            $this->measuring_instrument_code = $this->list_of_subtest[0]?->measuring_instrument[0]?->code;
        }

        $this->reset([
            'subtest_name',
            'question_type',
            'is_random_answers',
            'is_random_questions',
            'is_back_to_previous_question',
            'is_have_time_limit',
            'subtest_total_question',
            'total_subtest_duration',
            'total_subtest_easy_questions',
            'total_subtest_medium_questions',
            'total_subtest_hard_questions',
        ]);

        if ($source) {
            $this->$source = ! $this->$source;
        }
        if ($secondSource) {
            $this->$secondSource = ! $this->$secondSource;
        }
    }

    #[On('search something')]
    public function searchSubtest($query)
    {
        $this->queryParamSubtest = $query;
        $this->list_of_subtest = $this->subtestService->getAllSubtest($this->component_id, $query);
    }

    public function selectSubtest($subtest)
    {
        $selected_test_component = array_find($this->list_of_component, function ($item) {
            return $item->id === $this->component_id;
        });

        $selected_test_component->subtest = json_decode($subtest);

        $this->addTestDuration($selected_test_component->subtest->duration);
        $this->selectSubtestModal = false;
    }

    public function addTestDuration($subtest_time)
    {
        $this->test_duration += $subtest_time;
        return $this->test_duration;
    }

    public function subtractTestDuration($subtest_time)
    {
        $this->test_duration -= $subtest_time;
        return $this->test_duration;
    }

    public function showModalDeleteSubtestComponent($index)
    {
        if ($this->test->status === 'activated') {
            return;
        }

        $this->subtest_component_index = (int) $index;
        $this->isDeleteSubtestComponentModalOpen = true;
    }

    public function showModalDeleteMeasuringInstrument($index)
    {
        $this->measuring_instrument_index = (int) $index;
        $this->isDeleteMeasuringModalOpen = true;
    }

    public function showModalDeleteSubtest(string $id)
    {
        $this->subtest_id = $id;
        $this->isDeleteSubtestModalOpen = true;
    }

    public function addTargetMeasuringInstrument()
    {
        if ($this->selected_measuring_instrument->id === '') {
            return;
        }

        $this->targeted_measuring_instrument[] = (object) [
            'id' => $this->selected_measuring_instrument->id,
            'name' => $this->selected_measuring_instrument->name,
            'total_question' => $this->selected_measuring_instrument->total_question,
            'total_easy_questions' => $this->selected_measuring_instrument->total_easy_questions,
            'total_medium_questions' => $this->selected_measuring_instrument->total_medium_questions,
            'total_hard_questions' => $this->selected_measuring_instrument->total_hard_questions,
            'question_type' => $this->selected_measuring_instrument->question_type,
        ];

        $this->selected_measuring_instrument = (object) [
            'id' => '',
            'name' => __('Pilih Alat Ukur'),
            'total_question' => '',
            'total_easy_questions' => '',
            'total_medium_questions' => '',
            'total_hard_questions' => '',
            'question_type' => '',
        ];
        $this->reset('question_type');
    }

    #[On('the thumbnail is not empty')]
    public function uploadedImageTemporary($thumbnail)
    {
        $this->image = $thumbnail;
    }

    public function getMeasuringInstrumentID()
    {
        if (isset($this->targeted_measuring_instrument)) {
            return array_map(function ($item) {
                return $item->id;
            }, $this->targeted_measuring_instrument);
        }
    }

    public function removeTargetMeasuringInstrument($id)
    {
        unset($this->targeted_measuring_instrument[$id]);
        $this->targeted_measuring_instrument = $this->targeted_measuring_instrument;
    }

    public function saveSubtest()
    {
        $this->validate([
            'subtest_name' => 'required',
            'subtest_total_question' => 'required',
            'total_subtest_duration' => 'required',
        ]);

        if (empty($this->targeted_measuring_instrument)) {
            return false;
        }

        if (
            str_contains($this->measuring_instrument_code, 'MIMC') ||
            str_contains($this->measuring_instrument_code, 'MIES') ||
            str_contains($this->measuring_instrument_code, 'MIMI')
        ) {
            $this->validate([
                'subtest_total_question' => "required|numeric|max:{$this->reduceTotalQuestion()}",
                'total_subtest_easy_questions' => "required|numeric|max:{$this->reduceTotalEasyQuestion()}",
                'total_subtest_medium_questions' => "required|numeric|max:{$this->reduceTotalMediumQuestion()}",
                'total_subtest_hard_questions' => "required|numeric|max:{$this->reduceTotalHardQuestion()}",
            ]);
        }

        $subtest_settings = new Settings(
            $this->is_random_answers,
            $this->is_back_to_previous_question,
            $this->is_random_questions,
            $this->is_have_time_limit,
            $this->subtest_total_question,
            $this->total_subtest_duration,
            $this->total_subtest_easy_questions,
            $this->total_subtest_medium_questions,
            $this->total_subtest_hard_questions,
        );

        $new_subtest = new CreateSubtest(
            $this->subtest_name,
            $this->component_id,
            $this->getMeasuringInstrumentID(),
            $this->selected_norm->id === '' ? null : $this->selected_norm->id,
            $subtest_settings,
        );

        $this->subtestService->createSubtest($new_subtest);
        $this->dispatch('show-toast-success', title: __('Subtes'), description: __('Subtes berhasil ditambah!'));
        $this->list_of_subtest = $this->subtestService->getAllSubtest($this->component_id);

        $this->resetSelectedMeasuringInstrument();
        $this->resetSelectedNorm();
        $this->addSubtestModal = false;
        $this->selectSubtestModal = true;
    }

    public function editSubtest()
    {
        $this->validate([
            'subtest_name' => 'required',
            'subtest_total_question' => 'required',
            'total_subtest_duration' => 'required',
        ]);

        if (empty($this->targeted_measuring_instrument)) {
            return false;
        }

        if (
            str_contains($this->measuring_instrument_code, 'MIMC') ||
            str_contains($this->measuring_instrument_code, 'MIES') ||
            str_contains($this->measuring_instrument_code, 'MIMI')
        ) {
            $this->validate([
                'subtest_total_question' => "required|numeric|max:{$this->reduceTotalQuestion()}",
                'total_subtest_easy_questions' => "required|numeric|max:{$this->reduceTotalEasyQuestion()}",
                'total_subtest_medium_questions' => "required|numeric|max:{$this->reduceTotalMediumQuestion()}",
                'total_subtest_hard_questions' => "required|numeric|max:{$this->reduceTotalHardQuestion()}",
            ]);
        }

        $subtest_settings = new Settings(
            $this->is_random_answers,
            $this->is_back_to_previous_question,
            $this->is_random_questions,
            $this->is_have_time_limit,
            $this->subtest_total_question,
            $this->total_subtest_duration,
            $this->total_subtest_easy_questions,
            $this->total_subtest_medium_questions,
            $this->total_subtest_hard_questions,
        );

        $new_subtest = new CreateSubtest(
            $this->subtest_name,
            $this->component_id,
            $this->getMeasuringInstrumentID(),
            $this->selected_norm->id === '' ? null : $this->selected_norm->id,
            $subtest_settings,
        );

        $this->subtestService->editSubtest($this->subtest_id, $new_subtest);
        $this->dispatch('show-toast-success', title: __('Subtes'), description: __('Subtes berhasil diubah!'));
        $this->list_of_subtest = $this->subtestService->getAllSubtest($this->component_id);

        $this->resetSelectedMeasuringInstrument();
        $this->resetSelectedNorm();
        $this->editSubtestModal = false;
        $this->selectSubtestModal = true;
    }

    public function checkTestNameAndDescriptionIsValid()
    {
        try {
            $this->validate([
                'test_name' => 'required',
                'test_description' => 'required',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $invalidFields = array_keys($e->validator->failed());
            $this->dispatch('validationFailed', $invalidFields);
            return 'not valid';
        }
    }

    public function checkIfAllInputValid()
    {
        $test_name_and_description_is_valid = $this->checkTestNameAndDescriptionIsValid();
        if ($test_name_and_description_is_valid === 'not valid') {
            return false;
        }

        if ($this->selected_test_type->id === null || $this->selected_test_type->id === '') {
            $this->showTestTypeValidationMessage = true;
            return false;
        }

        if ($this->selected_test_category->id === null || $this->selected_test_category->id === '') {
            $this->showTestCategoryValidationMessage = true;
            return false;
        }
        if (! empty($this->list_of_component)) {
            foreach ($this->list_of_component as $component) {
                if ($component->subtest === null) {
                    $this->showTestComponentValidationMessage = true;
                    return false;
                }
            }
        }
    }

    public function clearAllValidationMessages()
    {
        $this->showTestTypeValidationMessage = false;
        $this->showTestCategoryValidationMessage = false;
        $this->showTestComponentValidationMessage = false;
    }

    public function activateInformedConsent()
    {
        if (empty($this->list_of_component)) {
            return true;
        }

        $null_subtest = array_find($this->list_of_component, function ($item) {
            return $item->subtest === null;
        });

        if ($null_subtest) {
            return true;
        }

        $this->all_selected_subtests = array_map(function ($component) {
            return (object) [
                'id' => $component->subtest->id,
                'name' => $component->subtest->title,
                'type' => 'subtest-option',
            ];
        }, $this->list_of_component);

        return false;
    }

    public function save()
    {
        $all_input_valid = $this->checkIfAllInputValid();
        if ($all_input_valid === false) {
            return;
        }

        $this->clearAllValidationMessages();

        $list_of_subtest_id = [];
        if (! empty($this->list_of_component)) {
            foreach ($this->list_of_component as $component) {
                $list_of_subtest_id[] = $component->subtest->id;
            }
        }

        if ($this->image !== null) {
            $this->dispatch('please upload test thumbnail');
        }

        $updated_test = new UpdateTest(
            $this->test_id,
            $this->selected_test_category->id,
            $this->test_name,
            $this->image === null ? $this->existing_image : $this->image,
            $this->test_description,
            $this->selected_test_type->id,
            $this->test_duration,
            $this->total_score,
            $this->is_use_camera,
            $this->is_show_test_result,
            $this->selected_test_calculation_type->name,
            $this->test_location,
            $list_of_subtest_id,
            $this->informed_consent === [] ? null : $this->informed_consent,
        );

        $this->testService->updateTest($updated_test);
        $this->backToPreviousPage();
    }

    public function cancel()
    {
        $this->redirectRoute('tests', navigate: true);
    }

    public function resetSelectedMeasuringInstrument()
    {
        $this->targeted_measuring_instrument = [];
        $this->selected_measuring_instrument = (object) [
            'id' => '',
            'name' => __('Pilih Alat Ukur'),
            'total_question' => '',
            'total_easy_questions' => '',
            'total_medium_questions' => '',
            'total_hard_questions' => '',
            'question_type' => '',
        ];
    }

    public function resetSelectedNorm()
    {
        $this->targeted_norm = null;
        $this->selected_norm = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'norm-option',
        ];
    }

    public function cancelSubtest()
    {
        $this->addSubtestModal = false;
        $this->selectSubtestModal = true;
        $this->editSubtestModal = false;

        $this->resetSelectedMeasuringInstrument();
        $this->resetSelectedNorm();
    }

    public function showInformedSubtestModal()
    {
        $this->show_informed_subtest_modal = true;
    }

    public function addInput($index)
    {
        $increment_index = $index + 1;

        $this->selected_dynamic_subtest[$increment_index] = (object) [
            'id' => '',
            'name' => __('Pilih Subtes'),
            'type' => 'subtest-dynamic',
        ];

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'subtest' => '',
        ];
    }

    public function removeInput($index)
    {
        unset($this->inputs[$index]);
        $this->inputs = array_values($this->inputs);
    }

    public function selectDynamicSubtest($index, $app_id, $name, $type)
    {
        $this->selected_dynamic_subtest[$index] = (object) [
            'id' => $app_id,
            'name' => $name,
            'type' => $type,
        ];

        $this->inputs[$index]->subtest = (object) [
            'id' => $app_id,
            'name' => $name,
        ];
    }

    public function resetAllInformedConsentInput()
    {
        $this->uniqueId = 0;
        $this->inputs = [];
        $this->informed_question = '';
        $this->selected_dynamic_subtest = [];

        $this->selected_subtest = (object) [
            'id' => '',
            'name' => __('Pilih Subtes'),
            'type' => 'subtest-option',
        ];

        $this->selected_dynamic_subtest[] = (object) [
            'id' => '',
            'name' => __('Pilih Subtes'),
            'type' => 'subtest-dynamic',
        ];

        $this->inputs[] = (object) [
            'id' => $this->uniqueId++,
            'text' => '',
            'subtest' => '',
        ];
    }

    public function saveInformedSubtest()
    {
        if (! empty($this->informed_consent)) {
            $existing_informed_consent = array_filter($this->informed_consent, function ($item) {
                return $item->id === $this->selected_subtest->id;
            });
            if ($existing_informed_consent) {
                $this->dispatch(
                    'show-toast-error',
                    title: __('Persetujuan Terinformasi'),
                    description: __('Persetujuan Terinformasi sudah ada, silahkan buat baru.'),
                );
                return;
            }
        }

        $informed_consent_object = (object) [
            'id' => $this->selected_subtest->id,
            'name' => 'Persetujuan Terinformasi setelah Subtes' . ' ' . $this->selected_subtest->name,
            'informed_question' => $this->informed_question,
            'options' => $this->inputs,
        ];

        array_push($this->informed_consent, $informed_consent_object);
        $this->cancelInformedSubtest();
    }

    public function removeInformedConsent(int $index)
    {
        unset($this->informed_consent[$index]);
        $this->informed_consent = array_values($this->informed_consent);
    }

    public function cancelInformedSubtest()
    {
        $this->resetAllInformedConsentInput();
        $this->show_informed_subtest_modal = false;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('tests', navigate: true);
    }
}; ?>

<div class="flex w-full flex-col gap-y-5 overflow-y-auto scroll-smooth p-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

    <x-toast-success />
    <x-toast-error />

    <div class="flex flex-col gap-10">
        <div class="flex w-full flex-col gap-2">
            <x-forms.input-label for="test_name" :value="__('Nama Tes')" class="font-semibold" />
            <input
                type="text"
                name="test_name"
                id="test_name"
                wire:model.live="test_name"
                {{ $this->test->status === 'activated' ? 'readonly' : '' }}
                @class([
                    'w-full border-b-[1px] border-l-0 border-r-0 border-t-0 border-[#E4E4E4] bg-transparent p-0 text-[30px] font-bold text-blue-ui outline-0 focus:outline-0 focus:ring-0',
                    'cursor-not-allowed' => $this->test->status === 'activated',
                ])
            />
            <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                @error('test_name')
                    {{ $message }}
                @enderror
            </span>
        </div>

        <div class="w-full">
            <p class="mb-[10px] text-[14px] font-semibold">{{ __('Unggah Kover Foto') }}</p>
            <div>
                <livewire:components.image-uploader
                    :image="$image"
                    :withPreview="true"
                    :is_use_exsiting_image="true"
                    :isDisabled="$this->test->status === 'activated' ? true : false"
                    :existing_image="$test->thumbnail === null? '/private/companies/company_default_thumbnail.jpg':$test->thumbnail"
                />
            </div>
        </div>

        <div>
            <p class="mb-[10px] text-[14px] font-semibold">{{ __('Deskripsi Tes') }}</p>
            <textarea
                name="test_description"
                @class([
                    'h-[120px] max-h-[120px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input',
                    'cursor-not-allowed' => $this->test->status === 'activated',
                    'cursor-pointer' => $this->test->status !== 'activated',
                ])
                id="test_description"
                cols="30"
                rows="10"
                {{ $this->test->status === 'activated' ? 'readonly' : '' }}
                wire:model.live="test_description"
            ></textarea>
            <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                @error('test_description')
                    {{ $message }}
                @enderror
            </span>
        </div>

        <div>
            <div class="my-4 flex w-full items-center gap-x-4 text-secondary-gray">
                <span class="h-[1px] w-full bg-secondary-gray"></span>
                <p class="text-base font-medium">{{ __('Pengaturan') }}</p>
                <span class="h-[1px] w-full bg-secondary-gray"></span>
            </div>

            <div class="flex flex-col gap-5">
                <div class="flex w-full gap-4">
                    <div class="flex w-full flex-col gap-5">
                        <div class="flex-1" x-data="{ isDropdownOpen: false }">
                            <p class="mb-[10px] text-[14px] font-semibold">{{ __('Jenis Tes') }}</p>

                            <livewire:components.selectbox
                                :data_source="$test_type"
                                :disabled="$this->test->status==='activated'"
                                :selected_option="$selected_test_type->name"
                            />
                        </div>
                        <div class="flex flex-1 flex-col gap-2">
                            <p class="mb-[10px] text-[14px] font-semibold">{{ __('Durasi Tes') }}</p>

                            <input
                                type="text"
                                name="total_duration_input"
                                id="total_duration_input"
                                disabled
                                value="{{ $this->test_duration }} menit"
                                class="w-full select-none rounded-lg border border-gray-200 bg-medium-gray px-4 py-2.5 text-sm text-secondary-gray shadow-text-input"
                            />
                            <p class="text-xs text-[#1F2937]">
                                {{ __('Durasi tes terakumulasi berdasarkan kalkulasi durasi subtes') }}
                            </p>
                        </div>
                    </div>

                    <div class="flex w-full flex-col gap-5">
                        <div class="mt-10 flex flex-1 justify-between">
                            <div class="flex flex-col gap-2">
                                <p class="text-sm font-semibold">{{ __('Wajib aktifkan kamera') }}</p>
                                <p class="text-xs text-[#1F2937]">
                                    {{ __('Kamera dibutuhkan pada saat peserta melakukan tes') }}
                                </p>
                            </div>
                            <label
                                for="group_camera"
                                @class([
                                    'transition-300 relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]',
                                    'cursor-not-allowed' => $this->test->status === 'activated',
                                    'cursor-pointer' => $this->test->status !== 'activated',
                                ])
                            >
                                <label
                                    for="group_camera"
                                    @class([
                                        'transition-300 h-[100%] w-1/2 rounded-full bg-white has-[:checked]:translate-x-full',
                                        'cursor-not-allowed' => $this->test->status === 'activated',
                                        'cursor-pointer' => $this->test->status !== 'activated',
                                    ])
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        name="group_camera"
                                        id="group_camera"
                                        wire:model="is_use_camera"
                                        {{ $this->test->status === 'activated' ? 'disabled' : '' }}
                                    />
                                </label>
                            </label>
                        </div>

                        <div class="flex flex-1 justify-between">
                            <div class="flex flex-col gap-2">
                                <p class="text-sm font-semibold">{{ __('Tampilkan Hasil Tes') }}</p>
                                <p class="text-xs text-[#1F2937]">
                                    {{ __('Hasil tes ditampilkan kepada peserta setelah tes selesai') }}
                                </p>
                            </div>
                            <label
                                for="group_testResult"
                                @class([
                                    'transition-300 relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]',
                                    'cursor-not-allowed' => $this->test->status === 'activated',
                                    'cursor-pointer' => $this->test->status !== 'activated',
                                ])
                            >
                                <label
                                    for="group_testResult"
                                    @class([
                                        'transition-300 h-[100%] w-1/2 rounded-full bg-white has-[:checked]:translate-x-full',
                                        'cursor-not-allowed' => $this->test->status === 'activated',
                                        'cursor-pointer' => $this->test->status !== 'activated',
                                    ])
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        name="group_testResult"
                                        id="group_testResult"
                                        wire:model="is_show_test_result"
                                        {{ $this->test->status === 'activated' ? 'disabled' : '' }}
                                    />
                                </label>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex w-1/2 flex-1 flex-col gap-2" wire:show="show_test_location" wire:cloak>
                    <p class="mb-[10px] text-[14px] font-semibold">{{ __('Lokasi Tes') }}</p>

                    <x-forms.text-input
                        type="text"
                        id="test_location"
                        name="test_location"
                        class="mt-1"
                        wire:model="test_location"
                        :disabled="$this->test->status==='activated'"
                    />
                </div>

                <div class="flex w-1/2 flex-col gap-2" x-data="{ isDropdownOpen: false }">
                    <p class="mb-[10px] text-[14px] font-semibold">{{ __('Perhitungan Tes') }}</p>

                    <livewire:components.selectbox
                        :data_source="$test_calculation_type"
                        :selected_option="$selected_test_calculation_type->name"
                        :disabled="$this->test->status==='activated'"
                    />
                </div>
            </div>
        </div>

        <div class="w-full">
            <p class="text-lg font-semibold">{{ __('Kategori Tes') }}</p>
            <p class="mt-[10px] text-xs text-[#1F2937]">
                {{ __('Pilih kategori tes yang tersedia dan masukan subtes pada setiap komponen yang ada di kategori tes ini') }}
            </p>

            <div
                class="mt-[20px] h-fit w-full border border-light-blue bg-[#D9ECFB] p-[30px]"
                x-data="{ isDropdownOpen: false }"
            >
                <p class="mb-[10px] text-[14px] font-semibold">{{ __('Pilih Kategori') }}</p>

                <livewire:components.selectbox
                    :data_source="$list_of_test_category"
                    :disabled="$this->test->status === 'activated'"
                    :selected_option="$selected_test_category->name"
                />

                <div class="mb-[30px] mt-[35px] flex w-full items-center gap-x-4 text-blue-ui">
                    <span class="h-[1px] w-full bg-blue-ui"></span>
                    <p class="text-base font-medium">{{ __('Subtes') }}</p>
                    <span class="h-[1px] w-full bg-blue-ui"></span>
                </div>

                @if (empty($this->list_of_component))
                    <div class="flex items-center justify-center rounded-md border-2 border-dotted border-blue-ui p-4">
                        <span class="text-gray-500">{{ __('Silahkan pilih Tes Kategori') }}</span>
                    </div>
                @endif

                @if (! empty($this->list_of_component))
                    <div class="flex w-full flex-col gap-4">
                        @foreach ($this->list_of_component as $index => $component)
                            <div
                                class="w-full"
                                wire:key="component-{{ $component->id }}"
                                x-data="{ isCollapsed: false }"
                            >
                                <div
                                    class="flex w-full cursor-pointer justify-between ps-[16px]"
                                    x-on:click="isCollapsed = ! isCollapsed"
                                >
                                    <p
                                        class="{{ ! empty($component->subtest) ? 'text-blue-ui' : 'text-secondary-gray' }} text-[15px] font-medium"
                                    >
                                        {{ $component->name }}
                                    </p>

                                    @if (! empty($component->subtest))
                                        <div
                                            :class="isCollapsed ?'rotate-90 transition-300' : 'rotate-0 transition-300'"
                                            class="transition-300 p-2 hover:rounded-full hover:bg-blue-300"
                                        >
                                            <x-icon-chevron-right
                                                class="transition-300 h-6 w-6 cursor-pointer text-[#1F2937]"
                                            />
                                        </div>
                                    @endif

                                    @if (empty($component->subtest))
                                        <div
                                            class="transition-300 p-2 hover:rounded-full hover:bg-blue-300"
                                            wire:click="modalHandler('selectSubtestModal', false, '{{ $component->id }}')"
                                        >
                                            <x-icon-plus class="transition-300 h-6 w-6 cursor-pointer text-[#1F2937]" />
                                        </div>
                                    @endif
                                </div>

                                <hr class="my-2 border-light-blue" />

                                @if (! empty($component->subtest))
                                    <div
                                        x-show="isCollapsed"
                                        class="mt-5 h-[220px] max-h-[220px] w-full flex-col rounded-lg border border-white bg-[#E6F4FF] p-4"
                                    >
                                        <div class="flex w-full justify-between">
                                            <div>
                                                <p class="text-xs">{{ __('Alat Ukur') }}</p>
                                                <p class="text-lg font-semibold">{{ $component->subtest->title }}</p>
                                            </div>
                                            <div class="flex gap-x-5">
                                                <div
                                                    @class([
                                                        'cursor-not-allowed' => $this->test->status === 'activated',
                                                        'cursor-pointer' => $this->test->status === 'deactivated',
                                                    ])
                                                >
                                                    <x-icon-trash-2
                                                        class="h-6 w-6 text-solid-red"
                                                        wire:click="showModalDeleteSubtestComponent('{{$index}}')"
                                                    />
                                                </div>
                                                <div
                                                    @class([
                                                        'cursor-not-allowed' => $this->test->status === 'activated',
                                                        'cursor-pointer' => $this->test->status === 'deactivated',
                                                    ])
                                                    wire:click="modalHandler('selectSubtestModal', false, '{{ $component->id }}')"
                                                >
                                                    <x-icon-pencil-line class="h-6 w-6 text-[#1F2937]" />
                                                </div>
                                            </div>
                                        </div>

                                        <div
                                            class="grid max-h-fit min-h-[200px] w-full grid-cols-[2fr_1fr] gap-x-20 pt-5"
                                        >
                                            <div class="grid w-full grid-cols-3 gap-[20px]">
                                                <div>
                                                    <p class="text-xs">{{ __('Tipe Soal') }}</p>
                                                    <p class="text-sm font-medium">
                                                        {{ $component->subtest->measuring_instrument[0]->type }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-xs">{{ __('Jumlah Soal') }}</p>
                                                    <p class="text-sm font-medium">
                                                        {{ $component->subtest->number_of_questions }}
                                                        {{ __('Soal') }}
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-xs">{{ __('Waktu Pengerjaan Subtes') }}</p>
                                                    <p class="text-sm font-medium">
                                                        {{ $component->subtest->duration }} {{ __('Menit') }}
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex w-full flex-1 flex-col">
                                                <div class="flex h-full w-full flex-col">
                                                    <div class="flex w-full justify-between">
                                                        <p
                                                            class="font-quicksand text-[15px] font-semibold text-[#1F2937]"
                                                        >
                                                            {{ __('Opsi Tes') }}
                                                        </p>
                                                    </div>

                                                    <div class="flex flex-col justify-center">
                                                        @if ($component->subtest->is_random_questions)
                                                            <div class="mt-2 flex gap-x-3">
                                                                <x-icon-check class="text-[#2563EB]" />
                                                                <p class="text-xs text-[#1F2937]">
                                                                    {{ __('Acak Soal Otomatis') }}
                                                                </p>
                                                            </div>
                                                        @endif

                                                        @if ($component->subtest->is_back_to_previous_question)
                                                            <div class="flex gap-x-3 py-[5px]">
                                                                <x-icon-check class="text-[#2563EB]" />
                                                                <p class="text-xs text-[#1F2937]">
                                                                    {{ __('Kembali ke Pertanyaan Sebelumnya') }}
                                                                </p>
                                                            </div>
                                                        @endif

                                                        @if ($component->subtest->is_random_answers)
                                                            <div class="flex gap-x-3 py-[5px]">
                                                                <x-icon-check class="text-[#2563EB]" />
                                                                <p class="text-xs text-[#1F2937]">
                                                                    {{ __('Acak Jawaban Otomatis') }}
                                                                </p>
                                                            </div>
                                                        @endif

                                                        @if ($component->subtest->is_have_time_limit)
                                                            <div class="flex gap-x-3 py-[5px]">
                                                                <x-icon-check class="text-[#2563EB]" />
                                                                <p class="text-xs text-[#1F2937]">
                                                                    {{ __('Batasi Waktu Pengerjaan') }}
                                                                </p>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($showTestComponentValidationMessage)
                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                    {{ __('Silahkan isi subtes yang masih kosong') }}
                </p>
            @endif
        </div>

        <div class="flex gap-8">
            <div class="flex items-center">
                <x-buttons.primary-button
                    type="button"
                    disabled="{{ $this->activateInformedConsent() }}"
                    wire:click="showInformedSubtestModal"
                    class="transition-300 w-full rounded-lg bg-gray-100 px-3 py-3 text-[15px] text-secondary-gray hover:bg-gray-200"
                >
                    {{ __('Pengaturan Persetujuan Terinformasi') }}
                </x-buttons.primary-button>
            </div>

            <div class="flex-1 text-sm">
                <p>
                    Pengaturan ini memungkinkan pembuat tes untuk menampilkan persetujuan bagi peserta dengan kondisi
                    tertentu. Pembuat tes dapat menentukan setelah subtes mana persetujuan akan muncul.
                </p>
                <p>Contoh:</p>
                <ul class="list-inside list-disc marker:text-secondary-gray">
                    <li class="pl-4">
                        Jika peserta memilih opsi pertama, mereka akan diarahkan ke
                        <strong>Subtes A.</strong>
                    </li>
                    <li class="pl-4">
                        Jika peserta memilih opsi kedua, mereka akan diarahkan ke
                        <strong>Subtes B.</strong>
                    </li>
                </ul>
                <p>
                    Pastikan pengaturan ini diatur sesuai dengan kebutuhan agar peserta mendapatkan pengalaman yang
                    sesuai.
                </p>
            </div>
        </div>

        @if (! empty($this->informed_consent))
            <div>
                <hr class="my-5" />
                <div class="flex flex-col gap-2">
                    @foreach ($this->informed_consent as $index => $informed_consent)
                        <div
                            class="flex w-full justify-between rounded-lg border border-light-blue bg-[#D9ECFB] p-[10px]"
                        >
                            <p class="text-sm font-semibold">{{ $informed_consent->name }}</p>

                            <x-icon-trash-2
                                class="h-6 w-6 cursor-pointer text-solid-red"
                                wire:click="removeInformedConsent('{{ $index }}')"
                            />
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mb-5 flex gap-2">
            <x-buttons.primary-button
                type="button"
                wire:click="save"
                disabled="{{ $this->test->status === 'activated' ? true : false }}"
                class="transition-300 w-fit rounded-lg bg-blue-ui px-3 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
            >
                {{ __('Ubah Tes') }}
            </x-buttons.primary-button>
            <x-buttons.primary-button
                type="button"
                :disabled="false"
                wire:click="cancel"
                class="transition-300 w-fit rounded-md border-none bg-transparent px-3 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
            >
                {{ __('Batal') }}
            </x-buttons.primary-button>
        </div>

        @if ($this->selectSubtestModal)
            <div
                class="fixed left-0 top-0 z-10 flex h-screen w-screen items-center justify-center bg-black/40"
                wire:click="modalHandler('selectSubtestModal')"
            >
                <div
                    class="{{ count($this->list_of_subtest) <= 2 ? 'h-auto' : 'h-[70%]' }} flex w-[70%] flex-col rounded-xl bg-white px-[30px] py-[30px]"
                    onclick="event.stopPropagation()"
                >
                    <div class="mb-4 flex w-full items-center justify-between">
                        <p class="font-quicksand text-2xl font-semibold text-[#1F2937]">{{ __('Pilih Subtes') }}</p>
                        <div class="flex h-fit gap-x-5">
                            <livewire:components.search placeholder="{{ __('Cari Nama Subtes') }}" />
                            <x-buttons.primary-button
                                type="button"
                                :disabled="false"
                                class="transition-300 mr-[10px] h-full w-fit whitespace-nowrap rounded-lg bg-blue-ui px-3 py-[9.5px] text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                                wire:click="modalHandler('addSubtestModal' , 'selectSubtestModal', '{{ $this->component_id }}')"
                            >
                                {{ __('Tambah Subtes') }}
                            </x-buttons.primary-button>
                        </div>
                    </div>
                    <div class="thin-scrollbar flex w-full flex-1 flex-col gap-y-5 overflow-y-auto">
                        @foreach ($this->list_of_subtest as $index => $subtest)
                            <div
                                class="grid max-h-fit min-h-[200px] w-full grid-cols-[2fr_1fr] gap-x-20 rounded-[20px] border p-7 hover:bg-soft-blue-ui"
                            >
                                <div class="flex min-w-[300px] max-w-[700px] flex-col gap-y-4">
                                    <p class="max-w-[700px] truncate font-quicksand text-lg font-semibold">
                                        <span class="text-blue-ui">{{ $subtest->title }}</span>
                                        : {{ $subtest->measuring_instrument[0]->name }}
                                    </p>

                                    <div class="grid w-full grid-cols-3 gap-[20px]">
                                        <div>
                                            <p class="text-xs">{{ __('Tipe Soal') }}</p>
                                            <p class="text-sm font-medium">
                                                {{ $subtest->measuring_instrument[0]->type }}
                                            </p>
                                        </div>
                                        <div>
                                            <p class="text-xs">{{ __('Jumlah Soal') }}</p>
                                            <p class="text-sm font-medium">
                                                {{ $subtest->number_of_questions }} {{ __('Soal') }}
                                            </p>
                                        </div>
                                        <div>
                                            <p class="text-xs">{{ __('Waktu Pengerjaan') }}</p>
                                            <p class="text-sm font-medium">
                                                {{ $subtest->duration }} {{ __('Menit') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex w-full flex-1 flex-col">
                                    <div class="flex h-full w-full flex-col">
                                        <div class="flex w-full justify-between">
                                            <p class="font-quicksand text-[15px] font-semibold text-[#1F2937]">
                                                {{ __('Opsi Tes') }}
                                            </p>
                                            <button
                                                class="transition-300 rounded-lg border border-blue-ui px-4 py-1 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                                                wire:click="selectSubtest('{{ json_encode($subtest) }}')"
                                            >
                                                {{ __('Pilih') }}
                                            </button>
                                        </div>

                                        <div class="flex flex-col justify-center">
                                            @if ($subtest->is_random_questions)
                                                <div class="mt-5 flex gap-x-3 py-[5px]">
                                                    <x-icon-check class="text-[#2563EB]" />
                                                    <p class="text-xs text-[#1F2937]">
                                                        {{ __('Acak Soal Otomatis') }}
                                                    </p>
                                                </div>
                                            @endif

                                            @if ($subtest->is_back_to_previous_question)
                                                <div class="flex gap-x-3 py-[5px]">
                                                    <x-icon-check class="text-[#2563EB]" />
                                                    <p class="text-xs text-[#1F2937]">
                                                        {{ __('Kembali ke Pertanyaan Sebelumnya') }}
                                                    </p>
                                                </div>
                                            @endif

                                            @if ($subtest->is_random_answers)
                                                <div class="flex gap-x-3 py-[5px]">
                                                    <x-icon-check class="text-[#2563EB]" />
                                                    <p class="text-xs text-[#1F2937]">
                                                        {{ __('Acak Jawaban Otomatis') }}
                                                    </p>
                                                </div>
                                            @endif

                                            @if ($subtest->is_have_time_limit)
                                                <div class="flex gap-x-3 py-[5px]">
                                                    <x-icon-check class="text-[#2563EB]" />
                                                    <p class="text-xs text-[#1F2937]">
                                                        {{ __('Batasi Waktu Pengerjaan') }}
                                                    </p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div>
                                        <div class="flex flex-1 items-end justify-end gap-4">
                                            @if (! $subtest->is_designed_by_admin)
                                                <div wire:click="showModalDeleteSubtest('{{ $subtest->id }}')">
                                                    <x-icon-trash-2 class="h-6 w-6 cursor-pointer text-solid-red" />
                                                </div>
                                            @endif

                                            <div wire:click="showModalEditSubtest('{{ json_encode($subtest) }}')">
                                                <x-icon-pencil-line class="h-6 w-6 cursor-pointer text-[#1F2937]" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- ================= ADD SUBTEST MODAL ================= --}}
        @if ($this->addSubtestModal)
            <div class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center bg-black/40">
                <div
                    class="thin-scrollbar flex h-[70%] w-[70%] flex-col overflow-y-auto rounded-[20px] bg-white px-[30px] py-[30px]"
                    onclick="event.stopPropagation()"
                >
                    <div class="pb-5">
                        <p class="font-quicksand text-2xl font-semibold text-[#1F2937]">{{ __('Buat Subtes') }}</p>
                    </div>
                    <div>
                        <x-forms.input-label for="subtest_name" :value="__('Nama Subtes')" />
                        <input
                            type="text"
                            name="subtest_name"
                            id="subtest_name"
                            autocomplete="off"
                            wire:model.live="subtest_name"
                            class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm text-secondary-gray shadow-text-input"
                        />
                        <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                            @error('subtest_name')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div>
                        <p class="mt-5 text-sm font-medium text-[#1F2937]">{{ __('Komponen') }}</p>
                        <x-forms.text-input
                            type="text"
                            id="test_component"
                            name="test_component"
                            class="mt-1 cursor-not-allowed"
                            readonly
                            value="{{ $this->selected_test_component }}"
                        />
                    </div>
                    @if ($this->selected_test_component !== '')
                        <div class="mt-5 w-full shrink-0 rounded-2xl border border-light-blue bg-[#D9ECFB] p-5">
                            <div class="flex w-full">
                                <span class="flex-1 text-sm font-semibold text-[#1F2937]">{{ __('Alat Ukur') }}</span>
                                <span class="flex-1 text-sm font-semibold text-[#1F2937]">{{ __('Tipe Soal') }}</span>
                            </div>
                            <div class="mt-2 flex w-full gap-x-5">
                                <div class="flex-1">
                                    <livewire:components.selectbox
                                        :data_source="$list_of_measuring_instrument"
                                        :selected_option="$selected_measuring_instrument->name"
                                    />
                                </div>
                                <div class="flex flex-1 items-center gap-2">
                                    <input
                                        type="text"
                                        name="test_name"
                                        id="test_name"
                                        disabled
                                        wire:model="question_type"
                                        class="w-full select-none rounded-lg border border-gray-200 bg-[#F8FAFC] px-4 py-2.5 text-sm text-secondary-gray shadow-text-input"
                                    />

                                    <x-icon-plus
                                        class="h-8 w-8 {{$this->selected_measuring_instrument->id === '' ? 'cursor-not-allowed' : 'cursor-pointer'}} text-[#14B8A6]"
                                        wire:click="addTargetMeasuringInstrument"
                                    />
                                </div>
                            </div>

                            @if ($this->targeted_measuring_instrument)
                                @foreach ($this->targeted_measuring_instrument as $index => $measuring_instrument)
                                    <div class="mt-4 flex w-full gap-x-5 text-sm">
                                        <div class="w-full flex-1">
                                            <p class="pl-4">{{ $measuring_instrument->name }}</p>
                                            <div>
                                                <hr class="my-3 border-light-blue" />
                                                <span class="pl-4 text-secondary-gray">
                                                    {{ __('Total soal:') }}
                                                    {{ $measuring_instrument->total_question }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex w-full flex-1">
                                            <div class="w-full">
                                                <p class="pl-4">{{ $measuring_instrument->question_type }}</p>
                                                <hr class="my-3 border-light-blue" />
                                            </div>
                                            <x-icon-trash-2
                                                class="h-6 w-6 cursor-pointer text-solid-red"
                                                wire:click="showModalDeleteMeasuringInstrument('{{ $index }}')"
                                            />
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        @if (empty($this->targeted_measuring_instrument))
                            <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                                {{ __('Silahkan pilih Alat Ukur') }}
                            </span>
                        @endif
                    @endif

                    <div>
                        <p class="mt-5 text-sm font-medium text-[#1F2937]">{{ __('Perhitungan Tes') }}</p>
                        <x-forms.text-input
                            type="text"
                            id="test_calculation_type"
                            name="test_calculation_type"
                            class="mt-1 cursor-not-allowed"
                            readonly
                            value="{{ $this->selected_test_calculation_type->name }}"
                        />
                    </div>

                    <div class="mt-5 w-full shrink-0 rounded-2xl border border-light-blue bg-[#D9ECFB] p-5">
                        <div class="flex w-full">
                            <span class="flex-1 text-sm font-semibold text-[#1F2937]">{{ __('Norma') }}</span>
                            <span class="flex-1 text-sm font-semibold text-[#1F2937]">{{ __('Ukuran') }}</span>
                        </div>
                        <div class="mt-2 flex w-full gap-x-5">
                            <div class="flex-1">
                                <livewire:components.selectbox
                                    :data_source="$list_of_norm"
                                    :selected_option="$selected_norm->name"
                                    disabled="{{ empty($this->targeted_measuring_instrument) }}"
                                />
                            </div>
                            <div class="flex flex-1 items-center">
                                <input
                                    type="text"
                                    name="norm_indicator"
                                    id="norm_indicator"
                                    disabled
                                    wire:model="norm_indicator"
                                    class="w-full select-none rounded-lg border border-gray-200 bg-[#F8FAFC] px-4 py-2.5 text-sm text-secondary-gray shadow-text-input"
                                />
                            </div>
                        </div>

                        @if ($this->targeted_norm !== null)
                            <div class="mt-4 flex w-full gap-x-5 text-sm">
                                <div class="w-full flex-1">
                                    <p class="pl-4">{{ $this->targeted_norm->name }}</p>
                                    <hr class="my-3 border-light-blue" />
                                </div>
                                <div class="flex w-full flex-1">
                                    <div class="w-full">
                                        <p class="pl-4">{{ $this->targeted_norm->indicator }}</p>
                                        <hr class="my-3 border-light-blue" />
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mb-[30px] mt-[35px] flex w-full items-center gap-x-4 text-secondary-gray">
                        <span class="h-[1px] w-full bg-secondary-gray"></span>
                        <p class="text-base font-medium">{{ __('Pengaturan') }}</p>
                        <span class="h-[1px] w-full bg-secondary-gray"></span>
                    </div>

                    <div class="mb-5 flex w-full gap-5">
                        <div class="flex flex-1 justify-between border-b pb-5">
                            <div>
                                <p class="text-[14px] font-semibold">{{ __('Acak Jawaban Otomatis') }}</p>
                                <span class="text-xs text-secondary-gray">
                                    {{ __('Urutan jawaban antar peserta satu dengan yang lain tidak sama') }}
                                </span>
                            </div>
                            <label
                                for="random_question_checkbox"
                                class="transition-300 {{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                            >
                                <label
                                    for="random_question_checkbox"
                                    class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model="is_random_answers"
                                        name="random_question_checkbox"
                                        id="random_question_checkbox"
                                    />
                                </label>
                            </label>
                        </div>
                        <div class="flex flex-1 justify-between border-b pb-5">
                            <p class="text-[14px] font-semibold">{{ __('Kembali ke Pertanyaan Sebelumnya') }}</p>
                            <label
                                for="back_to_previous_question_checkbox"
                                class="transition-300 {{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                            >
                                <label
                                    for="back_to_previous_question_checkbox"
                                    class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model="is_back_to_previous_question"
                                        name="back_to_previous_question_checkbox"
                                        id="back_to_previous_question_checkbox"
                                    />
                                </label>
                            </label>
                        </div>
                    </div>
                    <div class="mb-5 flex w-full gap-5">
                        <div class="flex flex-1 justify-between border-b pb-5">
                            <div>
                                <p class="text-[14px] font-semibold">{{ __('Acak Soal Otomatis') }}</p>
                                <span class="text-xs text-secondary-gray">
                                    {{ __('Urutan soal tampil antar peserta satu dengan yang lain tidak sama') }}
                                </span>
                            </div>
                            <label
                                for="random_answer_checkbox"
                                class="transition-300 {{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                            >
                                <label
                                    for="random_answer_checkbox"
                                    class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model="is_random_questions"
                                        name="random_answer_checkbox"
                                        id="random_answer_checkbox"
                                    />
                                </label>
                            </label>
                        </div>
                        <div class="flex flex-1 justify-between border-b pb-5">
                            <p class="text-[14px] font-semibold">{{ __('Batasi Waktu Pengerjaan Subtes') }}</p>
                            <label
                                for="limit_duration_checkbox"
                                class="transition-300 {{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                            >
                                <label
                                    for="limit_duration_checkbox"
                                    class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model="is_have_time_limit"
                                        name="limit_duration_checkbox"
                                        id="limit_duration_checkbox"
                                    />
                                </label>
                            </label>
                        </div>
                    </div>

                    <div class="flex gap-5">
                        <div class="flex w-full flex-col gap-5">
                            <div class="flex gap-[10px]">
                                <div>
                                    <x-forms.input-label for="total_question" :value="__('Jumlah Soal')" />
                                    <input
                                        type="text"
                                        onkeypress="return /[0-9]/i.test(event.key)"
                                        name="total_question"
                                        id="total_question"
                                        autocomplete="off"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model="subtest_total_question"
                                        class="{{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-text' }} mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input"
                                    />
                                    <x-forms.input-error
                                        :messages="$errors->get('subtest_total_question')"
                                        class="mt-2"
                                    />
                                </div>
                                <div>
                                    <x-forms.input-label
                                        for="total_question"
                                        :value="__('Jumlah Waktu Pengerjaan Subtes (Menit)')"
                                    />
                                    <input
                                        type="text"
                                        onkeypress="return /[0-9]/i.test(event.key)"
                                        name="total_duration"
                                        id="total_duration"
                                        autocomplete="off"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model.live="total_subtest_duration"
                                        class="{{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-text' }} mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input"
                                    />
                                    <x-forms.input-error
                                        :messages="$errors->get('total_subtest_duration')"
                                        class="mt-2"
                                    />
                                </div>
                            </div>

                            @if (str_contains($this->measuring_instrument_code, 'MIMC') || str_contains($this->measuring_instrument_code, 'MIES') || str_contains($this->measuring_instrument_code, 'MIMI'))
                                <div class="flex gap-[10px]">
                                    <div>
                                        <x-forms.input-label for="total_easy_questions" :value="__('Level Mudah')" />
                                        <input
                                            type="text"
                                            onkeypress="return /[0-9]/i.test(event.key)"
                                            name="total_easy_questions"
                                            id="total_easy_questions"
                                            autocomplete="off"
                                            {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                            wire:model.live="total_subtest_easy_questions"
                                            class="{{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-text' }} mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input"
                                        />
                                        <x-forms.input-error
                                            :messages="$errors->get('total_subtest_easy_questions')"
                                            class="mt-2"
                                        />
                                    </div>
                                    <div>
                                        <x-forms.input-label
                                            for="total_medium_questions"
                                            :value="__('Level Sedang')"
                                        />
                                        <input
                                            type="text"
                                            onkeypress="return /[0-9]/i.test(event.key)"
                                            name="total_medium_questions"
                                            id="total_medium_questions"
                                            autocomplete="off"
                                            {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                            wire:model.live="total_subtest_medium_questions"
                                            class="{{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-text' }} mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input"
                                        />
                                        <x-forms.input-error
                                            :messages="$errors->get('total_subtest_medium_questions')"
                                            class="mt-2"
                                        />
                                    </div>
                                    <div>
                                        <x-forms.input-label for="total_hard_questions" :value="__('Level Sulit')" />
                                        <input
                                            type="text"
                                            onkeypress="return /[0-9]/i.test(event.key)"
                                            name="total_hard_questions"
                                            id="total_hard_questions"
                                            autocomplete="off"
                                            {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                            wire:model.live="total_subtest_hard_questions"
                                            class="{{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-text' }} mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input"
                                        />
                                        <x-forms.input-error
                                            :messages="$errors->get('total_subtest_hard_questions')"
                                            class="mt-2"
                                        />
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="py-5">
                        <hr />
                    </div>

                    <div class="flex gap-2">
                        <x-buttons.primary-button
                            wire:loading.attr="disabled"
                            class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                            wire:click="saveSubtest"
                        >
                            {{ __('Simpan Subtes') }}
                        </x-buttons.primary-button>

                        <x-buttons.primary-button
                            class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                            wire:click="cancelSubtest"
                        >
                            {{ __('Batal') }}
                        </x-buttons.primary-button>
                    </div>
                </div>
            </div>
        @endif

        {{-- ================= EDIT SUBTEST  MODAL ================= --}}
        @if ($this->editSubtestModal)
            <div class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center">
                <div
                    class="thin-scrollbar flex h-[70%] w-[70%] flex-col overflow-y-auto rounded-[20px] bg-white px-[30px] py-[30px]"
                    onclick="event.stopPropagation()"
                >
                    <div class="pb-5">
                        <p class="font-quicksand text-2xl font-semibold text-[#1F2937]">{{ __('Edit Subtes') }}</p>
                    </div>
                    <div>
                        <x-forms.input-label for="subtest_name" :value="__('Nama Subtes')" />
                        <input
                            type="text"
                            name="subtest_name"
                            id="subtest_name"
                            autocomplete="off"
                            wire:model.live="subtest_name"
                            class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm text-secondary-gray shadow-text-input"
                        />
                        <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                            @error('subtest_name')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div>
                        <p class="mt-5 text-sm font-medium text-[#1F2937]">{{ __('Komponen') }}</p>
                        <x-forms.text-input
                            type="text"
                            id="test_component"
                            name="test_component"
                            class="mt-1 cursor-not-allowed"
                            readonly
                            value="{{ $this->selected_test_component }}"
                        />
                    </div>

                    @if ($this->selected_test_component !== '')
                        <div class="mt-5 w-full shrink-0 rounded-2xl border border-light-blue bg-[#D9ECFB] p-5">
                            <div class="flex w-full">
                                <span class="flex-1 text-sm font-semibold text-[#1F2937]">{{ __('Alat Ukur') }}</span>
                                <span class="flex-1 text-sm font-semibold text-[#1F2937]">{{ __('Tipe Soal') }}</span>
                            </div>
                            <div class="mt-2 flex w-full gap-x-5">
                                <div class="flex-1">
                                    <livewire:components.selectbox
                                        :data_source="$list_of_measuring_instrument"
                                        :selected_option="$selected_measuring_instrument->name"
                                    />
                                </div>
                                <div class="flex flex-1 items-center gap-2">
                                    <input
                                        type="text"
                                        name="test_name"
                                        id="test_name"
                                        disabled
                                        wire:model="question_type"
                                        class="w-full select-none rounded-lg border border-gray-200 bg-[#F8FAFC] px-4 py-2.5 text-sm text-secondary-gray shadow-text-input"
                                    />

                                    <x-icon-plus
                                        class="h-8 w-8  text-[#14B8A6] {{ $this->selected_measuring_instrument->id === '' ? 'cursor-not-allowed' : 'cursor-pointer' }} "
                                        wire:click="addTargetMeasuringInstrument"
                                    />
                                </div>
                            </div>

                            @if ($this->targeted_measuring_instrument)
                                @foreach ($this->targeted_measuring_instrument as $index => $measuring_instrument)
                                    <div class="mt-4 flex w-full gap-x-5 text-sm">
                                        <div class="w-full flex-1">
                                            <p class="pl-4">{{ $measuring_instrument->name }}</p>
                                            <div>
                                                <hr class="my-3 border-light-blue" />
                                                <span class="pl-4 text-secondary-gray">
                                                    {{ __('Total soal:') }}
                                                    {{ $measuring_instrument->total_question }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex w-full flex-1">
                                            <div class="w-full">
                                                <p class="pl-4">{{ $measuring_instrument->question_type }}</p>
                                                <hr class="my-3 border-light-blue" />
                                            </div>
                                            <x-icon-trash-2
                                                class="h-6 w-6 cursor-pointer text-solid-red"
                                                wire:click="showModalDeleteMeasuringInstrument('{{ $index }}')"
                                            />
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        @if (empty($this->targeted_measuring_instrument))
                            <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                                {{ __('Silahkan pilih Alat Ukur') }}
                            </span>
                        @endif
                    @endif

                    <div>
                        <p class="mt-5 text-sm font-medium text-[#1F2937]">{{ __('Perhitungan Tes') }}</p>
                        <x-forms.text-input
                            type="text"
                            id="test_calculation_type"
                            name="test_calculation_type"
                            class="mt-1 cursor-not-allowed"
                            readonly
                            value="{{ $this->selected_test_calculation_type->name }}"
                        />
                    </div>

                    <div class="mt-5 w-full shrink-0 rounded-2xl border border-light-blue bg-[#D9ECFB] p-5">
                        <div class="flex w-full">
                            <span class="flex-1 text-sm font-semibold text-[#1F2937]">{{ __('Norma') }}</span>
                            <span class="flex-1 text-sm font-semibold text-[#1F2937]">{{ __('Ukuran') }}</span>
                        </div>
                        <div class="mt-2 flex w-full gap-x-5">
                            <div class="flex-1">
                                <livewire:components.selectbox
                                    :data_source="$list_of_norm"
                                    :selected_option="$selected_norm->name"
                                    disabled="{{ empty($this->targeted_measuring_instrument) }}"
                                />
                            </div>
                            <div class="flex flex-1 items-center">
                                <input
                                    type="text"
                                    name="norm_indicator"
                                    id="norm_indicator"
                                    disabled
                                    wire:model="norm_indicator"
                                    class="w-full select-none rounded-lg border border-gray-200 bg-[#F8FAFC] px-4 py-2.5 text-sm text-secondary-gray shadow-text-input"
                                />
                            </div>
                        </div>

                        @if ($this->targeted_norm !== null)
                            <div class="mt-4 flex w-full gap-x-5 text-sm">
                                <div class="w-full flex-1">
                                    <p class="pl-4">{{ $this->targeted_norm->name }}</p>
                                    <hr class="my-3 border-light-blue" />
                                </div>
                                <div class="flex w-full flex-1">
                                    <div class="w-full">
                                        <p class="pl-4">{{ $this->targeted_norm->indicator }}</p>
                                        <hr class="my-3 border-light-blue" />
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mb-[30px] mt-[35px] flex w-full items-center gap-x-4 text-secondary-gray">
                        <span class="h-[1px] w-full bg-secondary-gray"></span>
                        <p class="text-base font-medium">{{ __('Pengaturan') }}</p>
                        <span class="h-[1px] w-full bg-secondary-gray"></span>
                    </div>

                    <div class="mb-5 flex w-full gap-5">
                        <div class="flex flex-1 justify-between border-b pb-5">
                            <div>
                                <p class="text-[14px] font-semibold">{{ __('Acak Jawaban Otomatis') }}</p>
                                <span class="text-xs text-secondary-gray">
                                    {{ __('Urutan jawaban antar peserta satu dengan yang lain tidak sama') }}
                                </span>
                            </div>
                            <label
                                for="random_question_checkbox"
                                class="transition-300 {{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                            >
                                <label
                                    for="random_question_checkbox"
                                    class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model="is_random_answers"
                                        name="random_question_checkbox"
                                        id="random_question_checkbox"
                                    />
                                </label>
                            </label>
                        </div>
                        <div class="flex flex-1 justify-between border-b pb-5">
                            <p class="text-[14px] font-semibold">{{ __('Kembali ke Pertanyaan Sebelumnya') }}</p>
                            <label
                                for="back_to_previous_question_checkbox"
                                class="transition-300 {{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                            >
                                <label
                                    for="back_to_previous_question_checkbox"
                                    class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model="is_back_to_previous_question"
                                        name="back_to_previous_question_checkbox"
                                        id="back_to_previous_question_checkbox"
                                    />
                                </label>
                            </label>
                        </div>
                    </div>
                    <div class="mb-5 flex w-full gap-5">
                        <div class="flex flex-1 justify-between border-b pb-5">
                            <div>
                                <p class="text-[14px] font-semibold">{{ __('Acak Soal Otomatis') }}</p>
                                <span class="text-xs text-secondary-gray">
                                    {{ __('Urutan soal tampil antar peserta satu dengan yang lain tidak sama') }}
                                </span>
                            </div>
                            <label
                                for="random_answer_checkbox"
                                class="transition-300 {{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                            >
                                <label
                                    for="random_answer_checkbox"
                                    class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model="is_random_questions"
                                        name="random_answer_checkbox"
                                        id="random_answer_checkbox"
                                    />
                                </label>
                            </label>
                        </div>
                        <div class="flex flex-1 justify-between border-b pb-5">
                            <p class="text-[14px] font-semibold">{{ __('Batasi Waktu Pengerjaan Subtes') }}</p>
                            <label
                                for="limit_duration_checkbox"
                                class="transition-300 {{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
                            >
                                <label
                                    for="limit_duration_checkbox"
                                    class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model="is_have_time_limit"
                                        name="limit_duration_checkbox"
                                        id="limit_duration_checkbox"
                                    />
                                </label>
                            </label>
                        </div>
                    </div>

                    <div class="flex gap-5">
                        <div class="flex w-full flex-col gap-5">
                            <div class="flex gap-[10px]">
                                <div>
                                    <x-forms.input-label for="total_question" :value="__('Jumlah Soal')" />
                                    <input
                                        type="text"
                                        onkeypress="return /[0-9]/i.test(event.key)"
                                        name="total_question"
                                        id="total_question"
                                        autocomplete="off"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model="subtest_total_question"
                                        class="{{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-text' }} mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input"
                                    />
                                    <x-forms.input-error
                                        :messages="$errors->get('subtest_total_question')"
                                        class="mt-2"
                                    />
                                </div>

                                <div>
                                    <x-forms.input-label
                                        for="total_question"
                                        :value="__('Jumlah Waktu Pengerjaan Subtes (menit)')"
                                    />
                                    <input
                                        type="text"
                                        onkeypress="return /[0-9]/i.test(event.key)"
                                        name="total_duration"
                                        id="total_duration"
                                        autocomplete="off"
                                        {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                        wire:model.live="total_subtest_duration"
                                        class="{{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-text' }} mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input"
                                    />
                                    <x-forms.input-error
                                        :messages="$errors->get('total_subtest_duration')"
                                        class="mt-2"
                                    />
                                </div>
                            </div>
                            @if (str_contains($this->measuring_instrument_code, 'MIMC') || str_contains($this->measuring_instrument_code, 'MIES') || str_contains($this->measuring_instrument_code, 'MIMI'))
                                <div class="flex gap-[10px]">
                                    <div>
                                        <x-forms.input-label for="total_easy_questions" :value="__('Level Mudah')" />
                                        <input
                                            type="text"
                                            onkeypress="return /[0-9]/i.test(event.key)"
                                            name="total_easy_questions"
                                            id="total_easy_questions"
                                            autocomplete="off"
                                            {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                            wire:model.live="total_subtest_easy_questions"
                                            class="{{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-text' }} mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input"
                                        />
                                        <x-forms.input-error
                                            :messages="$errors->get('total_subtest_easy_questions')"
                                            class="mt-2"
                                        />
                                    </div>
                                    <div>
                                        <x-forms.input-label
                                            for="total_medium_questions"
                                            :value="__('Level Sedang')"
                                        />
                                        <input
                                            type="text"
                                            onkeypress="return /[0-9]/i.test(event.key)"
                                            name="total_medium_questions"
                                            id="total_medium_questions"
                                            autocomplete="off"
                                            {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                            wire:model.live="total_subtest_medium_questions"
                                            class="{{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-text' }} mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input"
                                        />
                                        <x-forms.input-error
                                            :messages="$errors->get('total_subtest_medium_questions')"
                                            class="mt-2"
                                        />
                                    </div>
                                    <div>
                                        <x-forms.input-label for="total_hard_questions" :value="__('Level Sulit')" />
                                        <input
                                            type="text"
                                            onkeypress="return /[0-9]/i.test(event.key)"
                                            name="total_hard_questions"
                                            id="total_hard_questions"
                                            autocomplete="off"
                                            {{ empty($this->targeted_measuring_instrument) ? 'disabled' : '' }}
                                            wire:model.live="total_subtest_hard_questions"
                                            class="{{ empty($this->targeted_measuring_instrument) ? 'cursor-not-allowed' : 'cursor-text' }} mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 text-sm shadow-text-input"
                                        />
                                        <x-forms.input-error
                                            :messages="$errors->get('total_subtest_hard_questions')"
                                            class="mt-2"
                                        />
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="py-5">
                        <hr />
                    </div>

                    <div class="flex gap-2">
                        <x-buttons.primary-button
                            type="button"
                            wire:loading.attr="disabled"
                            class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                            wire:click="editSubtest"
                        >
                            {{ __('Simpan Subtes') }}
                        </x-buttons.primary-button>

                        <x-buttons.primary-button
                            class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                            wire:click="cancelSubtest"
                        >
                            {{ __('Batal') }}
                        </x-buttons.primary-button>
                    </div>
                </div>
            </div>
        @endif

        {{-- ================= INFORMED SUBTEST  MODAL ================= --}}
        <div
            wire:show="show_informed_subtest_modal"
            wire:cloak
            class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center bg-black/40"
        >
            <div
                class="thin-scrollbar flex h-[70%] w-[70%] flex-col gap-8 overflow-y-auto rounded-[20px] bg-soft-blue-ui px-[30px] py-[30px]"
            >
                <div>
                    <p class="font-quicksand text-2xl font-semibold text-[#1F2937]">
                        {{ __('Pengaturan Persetujuan Terinformasi') }}
                    </p>

                    <div class="text-sm">
                        <p>
                            Pengaturan ini memungkinkan pembuat tes untuk menampilkan persetujuan bagi peserta dengan
                            kondisi tertentu. Pembuat tes dapat menentukan setelah subtes mana persetujuan akan muncul.
                        </p>
                        <p>Contoh:</p>
                        <ul class="list-inside list-disc marker:text-secondary-gray">
                            <li class="pl-4">
                                Jika peserta memilih opsi pertama, mereka akan diarahkan ke
                                <strong>Subtes A.</strong>
                            </li>
                            <li class="pl-4">
                                Jika peserta memilih opsi kedua, mereka akan diarahkan ke
                                <strong>Subtes B.</strong>
                            </li>
                        </ul>
                        <p>
                            Pastikan pengaturan ini diatur sesuai dengan kebutuhan agar peserta mendapatkan pengalaman
                            yang sesuai.
                        </p>
                    </div>
                </div>

                <div>
                    <p class="mb-[10px] text-[14px] font-semibold">
                        {{ __('Persetujuan Terinformasi ini tampil setelah peserta tes mengerjakan subtes') }}
                    </p>
                    @if (! empty($this->list_of_component))
                        <livewire:components.selectbox
                            :data_source="$all_selected_subtests"
                            :selected_option="$selected_subtest->name"
                        />
                    @endif
                </div>

                <div class="flex flex-col gap-2">
                    <p class="text-sm font-semibold">{{ __('Pertanyaan') }}</p>

                    <x-tiptap-editor
                        wire:model="informed_question"
                        isShowAttachment="$isShowAttachment"
                    ></x-tiptap-editor>
                </div>

                <div class="w-full flex-col">
                    <p class="mb-[10px] text-sm font-semibold">{{ __('Pilihan Jawaban') }}</p>

                    @foreach ($inputs as $index => $input)
                        <div class="mb-2 flex items-center space-x-2" wire:key="input-{{ $input->id }}">
                            <input
                                type="text"
                                wire:model.defer="inputs.{{ $index }}.text"
                                class="w-full flex-1 rounded-lg border border-gray-300 text-sm font-medium text-gray-600"
                            />

                            @if ($this->all_selected_subtests)
                                <div class="flex-1">
                                    <div x-data="{ isSelectBoxOpen: false }">
                                        <div
                                            x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                            class="relative flex h-[47px] w-full items-center justify-between gap-2 rounded-lg border bg-white px-4 text-sm font-medium text-secondary-gray"
                                        >
                                            <p>{{ $selected_dynamic_subtest[$index]->name }}</p>

                                            <ul
                                                wire:key="subtest-{{ $index }}"
                                                class="medium-scrollbar absolute left-0 top-[45px] z-40 flex max-h-[250px] min-h-fit w-full cursor-pointer flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                                x-show="isSelectBoxOpen"
                                            >
                                                @foreach ($this->all_selected_subtests as $item)
                                                    <li
                                                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                                        wire:click="selectDynamicSubtest('{{ $index }}', '{{ $item->id }}', '{{ $item->name }}', '{{ $item->type }}')"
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

                            @if ($index === count($inputs) - 1)
                                <x-buttons.primary-button
                                    wire:click="addInput({{ $index }})"
                                    class="border-none bg-blue-ui bg-transparent"
                                >
                                    <x-icon-plus class="h-[34px] w-[34px] text-gray-700" />
                                </x-buttons.primary-button>
                            @else
                                <x-buttons.primary-button
                                    wire:click.prevent="removeInput({{ $index }})"
                                    class="border-none bg-transparent"
                                >
                                    <x-icon-minus-circle class="cursor-pointer text-medium-red" />
                                </x-buttons.primary-button>
                            @endif
                        </div>
                    @endforeach

                    {{--
                        @if ($showTextValidationMessage)
                        <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                        {{ __('Silahkan isi jawaban yang masih kosong') }}
                        </p>
                        @endif
                    --}}
                </div>

                <div class="flex gap-2">
                    <x-buttons.primary-button
                        type="button"
                        wire:loading.attr="disabled"
                        class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                        wire:click="saveInformedSubtest"
                    >
                        {{ __('Simpan') }}
                    </x-buttons.primary-button>

                    <x-buttons.primary-button
                        class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                        wire:click="cancelInformedSubtest"
                    >
                        {{ __('Batal') }}
                    </x-buttons.primary-button>
                </div>
            </div>
        </div>
    </div>

    @if ($this->isDeleteSubtestComponentModalOpen)
        <livewire:components.delete-modal
            title="{{ __('Subtes') }}"
            message="{{ __('Subtes') }}"
            data="subtest-component"
        />
    @endif

    @if ($this->isDeleteMeasuringModalOpen)
        <livewire:components.delete-modal
            title="{{ __('Alat Ukur') }}"
            message="{{ __('Alat Ukur') }}"
            data="measuring-instrument"
        />
    @endif

    @if ($this->isDeleteSubtestModalOpen)
        <livewire:components.delete-modal title="{{ __('Subtes') }}" message="{{ __('Subtes') }}" data="subtest" />
    @endif
</div>

@script
    <script>
        document.getElementById('test_name').focus();

        Livewire.on('validationFailed', (invalidFieldIds) => {
            field_id_flat = invalidFieldIds.flat();

            for (let i = 0; i < field_id_flat.length; i++) {
                const field = document.getElementById(field_id_flat[i]);
                console.log(field);
                if (field) {
                    field.scrollIntoView({ behavior: 'smooth' });
                    field.focus();
                    break;
                }
            }
        });
    </script>
@endscript
