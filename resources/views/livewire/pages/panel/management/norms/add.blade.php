<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use App\Services\TestCategoryService;
use App\Services\NormService;
use App\DTO\Norms\AddNorm;
use App\Imports\NormWithoutCalibrationImport;
use Livewire\WithFileUploads;

new #[Layout('layouts.app')] class extends Component {
    use WithFileUploads;

    private $testCategoryService;
    private $normService;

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
    public $minimum_age;
    public $maximum_age;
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

        $this->test_category = $this->testCategoryService->getTestCategoryOptions();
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
            $this->imported_norms = [];
            $this->list_of_norms = [];

            if ($option_id === 'norm-without-calibration') {
                $this->show_norm_with_calibration = false;
                $this->show_norm_field = true;
                $this->template_path = '/private/downloadable/norm-without-calibration-template.xlsx';
            }
        }

        if ($selectbox_id === 'norm-indicator') {
            $this->selected_norm_indicator = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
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
        $this->showModalImportNorm = true;
    }

    public function extractData()
    {
        $this->validateOnly('file');

        if ($this->selected_norm_type->id === 'norm-without-calibration') {
            $norm_without_calibration_collections = (new NormWithoutCalibrationImport())->toCollection($this->file);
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
                if (! is_int($item->minimum_score)) {
                    $this->dispatch(
                        'show-toast-error',
                        title: 'Error',
                        description: 'Minimum Score harus Angka, silahkan ubah datanya',
                    );
                    return false;
                }
                if (! is_int($item->maximum_score)) {
                    $this->dispatch(
                        'show-toast-error',
                        title: 'Error',
                        description: 'Maximum Score harus Angka, silahkan ubah datanya',
                    );
                    return false;
                }
                if (! is_string($item->category)) {
                    $this->dispatch(
                        'show-toast-error',
                        title: 'Error',
                        description: 'Categoory harus Karakter, silahkan ubah datanya',
                    );
                    return false;
                }
                if (! is_string($item->interpretation)) {
                    $this->dispatch(
                        'show-toast-error',
                        title: 'Error',
                        description: 'Categoory harus Karakter, silahkan ubah datanya',
                    );
                    return false;
                }
            }
            $this->imported_norms = $norm_without_calibration_mapped;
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
    }

    public function save()
    {
        $new_norm = new AddNorm(
            $this->norm_name,
            $this->selected_norm_type->id,
            $this->number_of_question_in_norm,
            $this->list_of_norms,
            $this->selected_test_category->id,
            $this->selected_test_component->id,
        );

        $this->normService->addNorm($new_norm);
        $this->dispatch('show-toast-success', title: __('Norma'), description: __('Norma baru berhasil ditambahkan!'));
        $this->dispatch('added new norms');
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
        <h1 class="mt-3 text-3xl font-bold">{{ __('Norma Baru') }}</h1>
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
                                wire:model="minimum_age"
                                id="minimum_age"
                                name="minimum_age"
                                class="mt-1 block"
                                type="text"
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
                                                <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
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
                                        <th
                                            class="min-w-[240px] max-w-fit pl-4 text-start font-medium text-secondary-gray"
                                        >
                                            {{ __('Kategori') }}
                                        </th>
                                        <th
                                            class="min-w-[240px] max-w-fit pl-4 text-start font-medium text-secondary-gray"
                                        >
                                            {{ __('Intepretasi') }}
                                        </th>
                                    @endif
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
                                            <td class="px-4 py-4">{{ $norm->category }}</td>
                                            <td class="px-4 py-4">{{ $norm->interpretation }}</td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
        <fieldset class="w-full max-w-4xl space-y-8 rounded-[20px] bg-white p-10 shadow">
            <hgroup class="flex w-full flex-row items-center justify-between">
                <h3 class="text-nowrap font-quicksand text-2xl font-bold">{{ __('Pratinjau Norma') }}</h3>
            </hgroup>

            <table class="flex w-full select-none flex-col">
                <thead class="flex w-full flex-col bg-[#D9ECFB] p-0">
                    <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                        @if ($this->selected_norm_type->id === 'norm-without-calibration')
                            <th
                                class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-medium capitalize text-gray-500"
                            >
                                {{ __('Minimum Score') }}
                            </th>
                            <th
                                class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-medium capitalize text-gray-500"
                            >
                                {{ __('Maximum Score') }}
                            </th>
                            <th
                                class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-medium capitalize text-gray-500"
                            >
                                {{ __('Kategori') }}
                            </th>
                            <th
                                class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-medium capitalize text-gray-500"
                            >
                                {{ __('Intepretasi') }}
                            </th>
                        @endif
                    </tr>
                </thead>
                <tbody class="flex w-full flex-col">
                    @if (! empty($this->imported_norms))
                        @foreach ($this->imported_norms as $key => $item)
                            <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                                @if ($this->selected_norm_type->id === 'norm-without-calibration')
                                    <td
                                        class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-normal capitalize text-gray-800"
                                    >
                                        {{ $item->minimum_score }}
                                    </td>
                                    <td
                                        class="line-clamp-1 min-w-40 max-w-40 text-left text-sm font-normal capitalize text-gray-800"
                                    >
                                        {{ $item->maximum_score }}
                                    </td>
                                    <td
                                        class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-normal capitalize text-gray-800"
                                    >
                                        {{ $item->category }}
                                    </td>
                                    <td
                                        class="line-clamp-1 min-w-24 max-w-24 text-center text-sm font-normal capitalize text-gray-800"
                                    >
                                        {{ $item->interpretation }}
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    @else
                        @foreach (range(1, 4) as $key => $item)
                            <tr class="flex w-full items-center justify-between border-b px-5 py-4 even:bg-white">
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-left text-sm font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-40 max-w-40 rounded-full bg-slate-200 py-2.5 text-left text-sm font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 rounded-full bg-slate-200 py-2.5 text-center text-sm font-normal capitalize text-gray-800"
                                ></td>
                                <td
                                    class="line-clamp-1 min-w-24 max-w-24 rounded-full bg-slate-200 py-2.5 text-center text-sm font-normal capitalize text-gray-800"
                                ></td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>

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
        Livewire.on('added new norms', () => {
            setTimeout(() => {
                $wire.backToPreviousPage();
            }, 2000);
        });
    </script>
@endscript
