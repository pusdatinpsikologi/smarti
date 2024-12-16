<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Services\SubtestService;
use App\Services\TestComponentService;
use App\Services\TestCategoryService;

new #[Layout('layouts.app')] class extends Component {
    private $subtestService;
    private $testCategoryService;

    public array $list_of_subtest;
    public $list_of_test_category;
    public $list_of_component;
    public $component_id;
    public $testComponentID;
    public array $list_of_test_component = [];

    public $test_type;
    public $selected_test_type;
    public $selected_test_category;
    public $selected_test_component;

    #[Url(as: 's')]
    public $queryParamSubtest;

    public $breadcrumbs = [];
    public $image;
    public $description;

    public $selectSubtestModal = false;
    public $addSubtestModal = false;

    public $newSubtest;

    public $testComponentsOptions;
    public $selectedTestComponents;

    public $measuringInstrumentData;
    public $selectedMeasuringInstruments;

    public function boot(
        TestCategoryService $testCategoryService,
        SubtestService $subtestService,
        TestComponentService $testComponentService,
    ) {
        $this->testCategoryService = $testCategoryService;
        $this->subtestService = $subtestService;
        $this->list_of_test_component = $testComponentService->getAllTestComponent();
    }

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes Psikologi',
                'icon' => 'file-text',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detil Tes',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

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

        $this->selected_test_component = (object) [
            'id' => '',
            'name' => 'Pilih Komponen',
        ];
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

            $this->list_of_component = collect($this->list_of_test_category)
                ->filter(function ($test_category) use ($option_name) {
                    return $test_category->name === $option_name;
                })
                ->flatMap(function ($test_category) {
                    return collect($test_category->components)->map(function ($component) {
                        return (object) [
                            'id' => $component->id,
                            'name' => $component->name,
                            'subtest' => null,
                        ];
                    });
                })
                ->all();
        }

        if ($selectbox_id === 'test-component') {
            $this->selected_test_component = (object) [
                'id' => $option_id,
                'name' => $option_name,
            ];
        }
    }

    public function modalHandler($source, $secondSource = false, $index = null)
    {
        $this->component_id = (int) $index;

        $this->testComponentID = $this->list_of_component[$this->component_id]->id;
        $this->list_of_subtest = $this->subtestService->getAllSubtest($this->testComponentID);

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
        $this->list_of_subtest = $this->subtestService->getAllSubtest($this->testComponentID, $query);
    }

    public function selectSubtest($subtest)
    {
        $selected_test_component = $this->list_of_component[$this->component_id];
        $selected_test_component->subtest = json_decode($subtest);
        $this->list_of_component[$this->component_id] = $selected_test_component;
        $this->selectSubtestModal = false;
    }

    public function deleteSubtest($item)
    {
        $parsedItem = json_decode($item);
        $newData = array_filter($this->subtestData, function ($data) use ($parsedItem) {
            return $data->title != $parsedItem->title;
        });
        $this->subtestData = $newData;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('tests', navigate: true);
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-y-10 overflow-y-auto pl-9 pr-[56px]">
    <div class="pt-9">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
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
                    class="w-full select-none rounded-lg border border-gray-200 bg-medium-gray px-4 py-2.5 text-medium-grey shadow-text-input"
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
                    class="w-full select-none rounded-lg border border-gray-200 bg-medium-gray px-4 py-2.5 text-medium-grey shadow-text-input"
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
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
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
                            {{-- wire:model.live="isSettingGroup" --}}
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
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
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
                            {{-- wire:model.live="isSettingGroup" --}}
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
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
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
                            {{-- wire:model.live="isSettingGroup" --}}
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
            class="border-light-blue mt-[20px] h-fit w-full border bg-[#D9ECFB] p-[30px]"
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

            @if (empty($this->list_of_component))
                <div class="flex items-center justify-center rounded-md border-2 border-dotted border-blue-ui p-4">
                    <span class="text-gray-500">Silahkan pilih Tes Kategori</span>
                </div>
            @endif

            @if (! empty($this->list_of_component))
                <div class="flex w-full flex-col gap-y-[30px]">
                    @foreach ($this->list_of_component as $index => $component)
                        <div
                            class="w-full"
                            wire:key="component-{{ $component->id }}"
                            x-data="{ isCollapsed: false }"
                        >
                            <div
                                class="flex w-full cursor-pointer justify-between ps-[16px] hover:bg-inherit"
                                x-on:click="isCollapsed = ! isCollapsed"
                            >
                                <p
                                    class="{{ ! empty($component->subtest) ? 'text-blue-ui' : 'text-secondary-gray' }} text-[15px] font-medium"
                                >
                                    {{ $component->name }}
                                </p>

                                @if (! empty($component->subtest))
                                    <div :class="isCollapsed ?'rotate-90 ' : 'rotate-0'">
                                        <x-icon-chevron-right
                                            class="transition-300 h-[35px] w-[35px] cursor-pointer text-[#1F2937]"
                                        />
                                    </div>
                                @endif

                                @if (empty($component->subtest))
                                    <x-icon-plus
                                        class="transition-300 h-[35px] w-[35px] cursor-pointer text-[#1F2937]"
                                        wire:click="modalHandler('selectSubtestModal', false, '{{ $index }}')"
                                    />
                                @endif
                            </div>

                            @if (! empty($component->subtest))
                                <div
                                    x-show="isCollapsed"
                                    class="mt-5 min-h-[288px] w-full flex-col rounded-lg border border-white bg-[#E6F4FF] p-4"
                                >
                                    <div class="flex w-full justify-between">
                                        <div>
                                            <p class="text-xs">Alat Ukur</p>
                                            <p class="text-lg font-semibold">{{ $component->subtest->title }}</p>
                                        </div>
                                        <div class="flex gap-x-[25px]">
                                            <x-icon-trash-2
                                                class="h-6 w-6 text-solid-red"
                                                wire:click="deleteSubTest( {{ $index }})"
                                            />
                                            <x-icon-pencil-line class="h-6 w-6 text-[#1F2937]" />
                                        </div>
                                    </div>

                                    <div class="mt-[30px] grid w-full grid-cols-4 gap-y-[30px]">
                                        <div class="">
                                            <p class="text-xs">Tipe Soal</p>
                                            <p class="text-sm font-medium">
                                                {{ $component->subtest->measuring_instrument[0]->type }}
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="text-xs">Jumlah Soal</p>
                                            <p class="text-sm font-medium">
                                                {{ $component->subtest->number_of_questions }} soal
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="text-xs">Point per Soal</p>
                                            <p class="text-sm font-medium">
                                                {{ $component->subtest->number_of_points }} Poin
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="text-xs">Total Point</p>
                                            <p class="text-sm font-medium">
                                                {{ $component->subtest->score_maximum }} Poin
                                            </p>
                                        </div>
                                        <div class="">
                                            <p class="text-xs">Waktu Pengerjaan Subtes</p>
                                            <p class="text-sm font-medium">
                                                {{ $component->subtest->duration }} menit
                                            </p>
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
                            @endif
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
            Update Tes
        </x-buttons.primary-button>
        <a href="/tests">
            <x-buttons.primary-button
                type="button"
                :disabled="false"
                class="w-fit rounded-md border-none bg-transparent px-3 py-3 text-[15px] font-semibold text-secondary-gray hover:bg-transparent"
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
                                        wire:click="selectSubtest('{{ json_encode($subtest) }}')"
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
                                        wire:click="deleteSubtest('{{ json_encode($subtest) }}')"
                                    />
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
            class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="modalHandler('addSubtestModal' , 'selectSubtestModal')"
        >
            <div
                class="thin-scrollbar flex h-[90%] w-[80%] flex-col overflow-y-auto rounded-[20px] bg-white px-[30px] py-[30px]"
                onclick="event.stopPropagation()"
            >
                <p class="font-quicksand text-2xl font-semibold text-[#1F2937]">Buat Subtest</p>
                <div>
                    <p class="text-sm font-semibold text-[#1F2937]">Nama Subtest</p>
                    <input
                        type="text"
                        name="test_name"
                        id="test_name"
                        placeholder="Subtest name"
                        {{-- wire:model="newSubtest.test_name" --}}
                        class="mt-[10px] w-full select-none rounded-lg border border-gray-200 px-4 py-2.5 shadow-text-input"
                    />
                </div>

                <p class="mt-5 text-sm font-semibold text-[#1F2937]">Pilih Komponen</p>
                <div>
                    <livewire:components.selectbox
                        :data_source="$list_of_test_component"
                        :selected_option="$selected_test_component->name"
                    />
                </div>

                {{-- select alat ukur --}}
                <div class="border-light-blue mt-5 w-full shrink-0 rounded-2xl border bg-[#D9ECFB] p-5">
                    <div class="flex w-full">
                        <span class="flex-1 text-sm font-semibold text-[#1F2937]">Alat Ukur</span>
                        <span class="flex-1 text-sm font-semibold text-[#1F2937]">Tipe Soal</span>
                    </div>
                    <div class="mt-5 flex w-full gap-x-5">
                        <div class="flex-1">
                            {{--
                                <livewire:components.selectbox
                                :data_source="$test_type"
                                :selected_option="$selected_test_type->name"
                                />
                            --}}
                        </div>
                        <div class="flex flex-1 items-center">
                            <input
                                type="text"
                                name="test_name"
                                id="test_name"
                                wire:model="measuringInstrumentData.{{ $this->selectedMeasuringInstruments }}.question_type"
                                value="Pilihan ganda dengan bacaan"
                                disabled
                                class="w-full select-none rounded-lg border border-gray-200 bg-soft-grey px-4 py-2.5 text-secondary-gray shadow-text-input"
                            />
                            @if ($this->selectedTestComponents == 'Working Memory(WM)')
                                <x-icon-plus class="ml-5 h-6 w-6 cursor-pointer text-[#14B8A6]" />
                            @endif
                        </div>
                    </div>
                    {{-- list alat ukur --}}

                    {{--
                        @foreach ($this->measuringLists as $key => $item)
                        <div class="mt-[10px] flex w-full gap-x-5">
                        <div class="flex flex-1 items-center border-b border-light-blue">
                        <p class="text-15 my-[14px] font-medium">
                        {{ $this->measuringInstrumentData[$key]->measuring }}
                        </p>
                        </div>
                        <div class="flex flex-1 items-center">
                        <div class="w-full border-b border-light-blue">
                        <p class="text-15 my-[14px] font-medium text-secondary-gray">
                        {{ $this->measuringInstrumentData[$key]->question_type }}
                        </p>
                        </div>
                        @if ($this->selectedTestComponents == 'Working Memory(WM)')
                        <x-icon-trash-2 class="ml-5 h-6 w-6 cursor-pointer text-solid-red" />
                        @endif
                        </div>
                        </div>
                        @endforeach
                    --}}
                </div>

                {{-- border --}}
                <div class="mb-[30px] mt-[35px] flex w-full items-center gap-x-4 text-secondary-gray">
                    <span class="h-[1px] w-full bg-secondary-gray"></span>
                    <p class="text-base font-medium">Pengaturan</p>
                    <span class="h-[1px] w-full bg-secondary-gray"></span>
                </div>

                {{-- settings --}}
                {{--
                    <div class="mb-5 grid w-full grid-cols-2 gap-5">
                    @foreach ($this->newSubtest->checkbox_settings as $index => $item)
                    <div class="flex justify-between border-b pb-5">
                    <p class="text-[14px] font-semibold">{{ $item->title }}</p>
                    <label
                    for="{{ $item->key }}"
                    class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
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
                --}}

                {{-- input --}}
                <div class="mt-5 flex w-full gap-x-5 border-b pb-5">
                    <div class="grid w-1/2 grid-cols-3 gap-x-[10px] gap-y-5">
                        {{--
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
                        --}}
                    </div>
                    {{--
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
                    --}}
                </div>
                <div class="mt-5">
                    <x-buttons.primary-button
                        type="button"
                        wire:click="addModalToSubtest"
                        class="mr-[10px] w-fit rounded-lg bg-blue-ui px-3 py-3 text-[15px] font-semibold text-white"
                    >
                        Simpan Subtes
                    </x-buttons.primary-button>
                    <x-buttons.primary-button
                        type="button"
                        :disabled="false"
                        wire:click="resetSubtestData"
                        class="w-fit rounded-md border-none bg-transparent px-3 py-3 text-[15px] font-semibold text-secondary-gray hover:bg-transparent"
                    >
                        Batal
                    </x-buttons.primary-button>
                </div>
            </div>
        </div>
    @endif
</div>
