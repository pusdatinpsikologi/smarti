<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Services\SubtestService;
use App\Services\TestCategoryService;

new #[Layout('layouts.app')] class extends Component {
    private $subtestService;
    private $testCategoryService;

    public $list_of_subtest;
    public $list_of_test_category;

    public $test_type;
    public $selected_test_type;
    public $selected_test_category;

    #[Url(as: 's')]
    public $queryParamSubtest;

    public $breadcrumbs = [];
    public $image;
    public $description;

    // tab
    public $options = [];
    public $selectedOptions;

    // references
    public $subtestCategory = [];
    public $accordionCategory = [];

    // modal state
    public $selectSubtestModal = false;
    public $addSubtestModal = false;

    // modal data
    // add subtest
    public $newSubtest;
    public $subtestCheckboxSettings;
    public $subtestInputSettings;

    public $testComponentsOptions;
    public $selectedTestComponents;
    public $testComponentsData;

    public $measuringInstrumentData;
    public $selectedMeasuringInstruments;
    public $measuringInstrumentsOptions;
    public $measuringLists;

    // select subtest
    public $subtestAvailable = [];

    // references holder
    public $subtestData;

    public function boot(TestCategoryService $testCategoryService, SubtestService $subtestService)
    {
        $this->testCategoryService = $testCategoryService;
        $this->subtestService = $subtestService;
    }

    public function mount()
    {
        $this->list_of_subtest = $this->subtestService->getAllSubtest();
        $this->list_of_test_category = $this->testCategoryService->getTestCategoryOptions();

        $this->test_type = [
            (object) [
                'id' => 'Online',
                'name' => 'Online',
                'type' => 'test-type',
            ],
            (object) [
                'id' => 'Offline',
                'name' => 'Offline',
                'type' => 'test-type',
            ],
        ];

        $this->selected_test_type = (object) [
            'id' => '',
            'name' => 'Pilih Jenis Tes',
            'type' => 'test-type',
        ];

        $this->selected_test_category = (object) [
            'id' => '',
            'name' => 'Pilih Tes Kategori',
            'type' => 'test-category',
        ];

        // base page
        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes',
                'icon' => 'file-text',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tambah Tes',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        for ($i = 1; $i <= 5; $i++) {
            $this->options[] = $i;
        }
        $this->selectedOptions = $this->options[0];
        // test data init
        $this->subtestCategory = [
            (object) [
                'title' => 'Reading Comprehension (RC)',
                'titleIn' => 'Reading Comprehension',
                'isSelected' => false,
            ],
            (object) [
                'title' => 'Induction (IC)',
                'titleIn' => 'Induction',
                'isSelected' => false,
            ],
            (object) [
                'title' => 'Working Memory (WM)',
                'titleIn' => 'Working Memory',
                'isSelected' => false,
            ],
        ];
        $this->subtestData = $this->subtestCategory;
        foreach ($this->subtestCategory as $key => $value) {
            $this->accordionCategory[] = false;
        }
        // add subtest modal data init
        $this->subtestCheckboxSettings = [
            (object) [
                'title' => 'Acak Jawaban Otomatis',
                'key' => 'auto_randomize_answers',
                'value' => false,
            ],
            (object) [
                'title' => 'Kembali ke pertanyaan sebelumnya',
                'key' => 'back_to_prev_question',
                'value' => false,
            ],
            (object) [
                'title' => 'Acak Soal Otomatis',
                'key' => 'auto_randomize_questions',
                'value' => false,
            ],
            (object) [
                'title' => 'Batasi Waktu Pengerjaan Subtes',
                'key' => 'test_time_limit',
                'value' => false,
            ],
        ];
        $this->subtestInputSettings = [
            (object) [
                'title' => 'Jumlah Soal',
                'key' => 'total_question',
                'value' => null,
            ],
            (object) [
                'title' => 'Jumlah Poin',
                'key' => 'total_point',
                'value' => null,
            ],
            (object) [
                'title' => 'Total Skor',
                'key' => 'total_score',
                'value' => null,
            ],
            (object) [
                'title' => 'Level Mudah',
                'key' => 'level_eazy',
                'value' => null,
            ],
            (object) [
                'title' => 'Level Sedang',
                'key' => 'level_medium',
                'value' => null,
            ],
            (object) [
                'title' => 'Level Sulit',
                'key' => 'level_hard',
                'value' => null,
            ],
            (object) [
                'title' => 'Jumlah Waktu Pengerjaan Subtes (menit)',
                'key' => 'test_duration',
                'value' => null,
            ],
        ];
        // measuring selectbox init
        $this->measuringInstrumentData = [
            'Reading Comprehension' => (object) [
                'measuring' => 'Reading Comprehension',
                'question_type' => 'Pilihan ganda dengan bacaan',
            ],
            'Working Memory' => (object) [
                'measuring' => 'Working Memory',
                'question_type' => 'Tes ingatan',
            ],
            'Quantitative' => (object) [
                'measuring' => 'Quantitative',
                'question_type' => 'Test',
            ],
        ];
        foreach ($this->measuringInstrumentData as $key => $item) {
            $this->measuringInstrumentsOptions[] = $item->measuring;
        }
        $this->selectedMeasuringInstruments = $this->measuringInstrumentsOptions[0];

        // components test init
        $this->testComponentsData = [
            'Reading Comprehension(RS)' => (object) ['key' => 'Reading Comprehension'],
            'Working Memory(WM)' => (object) ['key' => 'Working Memory'],
            'Quantitative(QE)' => (object) ['key' => 'Quantitative'],
        ];
        foreach ($this->testComponentsData as $key => $value) {
            $this->testComponentsOptions[] = $key;
        }
        $this->selectedTestComponents = $this->testComponentsOptions[1];

        $this->newSubtest = (object) [
            'test_name' => null,
            'input_settings' => $this->subtestInputSettings,
            'checkbox_settings' => $this->subtestCheckboxSettings,
            'test_components' => $this->selectedTestComponents,
            'isSelected' => false,
        ];

        // measuring list init
        $listInitKey = $this->testComponentsData[$this->selectedTestComponents]->key;
        $this->measuringLists = [$listInitKey => $this->measuringInstrumentData[$listInitKey]];
        $this->newSubtest->measuting_instruments = $this->measuringLists;
    }

    #[On('option name changed')]
    public function setOption(string $option_name, string $option_id, string $selectbox_id)
    {
        if ($selectbox_id === 'test-type') {
            $this->selected_test_type = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }

        if ($selectbox_id === 'test-category-component') {
            $this->selected_test_category = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }
    }

    // handler
    public function openAccordion($index)
    {
        $this->accordionCategory[$index] = ! $this->accordionCategory[$index];
    }
    public function modalHandler($source, $secondSource = false)
    {
        if ($source) {
            $this->$source = ! $this->$source;
        }
        if ($secondSource) {
            $this->$secondSource = ! $this->$secondSource;
        }
    }
    #[On('changeSelectedOption')]
    public function selectboxHandler($value, $path)
    {
        data_set($this, $path, $value);
        if ($path == 'selectedTestComponents') {
            $this->updatedSelectedTestComponents($this->selectedTestComponents);
        }
    }

    #[On('search something')]
    public function searchSubtest($query)
    {
        $this->queryParamSubtest = $query;
        $this->list_of_subtest = $this->subtestService->getAllSubtest($query);
    }

    // add subtest modal
    public function resetSubtestData()
    {
        $this->newSubtest = (object) [
            'test_name' => null,
            'input_settings' => $this->subtestInputSettings,
            'checkbox_settings' => $this->subtestCheckboxSettings,
            'test_components' => $this->testComponentsOptions[1],
        ];
        $this->modalHandler('addSubtestModal', 'selectSubtestModal');
    }

    public function isAddSubtestValid()
    {
        $isNameValid = ! is_null($this->newSubtest->test_name) && trim($this->newSubtest->test_name) !== '';
        $isInputValid = true;
        foreach ($this->newSubtest->input_settings as $index => $item) {
            if (empty(trim($item->value))) {
                $isInputValid = false;
            }
        }

        if ($isInputValid && $isNameValid) {
            return true;
        }
        return false;
    }

    public function updatedSelectedTestComponents($value)
    {
        $key = $this->testComponentsData[$value]->key;
        $this->measuringLists = [$key => $this->measuringInstrumentData[$key]];
        $this->newSubtest->measuting_instruments = $this->measuringLists;
    }

    public function addModalToSubtest()
    {
        $isValid = $this->isAddSubtestValid();
        if ($isValid) {
            $this->subtestAvailable[] = $this->newSubtest;
            $this->resetSubtestData();
        }
    }

    // selec subtest modal
    public function selectSubtest($index)
    {
        if ($this->subtestData[$index]->isSelected) {
            return;
        }
        $this->subtestData[$index]->isSelected = true;
    }

    public function deleteSubtest($item)
    {
        $parsedItem = json_decode($item);
        $newData = array_filter($this->subtestData, function ($data) use ($parsedItem) {
            return $data->title != $parsedItem->title;
        });
        $this->subtestData = $newData;
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-9 pr-[56px]">
    <div class="pt-9">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
        <h1 class="mt-3 text-3xl font-bold">Kategori Tes Baru</h1>
    </div>

    {{-- project name --}}
    <div class="w-full">
        <p class="mb-[10px]">Nama Tes</p>
        <input
            type="text"
            name=""
            id=""
            value="Tes Intelligence (IQ)"
            style="border-width: 0 0 1px"
            class="w-full border border-[#E4E4E4] bg-transparent text-[30px] font-bold text-blue-ui outline-0 focus:outline-0 focus:ring-0"
            placeholder="Test Name..."
        />
    </div>
    {{-- upload cover img --}}
    <div class="w-full">
        <p class="mb-[10px] text-[14px] font-semibold">Upload Cover Photo</p>
        <div class="">
            <livewire:components.image-uploader :image="$image" :withPreview="true" />
        </div>
    </div>
    {{-- test info --}}
    <div class="flex w-full flex-col gap-y-[15px]">
        {{-- description --}}
        <div class="h-fit">
            <p class="mb-[10px] text-[14px] font-semibold">Deskripsi Tes</p>
            <textarea
                name=""
                class="h-[120px] max-h-[120px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                id=""
                cols="30"
                rows="10"
                wire:model="description"
            ></textarea>
        </div>
        {{-- tyoe --}}
        <div class="flex w-full gap-x-5 pb-5">
            <div class="flex-1" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px] text-[14px] font-semibold">Jenis Tes</p>

                <livewire:components.selectbox :data_source="$test_type" :selected_option="$selected_test_type->name" />
            </div>
            <div class="flex-1">
                <p class="mb-[10px] text-[14px] font-semibold">Jenis Tes</p>

                <input
                    type="text"
                    name=""
                    id=""
                    disabled
                    value="120 menit"
                    class="w-full select-none rounded-lg border border-gray-200 bg-[#F3F4F6] px-4 py-2.5 text-[#D1D5DB] shadow-text-input"
                />
                <p class="mt-[10px] text-xs text-[#1F2937]">
                    Durasi tes terakumulasi berdasarkan kalkulasi durasi subtes
                </p>
            </div>
            <div class="flex-1">
                <p class="mb-[10px] text-[14px] font-semibold">Jenis Tes</p>

                <input
                    onkeypress="return /[0-9]/i.test(event.key)"
                    type="text"
                    name=""
                    id=""
                    disabled
                    value="100"
                    class="w-full select-none rounded-lg border border-gray-200 bg-[#F3F4F6] px-4 py-2.5 text-[#D1D5DB] shadow-text-input"
                />
                <p class="mt-[10px] text-xs text-[#1F2937]">
                    Durasi tes terakumulasi berdasarkan kalkulasi durasi subtes
                </p>
            </div>
        </div>
        {{-- settings --}}
        <div class="flex w-full gap-x-5">
            <div class="flex flex-1 justify-between">
                <p class="text-[14px] font-semibold">Wajib aktifkan kamera</p>
                <label
                    for="group_camera"
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                >
                    <label
                        for="group_camera"
                        class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                    >
                        <input
                            type="checkbox"
                            class="hidden"
                            name="group_camera"
                            id="group_camera"
                            wire:model.live="isSettingGroup"
                        />
                    </label>
                </label>
            </div>
            <div class="flex flex-1 justify-between">
                <div class="">
                    <p class="text-[14px] font-semibold">Penilaian Otomatis</p>
                    <p class="mt-[10px] text-xs text-[#1F2937]">
                        Poin pada tiap soal harus didefinisikan saat tes dibuat
                    </p>
                </div>
                <label
                    for="group_score"
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                >
                    <label
                        for="group_score"
                        class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                    >
                        <input
                            type="checkbox"
                            class="hidden"
                            name="group_score"
                            id="group_score"
                            wire:model.live="isSettingGroup"
                        />
                    </label>
                </label>
            </div>
            <div class="flex flex-1 justify-between">
                <div class="">
                    <p class="text-[14px] font-semibold">Tampilkan Hasil Tes</p>
                    <p class="mt-[10px] text-xs text-[#1F2937]">
                        Hasil tes ditampilkan kepada peserta setelah tes selesai
                    </p>
                </div>
                <label
                    for="group_testResult"
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                >
                    <label
                        for="group_testResult"
                        class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                    >
                        <input
                            type="checkbox"
                            class="hidden"
                            name="group_testResult"
                            id="group_testResult"
                            wire:model.live="isSettingGroup"
                        />
                    </label>
                </label>
            </div>
        </div>
    </div>

    {{-- tes category --}}
    <div class="w-full">
        <p class="text-lg font-semibold">Kategori Tes</p>
        <p class="mt-[10px] text-xs text-[#1F2937]">
            Pilih kategori tes yang tersedia dan masukan subtes pada setiap komponen yang ada di kategori tes ini
        </p>

        <div
            class="mt-[20px] h-fit w-full border border-[#ADDBFF] bg-[#D9ECFB] p-[30px]"
            x-data="{ isDropdownOpen: false }"
        >
            <p class="mb-[10px] text-[14px] font-semibold">Pilih Kategori</p>

            <livewire:components.selectbox
                :data_source="$list_of_test_category"
                :selected_option="$selected_test_category->name"
            />

            {{-- border --}}
            <div class="mb-[30px] mt-[35px] flex w-full items-center gap-x-4 text-blue-ui">
                <span class="h-[1px] w-full bg-blue-ui"></span>
                <p class="text-base font-medium">Subtes</p>
                <span class="h-[1px] w-full bg-blue-ui"></span>
            </div>

            @if ($this->selected_test_category->id === '')
                <div class="flex items-center justify-center rounded-md border-2 border-dotted border-blue-ui p-4">
                    <span class="text-gray-500">Silahkan pilih Tes Kategori</span>
                </div>
            @endif

            @if ($this->selected_test_category->id !== '')
                <div class="flex w-full flex-col gap-y-[30px]">
                    @foreach ($this->subtestData as $index => $item)
                        <div class="w-full">
                            <div class="flex w-full justify-between ps-[16px]">
                                <p
                                    class="{{ $item->isSelected ? 'text-blue-ui' : 'text-[#6B7280]' }} text-[15px] font-medium"
                                >
                                    {{ $item->title }}
                                </p>
                                @if ($item->isSelected)
                                    <x-icon-chevron-right
                                        class="transition-300 h-[35px] w-[35px] cursor-pointer text-[#1F2937] {{ $this->accordionCategory[$index] ? 'rotate-90' : '' }}"
                                        wire:click="openAccordion('{{ $index }}')"
                                    />
                                @else
                                    <x-icon-plus
                                        class="transition-300 h-[35px] w-[35px] cursor-pointer text-[#1F2937]"
                                        wire:click="modalHandler('selectSubtestModal')"
                                    />
                                @endif
                            </div>
                            <div
                                class="{{ $this->accordionCategory[$index] ? 'flex' : 'hidden' }} mt-5 min-h-[288px] w-full flex-col rounded-lg border border-white bg-[#E6F4FF] p-4"
                            >
                                <div class="flex w-full justify-between">
                                    <div class="">
                                        <p class="text-xs">Alat Ukur</p>
                                        <p class="text-lg font-semibold">{{ $item->titleIn }}</p>
                                    </div>
                                    <div class="flex gap-x-[25px]">
                                        <x-icon-trash-2 class="h-6 w-6 text-solid-red" />
                                        <x-icon-pencil-line class="h-6 w-6 text-[#1F2937]" />
                                    </div>
                                </div>

                                <div class="mt-[30px] grid w-full grid-cols-4 gap-y-[30px]">
                                    <div class="">
                                        <p class="text-xs">Tipe Soal</p>
                                        <p class="text-sm font-medium">Pilihan Ganda</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Jumlah Soal</p>
                                        <p class="text-sm font-medium">30 soal</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Point per Soal</p>
                                        <p class="text-sm font-medium">1 Poin</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Total Point</p>
                                        <p class="text-sm font-medium">20 Poin</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Waktu Pengerjaan Subtes</p>
                                        <p class="text-sm font-medium">25 menit</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Waktu Pengerjaan Soal</p>
                                        <p class="text-sm font-medium">0 menit</p>
                                    </div>
                                </div>
                                <div class="flex flex-1 items-end">
                                    <button
                                        type="button"
                                        class="rounded-lg bg-[#DBEAFE] px-[16px] py-[14px] text-[15px] font-semibold text-blue-ui"
                                    >
                                        Detail Subtest
                                    </button>
                                </div>
                            </div>
                            <div class="mt-5 h-[1px] w-full bg-[#ADDBFF]"></div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    <div class="mb-[182px]">
        <x-buttons.primary-button
            type="button"
            :disabled="true"
            class="mr-[10px] w-fit rounded-lg bg-blue-ui px-3 py-3 text-[15px] font-semibold text-white"
        >
            Simpan Tes Baru
        </x-buttons.primary-button>
        <a href="/tests">
            <x-buttons.primary-button
                type="button"
                :disabled="false"
                class="w-fit rounded-md border-none bg-transparent px-3 py-3 text-[15px] font-semibold text-[#6B7280] hover:bg-transparent"
            >
                Batal
            </x-buttons.primary-button>
        </a>
    </div>

    {{-- modal select subtest --}}
    @if ($this->selectSubtestModal)
        <div
            class="fixed left-0 top-0 z-10 flex h-screen w-screen items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="modalHandler('selectSubtestModal')"
        >
            <div
                class="flex h-[90%] w-[80%] flex-col rounded-[20px] bg-white px-[30px] py-[30px]"
                onclick="event.stopPropagation()"
            >
                <div class="mb-[28px] flex w-full items-center justify-between">
                    <p class="font-quicksand text-2xl font-semibold text-[#1F2937]">Pilih Subtest</p>
                    <div class="flex h-fit gap-x-5">
                        <livewire:components.search placeholder="{{ __('Cari Nama Subtes') }}" />
                        <x-buttons.primary-button
                            type="button"
                            :disabled="false"
                            class="mr-[10px] h-full w-fit whitespace-nowrap rounded-lg bg-blue-ui px-3 py-[9.5px] text-[15px] font-semibold text-white"
                            wire:click="modalHandler('addSubtestModal' , 'selectSubtestModal')"
                        >
                            Tambah Subtes
                        </x-buttons.primary-button>
                    </div>
                </div>
                <div class="thin-scrollbar flex w-full flex-1 flex-col gap-y-5 overflow-y-auto">
                    @foreach ($this->list_of_subtest as $index => $subtest)
                        <div
                            {{-- class="{{ $item->isSelected ? 'bg-[#F7FBFF]' : 'bg-white' }} flex max-h-fit min-h-[280px] w-full shrink-0 gap-x-5 rounded-lg border p-5" --}}
                            class="flex max-h-fit min-h-[280px] w-full shrink-0 gap-x-5 rounded-lg border p-5"
                        >
                            <div class="flex flex-1 flex-col gap-y-5">
                                <p class="font-quicksand text-lg font-semibold">
                                    <span class="text-blue-ui">{{ $subtest->title }}</span>
                                    : {{ $subtest->measuring_instrument[0]->name }}
                                </p>

                                <div class="grid w-full grid-cols-4 gap-y-[20px]">
                                    <div class="">
                                        <p class="text-xs">Tipe Soal</p>
                                        <p class="text-sm font-medium">
                                            {{ $subtest->measuring_instrument[0]->type }}
                                        </p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Jumlah Soal</p>
                                        <p class="text-sm font-medium">{{ $subtest->number_of_questions }} soal</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Point per Soal</p>
                                        <p class="text-sm font-medium">{{ $subtest->number_of_points }} Poin</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Total Point</p>
                                        <p class="text-sm font-medium">{{ $subtest->score_maximum }} Poin</p>
                                    </div>
                                    <div>
                                        <p class="text-xs">Waktu Pengerjaan</p>
                                        <p class="text-sm font-medium">{{ $subtest->duration }} menit</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex h-full w-[300px] shrink-0 flex-col">
                                <div class="flex w-full justify-between">
                                    <p class="font-quicksand text-[15px] font-semibold text-[#1F2937]">Opsi Tes</p>
                                    <button
                                        class="rounded-lg border border-blue-ui px-3 py-1 text-[15px] font-medium text-blue-ui"
                                        wire:click="selectSubtest('{{ $index }}')"
                                    >
                                        Pilih
                                    </button>
                                </div>
                                <div class="flex flex-col justify-center">
                                    @if ($subtest->is_random_questions)
                                        <div class="mt-5 flex gap-x-3 py-[5px]">
                                            <x-icon-check class="text-[#2563EB]" />
                                            <p class="text-xs text-[#1F2937]">Acak Soal Otomatis</p>
                                        </div>
                                    @endif

                                    @if ($subtest->is_back_to_previous_question)
                                        <div class="flex gap-x-3 py-[5px]">
                                            <x-icon-check class="text-[#2563EB]" />
                                            <p class="text-xs text-[#1F2937]">Kembali ke Partanyaan Sebelumnya</p>
                                        </div>
                                    @endif

                                    @if ($subtest->is_random_answers)
                                        <div class="flex gap-x-3 py-[5px]">
                                            <x-icon-check class="text-[#2563EB]" />
                                            <p class="text-xs text-[#1F2937]">Acak Jawaban Otomatis</p>
                                        </div>
                                    @endif

                                    @if ($subtest->is_have_time_limit)
                                        <div class="flex gap-x-3 py-[5px]">
                                            <x-icon-check class="text-[#2563EB]" />
                                            <p class="text-xs text-[#1F2937]">Batasi Waktu Pengerjaan</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-1 items-end justify-end gap-x-[25px]">
                                    <x-icon-trash-2
                                        class="h-6 w-6 cursor-pointer text-solid-red"
                                        wire:click="deleteSubtest('{{ json_encode($item) }}')"
                                    />
                                    <x-icon-pencil-line class="h-6 w-6 cursor-pointer text-[#1F2937]" />
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @foreach ($this->subtestAvailable as $item)
                        <div
                            class="{{ $item->isSelected ? 'bg-[#F7FBFF]' : 'bg-white' }} flex max-h-fit min-h-[280px] w-full shrink-0 gap-x-5 rounded-lg border p-5"
                        >
                            <div class="flex flex-1 flex-col gap-y-5">
                                <p class="font-quicksand text-lg font-semibold">
                                    <span class="text-blue-ui">{{ $item->test_name }}</span>
                                    :
                                    @foreach ($item->measuting_instruments as $key => $measuring)
                                        {{ $key }} ,
                                    @endforeach
                                </p>
                                <p class="w-[65%] text-sm text-[#6B7280]">
                                    Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang
                                    mencakup kemampuan verbal, numerik, dan spasial.
                                </p>
                                <div class="grid w-full grid-cols-4 gap-y-[20px]">
                                    {{-- line 1 --}}
                                    <div class="">
                                        <p class="text-xs">Tipe Soal</p>
                                        <p class="text-sm font-medium">Pilihan Ganda</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Jumlah Soal</p>
                                        <p class="text-sm font-medium">30 soal</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Point per Soal</p>
                                        <p class="text-sm font-medium">1 Poin</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Total Point</p>
                                        <p class="text-sm font-medium">20 Poin</p>
                                    </div>
                                    {{-- line 2 --}}
                                    <div class="">
                                        <p class="text-xs">Waktu Pengerjaan</p>
                                        <p class="text-sm font-medium">25 menit</p>
                                    </div>
                                    <div class="">
                                        <p class="text-xs">Waktu Pengerjaan</p>
                                        <p class="text-sm font-medium">0 menit</p>
                                    </div>
                                </div>
                            </div>
                            {{-- right --}}
                            <div class="flex h-full w-[300px] shrink-0 flex-col">
                                <div class="flex w-full justify-between">
                                    <p class="font-quicksand text-[15px] font-semibold text-[#1F2937]">Opsi Tes</p>
                                    <button
                                        class="rounded-lg border border-blue-ui px-3 py-1 text-[15px] font-medium text-blue-ui"
                                    >
                                        Pilih
                                    </button>
                                </div>
                                <div class="flex flex-col justify-center">
                                    <div class="mt-5 flex gap-x-3 py-[5px]">
                                        <x-icon-check class="text-[#2563EB]" />
                                        <p class="text-xs text-[#1F2937]">Acak Soal Otomatis</p>
                                    </div>
                                    <div class="flex gap-x-3 py-[5px]">
                                        <x-icon-check class="text-[#2563EB]" />
                                        <p class="text-xs text-[#1F2937]">Kembali ke Partanyaan Sebelumnya</p>
                                    </div>
                                    <div class="flex gap-x-3 py-[5px]">
                                        <x-icon-check class="text-[#2563EB]" />
                                        <p class="text-xs text-[#1F2937]">Acak Jawaban Otomatis</p>
                                    </div>
                                    <div class="flex gap-x-3 py-[5px]">
                                        <x-icon-check class="text-[#2563EB]" />
                                        <p class="text-xs text-[#1F2937]">Batasi Waktu Pengerjaan</p>
                                    </div>
                                </div>
                                <div class="flex flex-1 items-end justify-end gap-x-[25px]">
                                    <x-icon-trash-2 class="h-6 w-6 cursor-pointer text-solid-red" />
                                    <x-icon-pencil-line class="h-6 w-6 cursor-pointer text-[#1F2937]" />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- modal add subtest --}}
    @if ($this->addSubtestModal)
        <div
            class="fixed left-0 top-0 flex h-screen w-screen items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="modalHandler('addSubtestModal' , 'selectSubtestModal')"
            x-data="{ isDropdownOpen: false }"
        >
            <div
                class="thin-scrollbar flex h-[90%] w-[80%] flex-col overflow-y-auto rounded-[20px] bg-white px-[30px] py-[30px]"
                onclick="event.stopPropagation()"
            >
                <p class="font-quicksand text-2xl font-semibold text-[#1F2937]">Buat Subtest</p>
                <p class="text-sm font-semibold text-[#1F2937]">Nama Subtest</p>
                <input
                    type="text"
                    name="test_name"
                    id="test_name"
                    placeholder="Subtest name"
                    wire:model="newSubtest.test_name"
                    class="mt-[10px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                />

                <p class="mt-5 text-sm font-semibold text-[#1F2937]">Pilih Komponen</p>
                <livewire:components.custom-selectbox
                    :selectedOption="$this->selectedTestComponents"
                    :options="$this->testComponentsOptions"
                    :info="'selectedTestComponents'"
                />
                {{-- select alat ukur --}}
                <div class="mt-5 w-full shrink-0 rounded-2xl border border-[#ADDBFF] bg-[#D9ECFB] p-5">
                    <div class="flex w-full">
                        <span class="flex-1 text-sm font-semibold text-[#1F2937]">Alat Ukur</span>
                        <span class="flex-1 text-sm font-semibold text-[#1F2937]">Tipe Soal</span>
                    </div>
                    <div class="mt-5 flex w-full gap-x-5">
                        <div class="flex-1" x-data="{ isDropdownOpen: false }">
                            <livewire:components.custom-selectbox
                                :selectedOption="$this->selectedMeasuringInstruments"
                                :options="$this->measuringInstrumentsOptions"
                                :info="'selectedMeasuringInstruments'"
                            />
                        </div>
                        <div class="flex flex-1 items-center">
                            <input
                                type="text"
                                name="test_name"
                                id="test_name"
                                wire:model="measuringInstrumentData.{{ $this->selectedMeasuringInstruments }}.question_type"
                                value="Pilihan ganda dengan bacaan"
                                disabled
                                class="w-full select-none rounded-lg border border-gray-200 bg-[#E5E7EB] px-4 py-2.5 text-[#6B7280] shadow-text-input"
                            />
                            @if ($this->selectedTestComponents == 'Working Memory(WM)')
                                <x-icon-plus class="ml-5 h-6 w-6 cursor-pointer text-[#14B8A6]" />
                            @endif
                        </div>
                    </div>
                    {{-- list alat ukur --}}

                    @foreach ($this->measuringLists as $key => $item)
                        <div class="mt-[10px] flex w-full gap-x-5">
                            <div class="flex flex-1 items-center border-b border-[#ADDBFF]">
                                <p class="text-15 my-[14px] font-medium">
                                    {{ $this->measuringInstrumentData[$key]->measuring }}
                                </p>
                            </div>
                            <div class="flex flex-1 items-center">
                                <div class="w-full border-b border-[#ADDBFF]">
                                    <p class="text-15 my-[14px] font-medium text-[#6B7280]">
                                        {{ $this->measuringInstrumentData[$key]->question_type }}
                                    </p>
                                </div>
                                @if ($this->selectedTestComponents == 'Working Memory(WM)')
                                    <x-icon-trash-2 class="ml-5 h-6 w-6 cursor-pointer text-solid-red" />
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                {{-- border --}}
                <div class="mb-[30px] mt-[35px] flex w-full items-center gap-x-4 text-[#6B7280]">
                    <span class="h-[1px] w-full bg-[#6B7280]"></span>
                    <p class="text-base font-medium">Pengaturan</p>
                    <span class="h-[1px] w-full bg-[#6B7280]"></span>
                </div>
                {{-- settings --}}
                <div class="mb-5 grid w-full grid-cols-2 gap-5">
                    @foreach ($this->newSubtest->checkbox_settings as $index => $item)
                        <div class="flex justify-between border-b pb-5">
                            <p class="text-[14px] font-semibold">{{ $item->title }}</p>
                            <label
                                for="{{ $item->key }}"
                                class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                            >
                                <label
                                    for="{{ $item->key }}"
                                    class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full"
                                >
                                    <input
                                        type="checkbox"
                                        class="hidden"
                                        name="{{ $item->key }}"
                                        id="{{ $item->key }}"
                                        wire:model.live="newSubtest.checkbox_settings.{{ $index }}.value"
                                    />
                                </label>
                            </label>
                        </div>
                    @endforeach
                </div>
                {{-- input --}}
                <div class="mt-5 flex w-full gap-x-5 border-b pb-5">
                    <div class="grid w-1/2 grid-cols-3 gap-x-[10px] gap-y-5">
                        @foreach ($this->newSubtest->input_settings as $index => $item)
                            @if ($index <= 5)
                                <div class="">
                                    <p>{{ $item->title }}</p>
                                    <input
                                        type="text"
                                        onkeypress="return /[0-9]/i.test(event.key)"
                                        name="{{ $item->key }}"
                                        id="{{ $item->key }}"
                                        placeholder="0"
                                        wire:model.live="newSubtest.input_settings.{{ $index }}.value"
                                        value="20"
                                        class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                                    />
                                </div>
                            @endif
                        @endforeach
                    </div>
                    <div class="w-1/2">
                        <p>{{ $this->newSubtest->input_settings[6]->title }}</p>
                        <input
                            type="text"
                            onkeypress="return /[0-9]/i.test(event.key)"
                            name="{{ $this->newSubtest->input_settings[6]->key }}"
                            id="{{ $this->newSubtest->input_settings[6]->key }}"
                            wire:model="newSubtest.input_settings.6.value"
                            placeholder="0"
                            class="mt-[5px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                        />
                    </div>
                </div>
                <div class="mt-5">
                    <x-buttons.primary-button
                        type="button"
                        :disabled="!$this->isAddSubtestValid()"
                        {{-- :disabled="true" --}}
                        wire:click="addModalToSubtest"
                        class="mr-[10px] w-fit rounded-lg bg-blue-ui px-3 py-3 text-[15px] font-semibold text-white"
                    >
                        Simpan Subtes
                    </x-buttons.primary-button>
                    <x-buttons.primary-button
                        type="button"
                        :disabled="false"
                        wire:click="resetSubtestData"
                        class="w-fit rounded-md border-none bg-transparent px-3 py-3 text-[15px] font-semibold text-[#6B7280] hover:bg-transparent"
                    >
                        Batal
                    </x-buttons.primary-button>
                </div>
            </div>
        </div>
    @endif
</div>
