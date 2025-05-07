<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use App\Services\TestComponentService;
use App\Services\TestCategoryService;
use App\DTO\Tests\CreateTestCategory;

new #[Layout('layouts.app')] class extends Component {
    private $testComponentService;
    private $testCategoryService;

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
    public $norm_name;

    public $number_of_question_in_norm;
    public $minimum_age;
    public $maximum_age;
    public $file;

    public $show_norm_settings = false;
    public $show_norm_with_calibration = false;

    public function boot(TestComponentService $testComponentService, TestCategoryService $testCategoryService)
    {
        $this->testComponentService = $testComponentService;
        $this->testCategoryService = $testCategoryService;
    }

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Norma',
                'icon' => 'puzzle',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tambah Norma',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->list_of_component = $this->testComponentService->getAllTestComponent();

        $this->selected_test_component = (object) [
            'id' => '',
            'name' => __('Pilih Komponen'),
            'type' => 'test-component',
        ];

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
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'norm-type',
        ];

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
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'norm-indicator',
        ];

        $this->test_category = [];
        $this->selected_test_category = (object) [
            'id' => '',
            'name' => __('Pilih'),
            'type' => 'test-category',
        ];
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'norm-type') {
            $this->selected_norm_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];

            $this->show_norm_settings = true;
            $this->show_norm_with_calibration = true;

            if ($option_id === 'norm-without-calibration') {
                $this->show_norm_with_calibration = false;
            }
        }

        if ($selectbox_id === 'norm-indicator') {
            $this->selected_norm_indicator = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'test-category') {
            $this->selected_test_category = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }
    }

    public function save()
    {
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

<div class="flex w-full flex-col gap-y-5 p-8">
    <div class="pt-9">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h1 class="mt-3 text-3xl font-bold">{{ __('Norma Baru') }}</h1>
    </div>

    <x-toast-success />

    <div class="w-1/2">
        <x-forms.input-label for="norm_name" :value="__('Nama Norma')" class="font-semibold" />
        <x-forms.text-input wire:model="norm_name" id="norm_name" name="norm_name" class="mt-1" type="text" />
        <x-forms.input-error class="mt-2" :messages="$errors->get('norm_name')" />
    </div>
    <div class="flex w-full gap-4">
        <div class="flex w-[30%] flex-col gap-1">
            <x-forms.input-label :value="__('Tipe Norma')" class="font-semibold" />
            <livewire:components.selectbox :data_source="$norm_types" :selected_option="$selected_norm_type->name" />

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
                wire:model="number_of_question_in_norm"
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
                            wire:model="minimum_age"
                            id="minimum_age"
                            name="minimum_age"
                            class="mt-1 block"
                            type="text"
                            onkeypress="return /[0-9]/i.test(event.key)"
                        />
                    </div>
                    <div class="w-full">
                        <x-forms.input-label for="maximum_age" :value="__('Usia Maksimal')" class="font-semibold" />
                        <x-forms.text-input
                            wire:model="maximum_age"
                            id="maximum_age"
                            name="maximum_age"
                            class="mt-1 block"
                            type="text"
                            onkeypress="return /[0-9]/i.test(event.key)"
                        />
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8">
            <div class="flex flex-col gap-2">
                <span class="text-lg font-semibold text-black-ui">{{ __('Unggah Norma') }}</span>

                <div>
                    <a
                        href="/private/downloadable/staff-template.xlsx"
                        class="transition-300 col-span-4 flex justify-end gap-2 bg-transparent px-3 py-2.5 text-input/semi-bold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
                        download="Norm Template"
                    >
                        <x-icon-download class="h-4 w-4" />
                        <span>{{ __('Unduh Templat') }}</span>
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
                                x-on:change="showModalImportStaffs = true"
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
                                        <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </fieldset>
                </div>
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
                            :data_source="$test_category"
                            :selected_option="$selected_test_category->name"
                        />
                    </div>
                </div>
            </div>
        </div>

        <div class="my-4 flex gap-2">
            <x-buttons.primary-button
                type="button"
                :disabled="false"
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

@script
    <script>
        Livewire.on('new test component created', () => {
            setTimeout(() => {
                $wire.backToPreviousPage();
            }, 2000);
        });
    </script>
@endscript
