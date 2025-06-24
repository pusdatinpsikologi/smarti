<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use App\Services\TestCategoryService;
use App\Services\NormService;
use App\DTO\Norms\AddNorm;
use App\Imports\NormWithoutCalibrationImport;
use App\Imports\NormWithAgeGenderImport;
use App\Imports\NormWithAgeImport;
use App\Imports\NormWithGenderImport;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $testCategoryService;
    private $normService;

    public $norm_id = '';
    public $norm = null;
    public $breadcrumbs = [];
    public $test_components = [];

    public $norms_indicator = [];
    public $selected_norm_indicator;

    public $norm_types = [];
    public $selected_norm_type;

    public $test_category = [];
    public $selected_test_category;

    public array $list_of_component = []; // array nya akan berubah sesuai pilihan user.
    public $selected_test_component;

    #[Validate('required', message: 'Silahkan isi')]
    public $norm_name = '';

    public $number_of_question_in_norm = '';
    public $minimum_age = '';
    public $maximum_age = '';
    public $file;
    public $template_path = '';

    public $show_norm_settings = false;
    public $show_norm_with_calibration = false;
    public $show_norm_field = false;
    public $imported_norms = [];
    public $list_of_norms = [];
    public $showModalImportNorm = false;
    public $show_button_field = false;

    public function boot()
    {
        $this->normService = new NormService();
        $this->testCategoryService = new TestCategoryService();
    }

    public function getInitialNormData($id)
    {
        $this->norm_id = $id;
        $this->norm = $this->normService->getNormDetail($id);

        $this->norm_name = $this->norm->name;

        $this->norm_types = [
            (object) [
                'id' => 'norm-with-calibration',
                'name' => __('Norma Kalibrasi'),
                'type' => 'norm-type',
            ],
            (object) [
                'id' => 'norm-without-calibration',
                'name' => __('Norma tanpa Kalibrasi'),
                'type' => 'norm-type',
            ],
        ];

        $this->selected_norm_type = (object) [
            'id' =>
                $this->norm->indicator === 'norm-without-calibration'
                    ? $this->norm->indicator
                    : 'norm-with-calibration',
            'name' => $this->norm->type,
            'type' => 'norm-type',
        ];

        $this->number_of_question_in_norm = $this->norm->number_of_questions;
        $this->show_norm_settings = true;
        $this->show_norm_field = true;
        $this->show_norm_with_calibration = $this->norm->indicator === 'norm-without-calibration' ? false : true;
        $this->minimum_age = $this->norm->minimum_age ?? '';
        $this->maximum_age = $this->norm->maximum_age ?? '';

        $this->norms_indicator = [
            (object) [
                'id' => 'age',
                'name' => __('Usia'),
                'type' => 'norm-indicator',
            ],
            (object) [
                'id' => 'gender',
                'name' => __('Jenis Kelamin'),
                'type' => 'norm-indicator',
            ],
            (object) [
                'id' => 'age-and-gender',
                'name' => __('Usia dan Jenis Kelamin'),
                'type' => 'norm-indicator',
            ],
        ];

        $this->selected_norm_indicator = (object) [
            'id' => $this->norm->indicator !== 'norm-without-calibration' ? $this->norm->indicator : '',
            'name' => $this->setNormIndicatorName($this->norm->indicator),
            'type' => 'norm-indicator',
        ];

        $this->list_of_norms = $this->norm->details;

        $this->test_category = $this->testCategoryService->getTestCategoryOptions();
        $this->selected_test_category = (object) [
            'id' => $this->norm->test_category->id,
            'name' => $this->norm->test_category->name,
            'type' => 'test-category',
        ];

        $this->list_of_component = [];

        $test_category_target = array_find($this->test_category, function ($item) {
            return $this->norm->test_category->id === $item->id;
        });
        $this->list_of_component = $test_category_target->components;

        $test_component_target = array_find($this->list_of_component, function ($item) {
            return $this->norm->test_component === $item->id;
        });

        $this->selected_test_component = (object) [
            'id' => $test_component_target->id,
            'name' => $test_component_target->name,
            'type' => 'test-component',
        ];

        $this->show_button_field = $this->selected_test_component->id !== '' ? true : false;
    }

    public function setNormIndicatorName($indicator_name)
    {
        if ($indicator_name === 'age') {
            return 'Usia';
        }
        if ($indicator_name === 'gender') {
            return 'Jenis Kelamin';
        }
        if ($indicator_name === 'age-and-gender') {
            return 'Usia dan Jenis Kelamin';
        }
    }

    public function mount($id)
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Norma',
                'icon' => 'puzzle',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Ubah Norma',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->getInitialNormData($id);
    }

    public function resetNormData()
    {
        $this->imported_norms = [];
        $this->list_of_norms = [];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'norm-type') {
            $this->template_path = '';
            $this->selected_norm_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->show_norm_settings = true;
            $this->show_norm_field = false;
            $this->show_norm_with_calibration = true;
            $this->minimum_age = '';
            $this->maximum_age = '';
            $this->show_button_field = false;
            $this->resetNormData();

            $this->selected_norm_indicator = (object) [
                'id' => '',
                'name' => __('Pilih'),
                'type' => 'norm-indicator',
            ];
            $this->selected_test_category = (object) [
                'id' => '',
                'name' => __('Pilih'),
                'type' => 'test-category',
            ];
            $this->selected_test_component = (object) [
                'id' => '',
                'name' => __('Pilih Komponen'),
                'type' => 'test-component',
            ];

            if ($option_id === 'norm-without-calibration') {
                $this->show_norm_with_calibration = false;
                $this->show_norm_field = true;
                $this->template_path = '/private/downloadable/norm-without-calibration-template.xlsx';
            }
        }

        if ($selectbox_id === 'norm-indicator') {
            $this->template_path = '';
            $this->resetNormData();

            $this->selected_norm_indicator = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            if ($this->selected_norm_indicator->id === 'age') {
                $this->template_path = '/private/downloadable/norm-with-age-template.xlsx';
            }

            if ($this->selected_norm_indicator->id === 'gender') {
                $this->template_path = '/private/downloadable/norm-with-gender-template.xlsx';
            }

            if ($this->selected_norm_indicator->id === 'age-and-gender') {
                $this->template_path = '/private/downloadable/norm-with-calibration-template.xlsx';
            }

            $this->show_norm_field = true;
        }

        if ($selectbox_id === 'test-category-component') {
            $this->selected_test_category = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->selected_test_component = (object) [
                'id' => '',
                'name' => __('Pilih Komponen'),
                'type' => 'test-component',
            ];
            $this->list_of_component = [];

            $test_category_target = array_find($this->test_category, function ($item) use ($option_id) {
                return $item->id === $option_id;
            });
            $this->list_of_component = $test_category_target->components;
        }

        if ($selectbox_id === 'test-component') {
            $this->selected_test_component = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
            $this->show_button_field = true;
        }
    }

    public function showModalImportWhenUpload()
    {
        $this->resetNormData();
        $this->showModalImportNorm = true;
    }

    public function showToastErrorForInvalidRawAndFinalScore($item)
    {
        if (is_string($item->raw_score)) {
            $this->showModalImportNorm = false;
            $this->dispatch(
                'show-toast-error',
                title: 'Error',
                description: 'Raw Score harus Angka, silahkan ubah datanya',
            );

            return false;
        }
        if (is_string($item->final_score)) {
            $this->showModalImportNorm = false;
            $this->dispatch(
                'show-toast-error',
                title: 'Error',
                description: 'Final Score harus Angka, silahkan ubah datanya',
            );

            return false;
        }
    }

    public function showToastErrorForInvalidCategoryAndInterpretation($item)
    {
        if (! is_string($item->category)) {
            $this->showModalImportNorm = false;
            $this->dispatch(
                'show-toast-error',
                title: 'Error',
                description: 'Category harus Karakter, silahkan ubah datanya',
            );
            return false;
        }
        if (! is_string($item->interpretation)) {
            $this->showModalImportNorm = false;
            $this->dispatch(
                'show-toast-error',
                title: 'Error',
                description: 'Interpretasi harus Karakter, silahkan ubah datanya',
            );
            return false;
        }
    }

    public function showToastErrorForInvalidAge($item)
    {
        if (is_string($item->age)) {
            $this->showModalImportNorm = false;
            $this->dispatch('show-toast-error', title: 'Error', description: 'Umur harus Angka, silahkan ubah datanya');
            return false;
        }
    }

    public function showToastErrorForInvalidGender($item)
    {
        if ($item->gender !== 'Pria' && $item->gender !== 'Wanita') {
            $this->showModalImportNorm = false;
            $this->dispatch(
                'show-toast-error',
                title: 'Error',
                description: 'Jenis Kelamin harus Pria/Wanita, silahkan ubah datanya',
            );
            return false;
        }
    }

    public function setSkeletonNumberBasedOnNormType()
    {
        if ($this->selected_norm_type->id === 'norm-without-calibration') {
            return 4;
        }

        if ($this->selected_norm_indicator->id === 'age-and-gender') {
            return 6;
        }

        if ($this->selected_norm_indicator->id === 'age' || $this->selected_norm_indicator->id === 'gender') {
            return 5;
        }
    }

    public function extractData()
    {
        $this->resetNormData();
        $this->validateOnly('file');

        if ($this->selected_norm_type->id === 'norm-without-calibration') {
            $norm_without_calibration_collections = (new NormWithoutCalibrationImport())->toCollection($this->file);
            $header = collect($norm_without_calibration_collections[0])->first();
            if (
                $header[0] !== 'Minimum Score' ||
                $header[1] !== 'Maximum Score' ||
                $header[2] !== 'Kategori' ||
                $header[3] !== 'Interpretasi'
            ) {
                $this->showModalImportNorm = false;
                $this->dispatch(
                    'show-toast-error',
                    title: 'Error',
                    description: 'Header harus seperti ini: Minimum Score, Maximum Score, Kategori, Intepretasi',
                );
                return false;
            }

            $norm_without_calibration_mapped = collect($norm_without_calibration_collections[0])
                ->skip(1)
                ->map(function ($item, $index) {
                    return (object) [
                        'id' => $index,
                        'minimum_score' => $item[0],
                        'maximum_score' => $item[1],
                        'category' => $item[2],
                        'interpretation' => $item[3],
                    ];
                })
                ->all();
            $norm_without_calibration_mapped = array_values($norm_without_calibration_mapped);

            foreach ($norm_without_calibration_mapped as $key => $item) {
                if (is_string($item->minimum_score)) {
                    $this->dispatch(
                        'show-toast-error',
                        title: 'Error',
                        description: 'Minimum Score harus Angka, silahkan ubah datanya',
                    );
                    return false;
                }
                if (is_string($item->maximum_score)) {
                    $this->dispatch(
                        'show-toast-error',
                        title: 'Error',
                        description: 'Maximum Score harus Angka, silahkan ubah datanya',
                    );
                    return false;
                }
                $this->showToastErrorForInvalidCategoryAndInterpretation($item);
            }
            $this->imported_norms = $norm_without_calibration_mapped;
        }

        if ($this->selected_norm_type->id === 'norm-with-calibration') {
            if ($this->selected_norm_indicator->id === 'age-and-gender') {
                $norm_age_gender_collections = (new NormWithAgeGenderImport())->toCollection($this->file);

                $header = collect($norm_age_gender_collections[0])->first();
                if (
                    $header[0] !== 'Jenis Kelamin' ||
                    $header[1] !== 'Usia' ||
                    $header[2] !== 'Raw Score' ||
                    $header[3] !== 'Final Score' ||
                    $header[4] !== 'Kategori' ||
                    $header[5] !== 'Interpretasi'
                ) {
                    $this->showModalImportNorm = false;
                    $this->dispatch(
                        'show-toast-error',
                        title: 'Error',
                        description: 'Header harus seperti ini: Jenis Kelamin, Usia, Raw Score, Final Score, Kategori, Intepretasi',
                    );
                    return false;
                }

                $norm_age_gender_mapped = collect($norm_age_gender_collections[0])
                    ->skip(1)
                    ->map(function ($item, $index) {
                        return (object) [
                            'id' => $index,
                            'gender' => $item[0],
                            'age' => $item[1],
                            'raw_score' => $item[2],
                            'final_score' => $item[3],
                            'category' => $item[4],
                            'interpretation' => $item[5],
                        ];
                    })
                    ->all();
                $norm_age_gender_mapped = array_values($norm_age_gender_mapped);

                foreach ($norm_age_gender_mapped as $key => $item) {
                    $this->showToastErrorForInvalidGender($item);
                    $this->showToastErrorForInvalidAge($item);
                    $this->showToastErrorForInvalidRawAndFinalScore($item);
                    $this->showToastErrorForInvalidCategoryAndInterpretation($item);
                }
                $this->imported_norms = $norm_age_gender_mapped;
            }

            if ($this->selected_norm_indicator->id === 'age') {
                $norm_age_collections = (new NormWithAgeImport())->toCollection($this->file);
                $header = collect($norm_age_collections[0])->first();
                if (
                    $header[0] !== 'Usia' ||
                    $header[1] !== 'Raw Score' ||
                    $header[2] !== 'Final Score' ||
                    $header[3] !== 'Kategori' ||
                    $header[4] !== 'Interpretasi'
                ) {
                    $this->showModalImportNorm = false;
                    $this->dispatch(
                        'show-toast-error',
                        title: 'Error',
                        description: 'Header harus seperti ini: Usia, Raw Score, Final Score, Kategori, Intepretasi',
                    );
                    return false;
                }

                $norm_age_mapped = collect($norm_age_collections[0])
                    ->skip(1)
                    ->map(function ($item, $index) {
                        return (object) [
                            'id' => $index,
                            'age' => $item[0],
                            'raw_score' => $item[1],
                            'final_score' => $item[2],
                            'category' => $item[3],
                            'interpretation' => $item[4],
                        ];
                    })
                    ->all();
                $norm_age_mapped = array_values($norm_age_mapped);

                foreach ($norm_age_mapped as $key => $item) {
                    $this->showToastErrorForInvalidAge($item);
                    $this->showToastErrorForInvalidRawAndFinalScore($item);
                    $this->showToastErrorForInvalidCategoryAndInterpretation($item);
                }
                $this->imported_norms = $norm_age_mapped;
            }

            if ($this->selected_norm_indicator->id === 'gender') {
                $norm_gender_collections = (new NormWithGenderImport())->toCollection($this->file);
                $header = collect($norm_gender_collections[0])->first();
                if (
                    $header[0] !== 'Jenis Kelamin' ||
                    $header[1] !== 'Raw Score' ||
                    $header[2] !== 'Final Score' ||
                    $header[3] !== 'Kategori' ||
                    $header[4] !== 'Interpretasi'
                ) {
                    $this->showModalImportNorm = false;
                    $this->dispatch(
                        'show-toast-error',
                        title: 'Error',
                        description: 'Header harus seperti ini: Jenis Kelamin, Raw Score, Final Score, Kategori, Intepretasi',
                    );
                    return false;
                }

                $norm_gender_mapped = collect($norm_gender_collections[0])
                    ->skip(1)
                    ->map(function ($item, $index) {
                        return (object) [
                            'id' => $index,
                            'gender' => $item[0],
                            'raw_score' => $item[1],
                            'final_score' => $item[2],
                            'category' => $item[3],
                            'interpretation' => $item[4],
                        ];
                    })
                    ->all();
                $norm_gender_mapped = array_values($norm_gender_mapped);

                foreach ($norm_gender_mapped as $key => $item) {
                    $this->showToastErrorForInvalidGender($item);
                    $this->showToastErrorForInvalidRawAndFinalScore($item);
                    $this->showToastErrorForInvalidCategoryAndInterpretation($item);
                }
                $this->imported_norms = $norm_gender_mapped;
            }
        }
    }

    public function cancelUploadNorm()
    {
        $this->imported_norms = [];
        $this->showModalImportNorm = false;
    }

    public function addSelectedNorms()
    {
        $this->list_of_norms = $this->imported_norms;
        $this->imported_norms = [];
        $this->showModalImportNorm = false;
    }

    public function reuploadNorm()
    {
        $this->list_of_norms = [];
        $this->imported_norms = [];
    }

    public function setDisabledButtonSave()
    {
        if ($this->selected_norm_type->id === 'norm-without-calibration') {
            if ($this->norm_name === '' || $this->number_of_question_in_norm === '' || empty($this->list_of_norms)) {
                return true;
            }
            return false;
        }

        if ($this->selected_norm_type->id === 'norm-with-calibration') {
            if (
                $this->selected_norm_indicator->id === 'age' ||
                $this->selected_norm_indicator->id === 'age-and-gender'
            ) {
                if ($this->minimum_age === '' || $this->maximum_age === '') {
                    return true;
                }
                return false;
            }
        }
    }

    public function mappingNormIndicator($selected_norm_indicator)
    {
        if ($selected_norm_indicator->id !== '') {
            if ($this->selected_norm_indicator->id === 'age') {
                return 'Usia';
            }
            if ($this->selected_norm_indicator->id === 'gender') {
                return 'Jenis Kelamin';
            }
            if ($this->selected_norm_indicator->id === 'age-and-gender') {
                return 'Usia dan Jenis Kelamin';
            }
        }
    }

    public function save()
    {
        $new_norm = new AddNorm(
            $this->norm_name,
            $this->selected_norm_type->name,
            $this->selected_norm_type->id === 'norm-without-calibration'
                ? 'norm-without-calibration'
                : $this->mappingNormIndicator($this->selected_norm_indicator),
            $this->number_of_question_in_norm,
            $this->list_of_norms,
            $this->selected_test_category->id,
            $this->selected_test_component->id,
            $this->minimum_age,
            $this->maximum_age,
        );

        $this->normService->editNorm($this->norm_id, $new_norm);
        $this->dispatch('show-toast-success', title: __('Norma'), description: __('Norma berhasil diubah!'));
        $this->dispatch('updated norms');
    }

    public function resetSelectedInput()
    {
        $this->selected_norm_type = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'norm-type',
        ];

        $this->selected_norm_indicator = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'norm-indicator',
        ];
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->resetSelectedInput();
        $this->redirectRoute('tests', ['t' => 'norms'], navigate: true);
    }
}; ?>

<div class="mb-24 flex w-full flex-col gap-2 p-8">
    <div class="pt-9">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h1 class="mt-3 text-3xl font-bold">{{ __('Norma') }}</h1>
    </div>

    <x-toast-success />
    <x-toast-error />

    <div class="flex flex-col gap-y-5">
        <div class="w-1/2">
            <x-forms.input-label for="norm_name" :value="__('Nama Norma')" class="font-semibold" />
            <x-forms.text-input wire:model.live="norm_name" id="norm_name" name="norm_name" class="mt-1" type="text" />
            <x-forms.input-error class="mt-2" :messages="$errors->get('norm_name')" />
        </div>
        <div class="flex w-full gap-4">
            <div class="flex w-[30%] flex-col gap-1">
                <x-forms.input-label :value="__('Tipe Norma')" class="font-semibold" />
                <livewire:components.selectbox
                    :data_source="$norm_types"
                    :selected_option="$selected_norm_type->name"
                />

                <div class="text-sm text-light-grey">
                    <p>{{ __('Info:') }}</p>
                    <p>
                        {{ __('Norma Kalibrasi: poin awal dikalibrasi dengan variabel usia dan/atau jenis kelamin untuk menghasilkan penilaian akhir.') }}
                    </p>
                    <p>
                        {{ __('Norma tanpa Kalibrasi: poin awal menjadi penilaian akhir.') }}
                    </p>
                </div>
            </div>

            <div class="flex w-[20%] flex-col gap-1">
                <x-forms.input-label
                    for="number_of_question_in_norm"
                    :value="__('Jumlah Soal Pada Norma')"
                    class="font-semibold"
                />
                <x-forms.text-input
                    wire:model.live="number_of_question_in_norm"
                    id="number_of_question_in_norm"
                    name="number_of_question_in_norm"
                    class="block w-full"
                    type="text"
                    onkeypress="return /[0-9]/i.test(event.key)"
                />

                <div class="text-sm text-light-grey">
                    <p>
                        {{ __('Setiap norma memiliki batasan jumlah soal yang akan dihitung menjadi penilaian akhir.') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-4" wire:show="show_norm_settings" wire:cloak>
            <div class="my-5 flex flex-col gap-2">
                <hr />
                <p class="font-semibold">{{ $this->selected_norm_type->name }}</p>
            </div>

            <div wire:show="show_norm_with_calibration" class="flex gap-24" wire:cloak>
                <div class="flex w-[350px] flex-col gap-1">
                    <x-forms.input-label :value="__('Perhitungan Norma Berdasarkan')" class="font-semibold" />
                    <livewire:components.selectbox
                        :data_source="$norms_indicator"
                        :selected_option="$selected_norm_indicator->name"
                    />
                </div>

                <div class="flex flex-1 gap-8">
                    <div class="mb-auto mt-8">
                        <p class="text-sm font-semibold text-black-ui">{{ __('Rentang Usia') }}</p>
                    </div>

                    <div class="flex gap-x-4">
                        <div class="w-full">
                            <x-forms.input-label for="minimum_age" :value="__('Usia Minimal')" class="font-semibold" />
                            <x-forms.text-input
                                wire:model.live="minimum_age"
                                id="minimum_age"
                                name="minimum_age"
                                class="mt-1 block"
                                type="text"
                                disabled="{{ $this->selected_norm_indicator->id === 'gender' }}"
                                onkeypress="return /[0-9]/i.test(event.key)"
                            />
                        </div>
                        <div class="w-full">
                            <x-forms.input-label
                                for="maximum_age"
                                :value="__('Usia Maksimal')"
                                class="font-semibold"
                            />
                            <x-forms.text-input
                                wire:model.live="maximum_age"
                                id="maximum_age"
                                name="maximum_age"
                                class="mt-1 block"
                                type="text"
                                disabled="{{ $this->selected_norm_indicator->id === 'gender' }}"
                                onkeypress="return /[0-9]/i.test(event.key)"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-4" wire:show="show_norm_field" wire:cloak>
                <div class="flex flex-col gap-2">
                    <span class="text-lg font-semibold text-black-ui">{{ __('Unggah Norma') }}</span>

                    @if (empty($this->list_of_norms))
                        <div>
                            <a
                                href="{{ $this->template_path }}"
                                class="transition-300 col-span-4 flex justify-end gap-2 bg-transparent px-3 py-2.5 text-input/semi-bold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
                                download="Norm Template"
                            >
                                <x-icon-download class="h-4 w-4" />
                                <span>{{ __('Unduh Format') }}</span>
                            </a>

                            <fieldset class="flex w-full flex-col justify-between gap-x-5">
                                <label for="sheet-uploader" class="flex flex-1 flex-col gap-1">
                                    <input
                                        id="sheet-uploader"
                                        type="file"
                                        hidden
                                        class="hidden"
                                        accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                        wire:model="file"
                                        wire:change.debounce.750="extractData"
                                        wire:change="showModalImportWhenUpload"
                                    />

                                    <div
                                        class="mt-1 flex w-full flex-1 flex-col gap-1 rounded-xl border bg-slate-50 p-5 hover:cursor-pointer"
                                    >
                                        <div
                                            class="grid h-60 place-items-center rounded-lg border border-dashed border-gray-200 bg-white"
                                        >
                                            <div class="flex flex-col items-center">
                                                <figure class="w-[70px]">
                                                    <img src="/private/empty-illustration/image_group.jpg" alt="" />
                                                </figure>
                                                <p class="mt-5 font-medium text-gray-800">
                                                    <span class="font-semibold text-blue-600">Browse File</span>
                                                </p>
                                                <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 5MB</p>
                                            </div>
                                        </div>
                                    </div>
                                </label>
                            </fieldset>
                        </div>
                    @endif

                    @if (! empty($this->list_of_norms))
                        <p
                            class="transition-300 col-span-4 flex cursor-pointer justify-end px-3 py-2.5 text-input/semi-bold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
                            wire:click="reuploadNorm"
                        >
                            <span>{{ __('Unggah Ulang Norma') }}</span>
                        </p>
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-[15px] font-medium">
                                <thead>
                                    <tr class="bg-[#D9ECFB]">
                                        @if ($this->selected_norm_type->id === 'norm-without-calibration')
                                            <th
                                                class="min-w-[280px] max-w-fit py-4 pl-4 text-start font-medium text-secondary-gray"
                                            >
                                                {{ __('Minimum Score') }}
                                            </th>
                                            <th
                                                class="min-w-[280px] max-w-fit pl-4 text-start font-medium text-secondary-gray"
                                            >
                                                {{ __('Maximum Score') }}
                                            </th>
                                        @endif

                                        @if ($this->selected_norm_type->id === 'norm-with-calibration')
                                            @if ($this->selected_norm_indicator->id === 'age-and-gender')
                                                <th
                                                    class="min-w-[240px] max-w-fit p-4 text-start font-medium text-secondary-gray"
                                                >
                                                    {{ __('Jenis Kelamin') }}
                                                </th>
                                                <th
                                                    class="min-w-[240px] max-w-fit p-4 text-start font-medium text-secondary-gray"
                                                >
                                                    {{ __('Usia') }}
                                                </th>
                                            @endif

                                            @if ($this->selected_norm_indicator->id === 'age')
                                                <th
                                                    class="min-w-[240px] max-w-fit p-4 text-start font-medium text-secondary-gray"
                                                >
                                                    {{ __('Usia') }}
                                                </th>
                                            @endif

                                            @if ($this->selected_norm_indicator->id === 'gender')
                                                <th
                                                    class="min-w-[240px] max-w-fit p-4 text-start font-medium text-secondary-gray"
                                                >
                                                    {{ __('Jenis Kelamin') }}
                                                </th>
                                            @endif

                                            <th
                                                class="min-w-[240px] max-w-fit p-4 text-start font-medium text-secondary-gray"
                                            >
                                                {{ __('Raw Score') }}
                                            </th>
                                            <th
                                                class="min-w-[240px] max-w-fit p-4 text-start font-medium text-secondary-gray"
                                            >
                                                {{ __('Final Score') }}
                                            </th>
                                        @endif

                                        <th
                                            class="min-w-[240px] max-w-fit p-4 text-start font-medium text-secondary-gray"
                                        >
                                            {{ __('Kategori') }}
                                        </th>
                                        <th
                                            class="min-w-[240px] max-w-fit p-4 text-start font-medium text-secondary-gray"
                                        >
                                            {{ __('Intepretasi') }}
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="min-w-fit">
                                    @foreach ($this->list_of_norms as $key => $norm)
                                        <tr
                                            class="transition-300 border-b bg-soft-blue-ui px-5 py-4 text-black-ui even:bg-white hover:bg-gray-50"
                                            wire:key="{{ $norm->id }}"
                                        >
                                            @if ($this->selected_norm_type->id === 'norm-without-calibration')
                                                <td class="px-4 py-2">
                                                    {{ $norm->minimum_score }}
                                                </td>
                                                <td class="px-4 py-4">{{ $norm->maximum_score }}</td>
                                            @endif

                                            @if ($this->selected_norm_type->id === 'norm-with-calibration')
                                                @if ($this->selected_norm_indicator->id === 'age-and-gender')
                                                    <td class="px-4 py-2">
                                                        {{ $norm->gender }}
                                                    </td>
                                                    <td class="px-4 py-2">
                                                        {{ $norm->age }}
                                                    </td>
                                                @endif

                                                @if ($this->selected_norm_indicator->id === 'age')
                                                    <td class="px-4 py-2">
                                                        {{ $norm->age }}
                                                    </td>
                                                @endif

                                                @if ($this->selected_norm_indicator->id === 'gender')
                                                    <td class="px-4 py-2">
                                                        {{ $norm->gender }}
                                                    </td>
                                                @endif

                                                <td class="px-4 py-2">
                                                    {{ $norm->raw_score }}
                                                </td>
                                                <td class="px-4 py-2">
                                                    {{ $norm->final_score }}
                                                </td>
                                            @endif

                                            <td class="px-4 py-4">{{ $norm->category }}</td>
                                            <td class="px-4 py-4">{{ $norm->interpretation }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="flex flex-col gap-2">
                    <p class="mt-[10px] text-[15px] text-secondary-gray">
                        {{ __('Norma terikat pada Komponen Tes, harap pilih kategori dan komponen tes') }}
                    </p>
                    <div class="flex gap-2">
                        <div class="flex w-1/2 flex-1 flex-col gap-1">
                            <x-forms.input-label :value="__('Kategori Tes')" class="font-semibold" />
                            <livewire:components.selectbox
                                :data_source="$test_category"
                                :selected_option="$selected_test_category->name"
                            />
                        </div>
                        <div class="flex w-1/2 flex-1 flex-col gap-1">
                            <x-forms.input-label :value="__('Komponen Tes')" class="font-semibold" />
                            <livewire:components.selectbox
                                disabled="{{ $this->selected_test_category->id === '' }}"
                                :data_source="$list_of_component"
                                :selected_option="$selected_test_component->name"
                            />
                        </div>
                    </div>
                </div>
            </div>

            <div class="my-4 flex gap-2" wire:show="show_button_field" wire:cloak>
                <x-buttons.primary-button
                    type="button"
                    :disabled="$this->setDisabledButtonSave()"
                    wire:click="save"
                    class="transition-300 mr-[10px] w-fit rounded-md bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Simpan Norma') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    type="button"
                    :disabled="false"
                    wire:click="backToPreviousPage"
                    class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>

    {{-- ================= IMPORT PARTICIPANTS VIA EXCEL MODAL ================= --}}
    <form
        class="fixed left-0 top-0 z-50 flex h-full w-full items-center justify-center bg-black/40"
        wire:submit="addSelectedNorms"
        wire:show="showModalImportNorm"
        wire:cloak
    >
        <fieldset class="space-y-8 overflow-x-auto rounded-[20px] bg-white p-10 shadow">
            <hgroup class="flex w-full flex-row items-center justify-between">
                <h3 class="text-nowrap font-quicksand text-2xl font-bold">{{ __('Pratinjau Norma') }}</h3>
            </hgroup>

            <div class="w-full overflow-x-auto">
                <table class="min-w-max table-fixed text-[15px] font-medium">
                    <thead class="bg-[#D9ECFB] normal-case">
                        <tr>
                            @if ($this->selected_norm_type->id === 'norm-without-calibration')
                                <th class="min-w-[200px] p-4 text-start font-medium text-secondary-gray">
                                    {{ __('Minimum Score') }}
                                </th>
                                <th class="min-w-[100px] p-4 text-start font-medium text-secondary-gray">
                                    {{ __('Maximum Score') }}
                                </th>
                            @endif

                            @if ($this->selected_norm_type->id === 'norm-with-calibration')
                                @if ($this->selected_norm_indicator->id === 'age-and-gender')
                                    <th class="min-w-[200px] p-4 text-start font-medium text-secondary-gray">
                                        {{ __('Jenis Kelamin') }}
                                    </th>
                                    <th class="min-w-[100px] p-4 text-start font-medium text-secondary-gray">
                                        {{ __('Usia') }}
                                    </th>
                                @endif

                                @if ($this->selected_norm_indicator->id === 'age')
                                    <th class="min-w-[100px] p-4 text-start font-medium text-secondary-gray">
                                        {{ __('Usia') }}
                                    </th>
                                @endif

                                @if ($this->selected_norm_indicator->id === 'gender')
                                    <th class="min-w-[200px] p-4 text-start font-medium text-secondary-gray">
                                        {{ __('Jenis Kelamin') }}
                                    </th>
                                @endif

                                <th class="min-w-[150px] p-4 text-start font-medium text-secondary-gray">
                                    {{ __('Raw Score') }}
                                </th>
                                <th class="min-w-[150px] p-4 text-start font-medium text-secondary-gray">
                                    {{ __('Final Score') }}
                                </th>
                            @endif

                            <th class="min-w-[200px] p-4 text-start font-medium text-secondary-gray">
                                {{ __('Kategori') }}
                            </th>
                            <th class="p-4 text-start font-medium text-secondary-gray">
                                {{ __('Interpretasi') }}
                            </th>
                        </tr>
                    </thead>

                    <tbody class="min-w-fit">
                        @if (! empty($this->imported_norms))
                            @foreach ($this->imported_norms as $key => $item)
                                <tr
                                    wire:key="{{ $item->id }}"
                                    class="transition-300 border-b bg-soft-blue-ui text-black-ui even:bg-white hover:bg-gray-50"
                                >
                                    @if ($this->selected_norm_type->id === 'norm-without-calibration')
                                        <td class="px-4 py-2">
                                            {{ $item->minimum_score }}
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ $item->maximum_score }}
                                        </td>
                                    @endif

                                    @if ($this->selected_norm_type->id === 'norm-with-calibration')
                                        @if ($this->selected_norm_indicator->id === 'age-and-gender')
                                            <td class="px-4 py-2">
                                                {{ $item->gender }}
                                            </td>
                                            <td class="px-4 py-2">
                                                {{ $item->age }}
                                            </td>
                                        @endif

                                        @if ($this->selected_norm_indicator->id === 'age')
                                            <td class="px-4 py-2">
                                                {{ $item->age }}
                                            </td>
                                        @endif

                                        @if ($this->selected_norm_indicator->id === 'gender')
                                            <td class="px-4 py-2">
                                                {{ $item->gender }}
                                            </td>
                                        @endif

                                        <td class="px-4 py-2">
                                            {{ $item->raw_score }}
                                        </td>
                                        <td class="px-4 py-2">
                                            {{ $item->final_score }}
                                        </td>
                                    @endif

                                    <td class="px-4 py-4">{{ $item->category }}</td>
                                    <td class="px-4 py-4">{{ $item->interpretation }}</td>
                                </tr>
                            @endforeach
                        @else
                            @foreach (range(1, $this->setSkeletonNumberBasedOnNormType()) as $key => $item)
                                <tr
                                    wire:key="{{ $key }}"
                                    class="transition-300 border-b bg-soft-blue-ui text-black-ui even:bg-white hover:bg-gray-50"
                                >
                                    @foreach (range(1, $this->setSkeletonNumberBasedOnNormType()) as $key => $item)
                                        <td class="px-1 py-1">
                                            <div class="rounded-full bg-slate-200 p-3"></div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>

            <menu class="space-x-5">
                <x-buttons.primary-button
                    wire:loading.attr="disabled"
                    type="submit"
                    disabled="{{ empty($this->imported_norms) }}"
                    class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Unggah') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancelUploadNorm"
                >
                    {{ __('Unggah Ulang') }}
                </x-buttons.primary-button>
            </menu>
        </fieldset>
    </form>
</div>

@script
    <script>
        Livewire.on('updated norms', () => {
            setTimeout(() => {
                $wire.backToPreviousPage();
            }, 2000);
        });
    </script>
@endscript
