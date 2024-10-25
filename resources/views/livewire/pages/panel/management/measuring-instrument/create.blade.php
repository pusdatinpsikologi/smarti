<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Enums\QuestionType;
use App\Services\MeasuringInstrumentService;

new #[Layout('layouts.app')] class extends Component {
    private $measuringInstrumentService;

    // reference data
    public $breadcrumbs = [];
    public $questionTypeOptions;
    public $questionsOptions;
    public $selectedInstructions = null;
    public $selectedQuestionType;
    public $list_of_instruction;
    public $questionType;

    public $content;
    public $isTestExampleActive;
    public $isAddingQuestions = false;
    // modal
    public $selectInstructionsModalState = false;
    public $deleteModalState;
    public $deleteModalData;
    public $selectQuestionModalState = false;
    public $selectInstructionsArray;
    public $selectedQuestion;
    public $isCreateNewInstructions;

    public function boot(MeasuringInstrumentService $measuringInstrumentService)
    {
        $this->measuringInstrumentService = $measuringInstrumentService;
    }

    public function mount()
    {
        $this->list_of_instruction = $this->measuringInstrumentService->getInstructionByQuestionType();

        $this->questionTypeOptions = [
            (object) [
                'key' => 'multiple_choice',
                'title' => 'Pilihan Ganda',
                'icon' => 'list-line',
            ],
            (object) [
                'key' => 'multiple_choice_reading',
                'title' => 'Pilihan Ganda Bacaan',
                'icon' => 'list-todo-white',
            ],
            (object) [
                'key' => 'essay',
                'title' => 'Essay',
                'icon' => 'pencil-line',
            ],
            (object) [
                'key' => 'most_least',
                'title' => 'Most-Least',
                'icon' => 'sparkles',
            ],
            (object) [
                'key' => 'likert_scale',
                'title' => 'Skala Likert',
                'icon' => 'thumbs-up',
            ],
        ];
        $this->breadcrumbs = [
            (object) [
                'name' => 'Alat Ukur',
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tambah Soal',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
        $this->selectInstructionsArray = [
            (object) [
                'isSelected' => false,
                'title' => 'Cara Pengerjaan Reading Comprehension',
            ],
            (object) [
                'isSelected' => false,
                'title' => 'Cara Pengerjaan Induction',
            ],
            (object) [
                'isSelected' => false,
                'title' => 'Cara Pengerjaan Working memory',
            ],
        ];
        $this->questionsOptions = [
            (object) [
                'kode_soal' => 'Q001',
                'level' => 'mudah',
                'description' =>
                    'waktu dengan perhatikan analisis analisis teliti akurat jawaban mungkin berhati-hati soal teliti analisis pastikan perhatikan gunakan secara pastikan jangan opsi dengan jawaban',
                'isSelected' => false,
            ],
            (object) [
                'kode_soal' => 'Q002',
                'level' => 'medium',
                'description' =>
                    'pastikan efisien strategi dulu strategi gunakan pilih waktu tergesa-gesa perhatikan pilih opsi pemecahan jangan pilih pilih jawab opsi pastikan jawaban jangan benar',
                'isSelected' => false,
            ],
            (object) [
                'kode_soal' => 'Q003',
                'level' => 'susah',
                'description' =>
                    'kerjakan berhati-hati pastikan dulu waktu perhatikan tergesa-gesa berhati-hati efisien waktu dulu pastikan waktu gunakan jawaban kerjakan gunakan jawab perhatikan akurat analisis waktu dengan opsi teliti',
                'isSelected' => false,
            ],
            (object) [
                'kode_soal' => 'Q004',
                'level' => 'mudah',
                'description' =>
                    'petunjuk akurat sebaik pemecahan gunakan analisis benar opsi jangan tergesa-gesa secara pemecahan gunakan waktu masalah dengan petunjuk jangan benar akurat perhatikan soal dengan mungkin dengan pilih pemecahan sebaik',
                'isSelected' => false,
            ],
            (object) [
                'kode_soal' => 'Q005',
                'level' => 'medium',
                'description' =>
                    'perhatikan perhatikan gunakan gunakan baca tergesa-gesa secara masalah gunakan akurat opsi strategi tergesa-gesa efisien teliti baca secara perhatikan efisien petunjuk secara gunakan mungkin jangan waktu waktu',
                'isSelected' => false,
            ],
            (object) [
                'kode_soal' => 'Q006',
                'level' => 'susah',
                'description' =>
                    'waktu baca gunakan jawaban baca soal mungkin mungkin benar pastikan kerjakan analisis masalah jawaban masalah secara pemecahan gunakan jawab gunakan pemecahan',
                'isSelected' => false,
            ],
            (object) [
                'kode_soal' => 'Q007',
                'level' => 'mudah',
                'description' =>
                    'jawab strategi kerjakan secara strategi masalah strategi akurat jawab jangan perhatikan jawab berhati-hati efisien jawab baca jawaban gunakan efisien jawaban benar efisien pemecahan kerjakan dengan',
                'isSelected' => false,
            ],
            (object) [
                'kode_soal' => 'Q008',
                'level' => 'medium',
                'description' =>
                    'pastikan pilih soal gunakan soal mungkin perhatikan teliti akurat efisien akurat sebaik mungkin berhati-hati teliti secara pemecahan baca dulu jawaban kerjakan teliti kerjakan masalah secara',
                'isSelected' => false,
            ],
            (object) [
                'kode_soal' => 'Q009',
                'level' => 'susah',
                'description' =>
                    'mungkin kerjakan opsi baca dulu dulu perhatikan kerjakan perhatikan sebaik analisis strategi opsi analisis masalah opsi pastikan baca opsi pemecahan',
                'isSelected' => false,
            ],
            (object) [
                'kode_soal' => 'Q010',
                'level' => 'mudah',
                'description' =>
                    'jangan pastikan soal masalah dulu perhatikan opsi analisis perhatikan secara dulu dulu opsi waktu dulu jawaban baca gunakan teliti petunjuk perhatikan waktu teliti dulu gunakan dengan',
                'isSelected' => false,
            ],
        ];
        $this->selectedQuestion = $this->questionsOptions[0];
    }
    public function accordionHandler($identifier, $path)
    {
        foreach ($this->$path as $key => $item) {
            if ($key == $identifier) {
                $item->isSelected = ! $item->isSelected;
            }
        }
    }
    public function modalHandler($path)
    {
        $this->$path = ! $this->$path;

        switch ($this->selectedQuestionType) {
            case 'multiple_choice':
                $this->questionType = QuestionType::MULTIPLE_CHOICE_IMAGE;
                break;
            case 'multiple_choice_reading':
                $this->questionType = QuestionType::MULTIPLE_CHOICE_TEXT;
                break;
            case 'essay':
                $this->questionType = QuestionType::ESSAY;
                break;
            case 'most_least':
                $this->questionType = QuestionType::MOST_LEAST;
                break;
            case 'likert_scale':
                $this->questionType = QuestionType::LIKERT_SCALE;
                break;
        }

        $this->list_of_instruction = $this->measuringInstrumentService->getInstructionByQuestionType(
            $this->questionType,
        );
    }

    public function debug()
    {
        dd($this->questionsOptions, false);
    }

    public function selectQuestionHandler($code)
    {
        $this->questionsOptions = array_filter($this->questionsOptions, function ($item) use ($code) {
            if ($item->kode_soal == $code) {
                $item->isSelected = ! $item->isSelected;
                $this->selectedQuestion = $item;
            }
            return $item;
        });
    }
    public function displayQuestion($object)
    {
        $questionObject = json_decode($object);
        $this->selectedQuestion = $questionObject;
    }
    public function deleteModalHandler($data, $title)
    {
        $item = json_decode($data);
        // dd($item['nama']);
        $this->deleteModalData = (object) [
            'title' => $title,
            'message' => $item->title,
            'data' => $item,
        ];
        $this->deleteModalState = true;
    }
    #[On('delete')]
    function delete(string $title, $data = null, bool $close = false)
    {
        if ($close) {
            $this->deleteModalState = false;
        } else {
            $this->selectedInstructions = null;
            $this->deleteModalState = false;
        }
    }
    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/question-bank', navigate: true);
    }
    public function selectInstruction($key)
    {
        $this->selectedInstructions = $this->selectInstructionsArray[$key];
        $this->modalHandler('selectInstructionsModalState');
    }
}; ?>

<div class="flex h-screen w-full select-none flex-col overflow-y-auto pb-5 pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <h2 class="mb-5 py-2 font-quicksand text-3xl font-bold">Buat Alat Ukur Baru</h2>
    <div class="*:mb-[30px]">
        <div class="w-full">
            <p class="mb-[10px] text-[14px] font-semibold" wire:click="debug">Nama Alat Ukur</p>
            <input
                type="text"
                name="multiple_choice_text"
                class="mr-5 w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                value="Reading Comprehension"
            />
        </div>
        {{-- select question type --}}
        <div class="w-full">
            <p class="mb-[10px] text-[14px] font-semibold">Tipe Soal</p>
            <div class="mt-[10px] flex w-full gap-x-[10px]">
                @foreach ($this->questionTypeOptions as $item)
                    <label
                        for="question_type_{{ $item->key }}"
                        class="transition-300 group relative flex h-[125px] w-[125px] cursor-pointer select-none justify-center rounded-xl border bg-white hover:border-blue-ui has-[:checked]:border-blue-ui has-[:checked]:*:text-blue-ui"
                    >
                        <input
                            type="radio"
                            name="question_type"
                            id="question_type_{{ $item->key }}"
                            wire:model.live="selectedQuestionType"
                            value="{{ $item->key }}"
                            class="peer hidden"
                        />
                        <x-dynamic-component
                            :component="'icon-' . $item->icon"
                            class="relative mb-[15px] mt-[25px] h-[35px] w-[35px] group-hover:text-blue-ui peer-checked:text-blue-ui"
                        />
                        <p
                            class="absolute top-[60%] text-center text-[13px] font-medium group-hover:text-blue-ui peer-checked:text-blue-ui"
                        >
                            {{ $item->title }}
                        </p>
                    </label>
                @endforeach
            </div>
        </div>
        <x-cards.project-group-card
            :classNames="['card' => 'flex-col']"
            :title="'Instruksi Pengerjaan'"
            :description="'Pilih instruksi untuk alat ukur ini atau buat instruksi baru'"
        >
            <div class="flex w-full space-x-[10px]">
                <button
                    class="flex h-fit w-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui"
                    wire:click="modalHandler('selectInstructionsModalState')"
                >
                    Pilih Instruksi
                    <x-icon-chevron-right class="h-4 w-4" />
                </button>
                <button
                    class="{{ $this->isCreateNewInstructions ? 'hidden' : '' }} h-fit w-fit rounded-lg border border-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui"
                    wire:click="modalHandler('isCreateNewInstructions')"
                >
                    Buat Instruksi Baru
                </button>
            </div>
            {{-- Available instructions --}}
            @if (! is_null($this->selectedInstructions))
                <div class="mt-[15px] rounded-lg bg-[#F7FBFF] p-[30px]">
                    <div class="flex w-full justify-between">
                        <p class="text-lg font-semibold">{{ $this->selectedInstructions->title }}</p>
                        <x-icon-trash-2
                            class="h-6 w-6 cursor-pointer text-[#DC2626]"
                            wire:click="deleteModalHandler('{{ json_encode($this->selectedInstructions) }}' , 'Instruksi')"
                        />
                    </div>
                    <div class="mt-5">
                        <p class="mb-5 text-[15px] font-bold">Detil Instruksi</p>
                        <ul class="list-decimal pl-5 text-[#1F2937]">
                            <li>Perhatikan dan bacalah soal dengan teliti sebelum anda menjawabnya</li>
                            <li>Anda hanya bisa memilih satu jawaban yang anda anggap benar</li>
                            <li>Kerjakan dulu soal yang menurut anda paling mudah</li>
                        </ul>
                    </div>
                    <hr class="my-5" />
                    <div class="">
                        <p class="mb-5 text-[15px] font-bold">Contoh Soal</p>
                        <p>1. Motor - Bensin = Pelari - ...</p>
                        <ul class="text-[#1F2937]">
                            <li>a. Makanan</li>
                            <li>b. Sepatu</li>
                            <li>c. Baju</li>
                            <li>d. Jalan</li>
                            <li>e. Lintasan</li>
                        </ul>
                        <p class="mt-3">Jawaban: a. Makanan</p>
                    </div>
                </div>
            @endif

            {{-- create new instructions --}}
            @if ($this->isCreateNewInstructions)
                <div class="mt-[15px] rounded-lg bg-[#F7FBFF] p-[30px]">
                    <p class="mb-[10px] text-lg font-semibold">Buat Instruksi baru</p>
                    <p class="mb-[10px] text-sm font-semibold">Judul Bacaan</p>
                    <input
                        type="text"
                        name="multiple_choice_text"
                        class="w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                    />
                    <div class="relative mt-5 w-full">
                        <p class="mb-[10px] text-sm font-semibold">Detil Instruksi</p>
                        <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                        <button class="absolute bottom-4 right-5" wire:click="checkContent">
                            <x-icon-send class="text-[#6B7280]" />
                        </button>
                    </div>
                    <hr class="my-5" />
                    <div class="flex w-full items-center gap-x-4">
                        <label
                            for="test_example_check"
                            class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                        >
                            <label
                                for="test_example_check"
                                class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white shadow-md has-[:checked]:translate-x-full"
                            >
                                <input
                                    type="checkbox"
                                    class="hidden"
                                    name="test_example_check"
                                    id="test_example_check"
                                    wire:model.live="isTestExampleActive"
                                />
                            </label>
                        </label>
                        <p class="text-sm font-medium">Buat Contoh Soal</p>
                    </div>
                    @if ($this->isTestExampleActive)
                        <div class="relative my-5 w-full">
                            <p class="mb-[10px] text-sm font-semibold">Rincian Soal</p>
                            <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                            <button class="absolute bottom-4 right-5" wire:click="checkContent">
                                <x-icon-send class="text-[#6B7280]" />
                            </button>
                        </div>
                    @endif

                    <hr class="mt-5" />
                    <button
                        class="mt-5 h-fit rounded-lg border border-blue-ui px-3 py-2 text-[15px] font-semibold text-blue-ui"
                        wire:click="debug"
                    >
                        Simpan Insturksi
                    </button>
                    <button
                        class="ml-[10px] h-fit px-3 py-2 text-[15px] text-[#6B7280]"
                        wire:click="modalHandler('isCreateNewInstructions')"
                    >
                        Batal
                    </button>
                </div>
            @endif
        </x-cards.project-group-card>
        <x-cards.project-group-card
            :classNames="['card' => ' max-h-fit flex flex-col items-center justify-center']"
            :title="'Soal'"
            :description="'Anda dapat memasukan text atau gambar pada konten soal maupun jawaban.'"
        >
            @php
                $filteredQuestion = array_filter($this->questionsOptions, function ($item) {
                    return $item->isSelected;
                });
            @endphp

            @if (empty($filteredQuestion))
                <x-icon-e-commerce-03 />
                <button
                    class="flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-3 text-[15px] text-blue-ui"
                    wire:click="modalHandler('selectQuestionModalState')"
                >
                    <x-icon-plus />
                    Tambah Soal
                </button>
            @else
                <div class="w-full space-y-[15px]">
                    @foreach ($filteredQuestion as $item)
                        <div class="h-fit w-full cursor-pointer rounded-xl border odd:bg-white even:bg-[#E5E7EB]">
                            <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                                <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFDEE9]">
                                    <x-icon-file-text class="h-[28px] w-[28px] text-[#000000]" />
                                </div>
                                <div class="flex h-full w-full items-center overflow-hidden p-5">
                                    <div class="flex min-w-0 flex-1 gap-x-5">
                                        <div class="h-full shrink-0 pr-[13px]">
                                            <p
                                                class="text-xs text-[#4e586d]"
                                                class="min-w-[130px] text-xs text-[#6B7280]"
                                            >
                                                Kode Soal
                                            </p>
                                            <p class="mt-px text-[20px] font-semibold text-[#1F2937]">
                                                {{ $item->kode_soal }}
                                            </p>
                                        </div>
                                        <div class="h-full min-w-0 max-w-full shrink grow overflow-hidden">
                                            <p class="text-xs text-[#6B7280]">Soal</p>
                                            <p
                                                class="mt-px overflow-hidden text-ellipsis whitespace-nowrap text-[20px] font-semibold text-[#1F2937]"
                                            >
                                                {{ $item->description }}
                                            </p>
                                        </div>
                                        <div class="h-full shrink-0 pr-[42px]">
                                            <p class="min-w-[110px] text-xs text-[#6B7280]">Level</p>
                                            <p class="mt-px text-[20px] font-semibold">{{ $item->level }}</p>
                                        </div>
                                    </div>
                                    <x-icon-chevron-right
                                        height="17"
                                        class="transition-300 h-[35px] w-[35px] shrink-0 cursor-pointer text-[#1F2937]"
                                    />
                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="flex w-full justify-end">
                        <button
                            class="flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-3 text-[15px] text-blue-ui"
                            wire:click="modalHandler('selectQuestionModalState')"
                        >
                            <x-icon-plus />
                            Tambah Soal
                        </button>
                    </div>
                </div>
            @endif
        </x-cards.project-group-card>
        <button
            class="mt-5 h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] font-semibold text-white"
            wire:click="debug"
        >
            Simpan Alat Ukur
        </button>
        <button class="ml-[10px] h-fit px-3 py-3 text-[15px] text-[#6B7280]">Batal</button>
    </div>

    {{-- modal instructions --}}
    @if ($this->selectInstructionsModalState)
        <div
            class="absolute left-0 top-0 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="modalHandler('selectInstructionsModalState')"
        >
            <div
                class="thin-scrollbar h-[75%] w-[80%] overflow-y-auto rounded-lg bg-[#F7F7F7] px-[50px] py-[40px]"
                onclick="event.stopPropagation()"
            >
                <h2 class="font-quicksand text-3xl font-bold">Pilih Instruksi</h2>
                <div class="flex w-full items-center justify-between">
                    <x-badge name="Tipe Soal: Pilihan Ganda" class="h-fit bg-[#DBEAFE] px-3 py-1 text-xs" />
                    <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
                </div>
                <div class="mt-5 flex w-full flex-col gap-y-[15px]">
                    @foreach ($this->list_of_instruction as $index => $instruction)
                        <div
                            wire:key="{{ $instruction->id }}"
                            x-data="{ isCollapsed: false }"
                            class="h-fit w-full cursor-pointer rounded-xl odd:bg-white even:bg-[#ECF3F8]"
                            wire:click="accordionHandler('{{ $index }}', 'selectInstructionsArray')"
                        >
                            <div class="flex h-[74px] w-full overflow-hidden rounded-xl border shadow-sm">
                                <div class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#CFE9DA]">
                                    <x-icon-book-open class="h-[34px] w-[34px] text-[#000000]" />
                                </div>
                                <div class="flex w-full items-center px-5" x-on:click="isCollapsed = ! isCollapsed">
                                    <div class="flex min-w-0 flex-1 gap-x-5">
                                        <div class="h-full flex-1 shrink-0 pr-[13px]">
                                            <p
                                                class="text-xs text-[#4e586d]"
                                                class="min-w-[130px] text-xs text-[#6B7280]"
                                            >
                                                Judul Instruksi
                                            </p>
                                            <p class="mt-px text-[20px] font-semibold text-[#1F2937]">
                                                {{ $instruction->title }}
                                            </p>
                                        </div>
                                    </div>
                                    <div :class="isCollapsed ? 'rotate-90' : 'rotate-0'">
                                        <x-icon-chevron-right
                                            height="17"
                                            class="transition-300 h-[35px] w-[35px] shrink-0 cursor-pointer text-[#1F2937]"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div
                                class="h-fit w-full space-y-[30px] rounded-b-xl rounded-t-none bg-white p-[30px]"
                                x-show="isCollapsed"
                            >
                                <div class="">
                                    <p class="mb-5 text-[15px] font-bold">Detil Instruksi</p>
                                    {!! $instruction->description !!}
                                </div>
                                <hr />
                                <div class="">
                                    <p class="mb-5 text-[15px] font-bold">Contoh Soal</p>
                                    {{ $instruction->sample_question_description }}
                                </div>
                                <div class="flex w-full justify-end">
                                    <button
                                        class="h-fit w-fit rounded-lg border border-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui"
                                        wire:click="selectInstruction('{{ $index }}')"
                                    >
                                        Pilih Instruksi Ini
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if ($this->selectQuestionModalState)
        <div
            class="absolute left-0 top-0 h-screen w-full bg-black/30 p-5 backdrop-blur-md"
            wire:click="modalHandler('selectQuestionModalState')"
        >
            <div
                class="flex h-full w-full flex-col overflow-hidden rounded-lg bg-[#D9ECFB]"
                onclick="event.stopPropagation()"
            >
                <div class="flex w-full flex-1 overflow-hidden">
                    {{-- left --}}
                    <div class="thin-scrollbar w-1/2 overflow-y-auto bg-[#F5F5F5] px-[30px] pt-[30px]">
                        <h2 class="font-quicksand text-3xl font-bold">Pilih Bank Soal</h2>
                        <div class="flex w-full items-center justify-between">
                            <x-badge name="Tipe Soal: Pilihan Ganda" class="h-fit bg-[#DBEAFE] px-3 py-1 text-xs" />
                            <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
                        </div>
                        {{-- card --}}
                        @foreach ($this->questionsOptions as $item)
                            <div
                                class="my-[10px] flex h-[75px] w-full cursor-pointer overflow-hidden rounded-xl border shadow-sm"
                                wire:click="displayQuestion('{{ json_encode($item) }}')"
                            >
                                <div
                                    class="{{ $item->isSelected ? 'bg-[#D6F2EC]' : 'bg-[#CFDEE9]' }} flex h-full w-[62px] shrink-0 items-center justify-center"
                                >
                                    @if ($item->isSelected)
                                        <x-icon-check class="h-[34px] w-[34px] text-[#000000]" />
                                    @else
                                        <x-icon-file-text class="h-[34px] w-[34px] text-[#000000]" />
                                    @endif
                                </div>
                                <div
                                    class="{{ $item->isSelected ? 'bg-[#F9FFFE]' : 'bg-white' }} flex max-w-full flex-col justify-center overflow-hidden px-5"
                                >
                                    <div class="flex gap-x-10">
                                        <p class="text-xs text-[#6B7280]">
                                            Kode Soal
                                            <span class="font-bold text-blue-ui">{{ $item->kode_soal }}</span>
                                        </p>
                                        <p class="text-xs text-[#6B7280]">
                                            Level
                                            <span class="font-bold text-blue-ui">{{ $item->level }}</span>
                                        </p>
                                    </div>
                                    <hr class="my-[5px]" />

                                    <p
                                        class="overflow-hidden text-ellipsis whitespace-nowrap text-sm font-semibold text-[#1F2937]"
                                    >
                                        {{ $item->description }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    {{-- right --}}
                    <div class="thin-scrollbar w-1/2 space-y-5 overflow-hidden overflow-y-auto bg-white p-[30px]">
                        <div class="flex gap-x-10">
                            <p class="text-xs text-[#6B7280]">
                                Kode Soal
                                <span class="font-bold text-blue-ui">{{ $this->selectedQuestion->kode_soal }}</span>
                            </p>
                            <p class="text-xs text-[#6B7280]">
                                Level
                                <span class="font-bold text-blue-ui">{{ $this->selectedQuestion->level }}</span>
                            </p>
                        </div>
                        <hr />
                        <div class="">
                            <p class="mb-[10px] text-[15px] font-bold">Detil Soal</p>
                            <p class="tex-[15px] text-[#1F2937]">
                                {{ $this->selectedQuestion->description }}
                            </p>
                        </div>
                        <hr />
                        <ul class="w-fit list-decimal pl-[20px] text-[15px]">
                            <li>Validitas</li>
                            <li class="relative">
                                <span class="font-bold text-[#009F7D]">Kepribadian</span>
                                <span class="absolute left-[110%] top-0 rounded-full bg-[#CCFBF1] p-1">
                                    <x-icon-check class="h-3 w-3 text-[#115E59]" />
                                </span>
                            </li>
                            <li>Reliabilitas</li>
                            <li>Bakat</li>
                            <li>Minat</li>
                        </ul>

                        @if ($this->selectedQuestion->isSelected)
                            <button
                                class="h-fit rounded-lg border border-[#EF4444] px-3 py-3 text-[15px] font-semibold text-[#EF4444]"
                                wire:click="selectQuestionHandler('{{ $this->selectedQuestion->kode_soal }}')"
                            >
                                Batalkan
                            </button>
                        @else
                            <button
                                class="h-fit rounded-lg border border-blue-ui px-3 py-3 text-[15px] font-semibold text-blue-ui"
                                wire:click="selectQuestionHandler('{{ $this->selectedQuestion->kode_soal }}')"
                            >
                                Pilih Soal Ini
                            </button>
                        @endif
                    </div>
                </div>
                <div class="flex h-fit w-full justify-end px-5 py-[15px]">
                    <button
                        class="h-fit rounded-lg border border-blue-ui px-3 py-3 text-[15px] font-semibold text-blue-ui"
                        wire:click="modalHandler('selectQuestionModalState')"
                    >
                        Kembali ke Alat Ukur
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if ($this->deleteModalState)
        <livewire:components.delete-modal
            :title="$deleteModalData->title"
            :data="$deleteModalData->data"
            :message="$deleteModalData->message"
        />
    @endif
</div>
