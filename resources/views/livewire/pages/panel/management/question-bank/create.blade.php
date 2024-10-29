<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $testType;
    public $breadcrumbs = [];
    public $content;

    // multiple choices data
    public $multipleChoiceOptions;
    public $correctAnswerMultipleChoice;
    public $multipleChoiceQuestionInput;

    // multiple choice reading data
    public $selectedQuestionType = 'Gambar';
    public $isAddingQuestions = true;
    public $image;
    // essay
    public $isLockAnswer;
    public function boot()
    {
    }
    public function mount($type)
    {
        $this->testType = $type;
        $this->breadcrumbs = [
            (object) [
                'name' => 'Bank Soal',
                'icon' => 'user',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tambah Soal',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }
    // multiplce choice
    public function addNewMultipleChoiceQuestion()
    {
        if (! $this->multipleChoiceQuestionInput) {
            return;
        }
        $isValid = true;
        if (! empty($this->multipleChoiceOptions)) {
            foreach ($this->multipleChoiceOptions as $item) {
                if (strtoupper($item->answer) == strtoupper($this->multipleChoiceQuestionInput)) {
                    $isValid = false;
                }
            }
        }
        if ($isValid) {
            $newMultipleChoice = (object) [
                'answer' => $this->multipleChoiceQuestionInput,
                'key' => 'multiple_choice_answer' . $this->multipleChoiceQuestionInput,
            ];
            $this->multipleChoiceOptions[] = $newMultipleChoice;
            $this->multipleChoiceQuestionInput = '';
        }
    }
    public function checkContent()
    {
        dd($this->content);
        return $this->content;
    }

    public function modalHandler($path)
    {
        $this->$path = ! $this->$path;
    }
    #[On('changeSelectedOption')]
    public function selectBoxHandler($value, $path)
    {
        $this->$path = $value;
    }
    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/question-bank', navigate: true);
    }
    public function debug()
    {
        dd($this->correctAnswerMultipleChoice);
    }
}; ?>

<div class="flex h-screen w-full flex-col overflow-y-auto pb-5 pl-8 pr-[56px] first:py-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    {{-- title  & Breadcrumbs --}}
    <h2 class="mb-[30px] mt-[10px] flex items-center gap-x-4 font-quicksand text-3xl font-bold">
        Buat Soal Baru
        <x-badge
            :name="'Tipe Soal: ' . $this->testType"
            class="bg-[#DBEAFE] px-3 py-2 font-inter text-xs font-medium text-blue-ui"
        />
    </h2>
    @if ($this->testType == 'multiple_choice')
        <div class="*:mb-5">
            {{-- level --}}
            <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px] text-[14px] font-semibold">Level Soal</p>
                <livewire:components.custom-selectbox
                    :selectedOption="'Mudah'"
                    :options="['Mudah', 'Susah']"
                    modalStyle="full"
                />
            </div>
            {{-- soal --}}
            <div class="relative w-full">
                <p class="mb-[10px] text-[14px] font-semibold">Konten Soal (ID: SO987161)</p>
                <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                <button class="absolute bottom-4 right-5" wire:click="checkContent">
                    <x-icon-send class="text-[#6B7280]" />
                </button>
            </div>
            {{-- jawaban --}}
            <div class="flex w-full justify-between">
                <div class="">
                    <p class="text-[14px] font-semibold">Pilihan Jawaban</p>
                    <p class="text-xs text-[#6B7280]">Jawaban benar dapat ditandai dengan memilih salah satu.</p>
                </div>
                <div class="flex items-center gap-x-5" x-data="{ isDropdownOpen: false }">
                    <p class="text-[14px] font-semibold">Tipe</p>
                    <livewire:components.custom-selectbox
                        :selectedOption="'Mudah'"
                        :options="['Mudah', 'Susah']"
                        modalStyle="full"
                    />
                </div>
            </div>
            <div class="flex w-full flex-col gap-y-5 border-y py-5">
                @if (! is_null($this->multipleChoiceOptions) || $this->multipleChoiceOptions)
                    @foreach ($this->multipleChoiceOptions as $item)
                        <div class="flex w-full items-center">
                            <label
                                for="{{ $item->key }}"
                                class="mr-[29px] flex h-[14px] w-[14px] cursor-pointer items-center justify-center rounded-sm border bg-white has-[:checked]:bg-blue-ui"
                            >
                                <input
                                    type="radio"
                                    name="multiple_choice_answer"
                                    class="hidden"
                                    wire:model="correctAnswerMultipleChoice"
                                    value="{{ $item->key }}"
                                    id="{{ $item->key }}"
                                />
                                <x-icon-check class="h-[10px] w-[10px] text-white" />
                            </label>
                            <input
                                type="text"
                                name="multiple_choice_text"
                                id="{{ $item->key }}"
                                class="mr-5 w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                                disabled
                                value=""
                            />
                            <x-icon-minus-circle class="cursor-pointer text-[#EF4444]" />
                        </div>
                    @endforeach
                @endif

                <div class="flex w-full items-center">
                    <label
                        for="multiple_choice_answer"
                        class="mr-[29px] flex h-[14px] w-[14px] cursor-pointer items-center justify-center rounded-sm border bg-white has-[:checked]:bg-blue-ui"
                    >
                        <input
                            type="radio"
                            name="multiple_choice_answer"
                            class="hidden"
                            id="multiple_choice_answer"
                            disabled
                        />
                        <x-icon-check class="h-[10px] w-[10px] text-white" />
                    </label>
                    {{-- new --}}
                    <input
                        type="text"
                        name="multiple_choice_text"
                        id="multiple_choice_text"
                        class="mr-5 w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                        wire:model="multipleChoiceQuestionInput"
                    />
                    <x-icon-plus
                        class="h-[33.99px] w-[33.99px] cursor-pointer text-[#1F2937]"
                        wire:click="addNewMultipleChoiceQuestion"
                    />
                </div>
            </div>
            <button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white" wire:click="debug">
                Simpan Soal Baru
            </button>
            <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-[#6B7280]">Batal</button>
        </div>
    @endif

    @if ($this->testType == 'essay')
        <div class="*:mb-5">
            {{-- level --}}
            <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px] text-[14px] font-semibold">Level Soal</p>
                <livewire:components.custom-selectbox
                    :selectedOption="'Mudah'"
                    :options="['Mudah', 'Susah']"
                    modalStyle="full"
                />
            </div>
            <div class="relative w-full">
                <p class="mb-[10px] text-[14px] font-semibold">Konten Soal (ID: SO987161)</p>
                <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                <button class="absolute bottom-4 right-5" wire:click="checkContent">
                    <x-icon-send class="text-[#6B7280]" />
                </button>
            </div>
            <div class="flex-cl w-full">
                <p class="mb-[10px] text-[14px] font-semibold">Kunci Jawaban</p>
                <div class="flex w-full items-center gap-x-[26px]">
                    {{-- checklists --}}
                    <label
                        for="lock_questions"
                        class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]"
                    >
                        <label
                            for="lock_questions"
                            class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white shadow-md has-[:checked]:translate-x-full"
                        >
                            <input
                                type="checkbox"
                                class="hidden"
                                name="lock_questions"
                                id="lock_questions"
                                wire:model.live="isLockAnswer"
                            />
                        </label>
                    </label>
                    <input
                        type="text"
                        name="multiple_choice_text"
                        placeholder="Deskripsikan Jawaban"
                        {{ $this->isLockAnswer ? '' : 'disabled' }}
                        class="{{ $this->isLockAnswer ? 'text-[#6B7280]' : 'bg-[#F8FAFC] text-[#D1D5DB] shadow-sm backdrop-blur-lg' }} mr-5 w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium"
                    />
                </div>
            </div>
            <hr />
            <button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white" wire:click="debug">
                Simpan Soal Baru
            </button>
            <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-[#6B7280]">Batal</button>
        </div>
    @endif

    @if ($this->testType == 'most_least')
        <div class="w-full">
            <p class="mb-[10px] text-[14px] font-semibold">Kode Group : S00197345</p>
            <div
                class="grid w-full grid-cols-[repeat(14,minmax(0,1fr))] gap-x-5 gap-y-[15px] rounded-lg border border-[#ADDBFF] bg-[#D9ECFB] p-[30px]"
            >
                <div class="col-span-2 text-sm font-medium">Dimensi</div>
                <div class="col-span-2 text-sm font-medium">Scale</div>
                <div class="col-span-2 text-sm font-medium">Kode Item</div>
                <div class="col-span-7 text-sm font-medium">Item</div>
                <div class=""></div>
                @for ($i = 0; $i < 5; $i++)
                    <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                        <livewire:components.custom-selectbox
                            :selectedOption="'Mudah'"
                            :options="['Mudah', 'Susah']"
                            modalStyle="full"
                        />
                    </div>
                    <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                        <livewire:components.custom-selectbox
                            :selectedOption="'Mudah'"
                            :options="['Mudah', 'Susah']"
                            modalStyle="full"
                        />
                    </div>
                    <div class="col-span-2 text-sm font-medium">
                        <input
                            type="text"
                            name="multiple_choice_text"
                            class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                        />
                    </div>
                    <div class="col-span-7 text-sm font-medium">
                        <input
                            type="text"
                            name="multiple_choice_text"
                            class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                        />
                    </div>
                    <div class="flex items-center justify-center">
                        <x-icon-minus-circle class="cursor-pointer text-[#EF4444]" />
                    </div>
                @endfor

                <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox
                        :selectedOption="'Mudah'"
                        :options="['Mudah', 'Susah']"
                        modalStyle="full"
                    />
                </div>
                <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox
                        :selectedOption="'Mudah'"
                        :options="['Mudah', 'Susah']"
                        modalStyle="full"
                    />
                </div>
                <div class="col-span-2 text-sm font-medium">
                    <input
                        type="text"
                        name="multiple_choice_text"
                        class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                    />
                </div>
                <div class="col-span-7 text-sm font-medium">
                    <input
                        type="text"
                        name="multiple_choice_text"
                        class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                    />
                </div>
                <div class="flex items-center justify-center">
                    <x-icon-plus class="h-[34px] w-[34px] cursor-pointer" />
                </div>
            </div>
            <hr class="my-5" />
            <button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white" wire:click="debug">
                Simpan Soal Baru
            </button>
            <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-[#6B7280]">Batal</button>
        </div>
    @endif

    @if ($this->testType == 'likert_scale')
        <div class="*:mb-5">
            <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
                <p class="mb-[10px] text-[14px] font-semibold">Tingkat</p>
                <livewire:components.custom-selectbox
                    :selectedOption="'Mudah'"
                    :options="['Mudah', 'Susah']"
                    modalStyle="full"
                />
            </div>
            <div class="flex w-full gap-x-5">
                <div class="flex flex-1 flex-col" x-data="{ isDropdownOpen: false }">
                    <p class="mb-[10px] text-[14px] font-semibold">Pertanyaan Tingkat 1</p>
                    <livewire:components.custom-selectbox
                        :selectedOption="'Mudah'"
                        :options="['Mudah', 'Susah']"
                        modalStyle="full"
                    />
                </div>
                <div class="flex flex-1 flex-col" x-data="{ isDropdownOpen: false }">
                    <p class="mb-[10px] text-[14px] font-semibold">Pertanyaan Tingkat 2</p>
                    <livewire:components.custom-selectbox
                        :selectedOption="'Mudah'"
                        :options="['Mudah', 'Susah']"
                        modalStyle="full"
                    />
                </div>
            </div>
            <p class="mb-[10px] text-[14px] font-semibold">Skala</p>
            <div class="flex items-end gap-x-5">
                <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox
                        :selectedOption="'Mudah'"
                        :options="['Mudah', 'Susah']"
                        modalStyle="full"
                    />
                </div>
                <p class="self-center">s/d</p>
                <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox
                        :selectedOption="'Mudah'"
                        :options="['Mudah', 'Susah']"
                        modalStyle="full"
                    />
                </div>
            </div>
            <hr />
            <div class="">
                <p class="mb-[10px] text-[14px] font-semibold">Kode Group : S00197345</p>
                <div
                    class="grid w-full grid-cols-[repeat(14,minmax(0,1fr))] gap-x-5 gap-y-[15px] rounded-lg border border-[#ADDBFF] bg-[#D9ECFB] p-[30px]"
                >
                    <div class="col-span-2 text-sm font-medium">Dimensi</div>
                    <div class="col-span-2 text-sm font-medium">Scale</div>
                    <div class="col-span-2 text-sm font-medium">Kode Item</div>
                    <div class="col-span-7 text-sm font-medium">Item</div>
                    <div class=""></div>
                    @for ($i = 0; $i < 5; $i++)
                        <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                            <livewire:components.custom-selectbox
                                :selectedOption="'Mudah'"
                                :options="['Mudah', 'Susah']"
                                modalStyle="full"
                            />
                        </div>
                        <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                            <livewire:components.custom-selectbox
                                :selectedOption="'Mudah'"
                                :options="['Mudah', 'Susah']"
                                modalStyle="full"
                            />
                        </div>
                        <div class="col-span-2 text-sm font-medium">
                            <input
                                type="text"
                                name="multiple_choice_text"
                                class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                            />
                        </div>
                        <div class="col-span-7 text-sm font-medium">
                            <input
                                type="text"
                                name="multiple_choice_text"
                                class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                            />
                        </div>
                        <div class="flex items-center justify-center">
                            <x-icon-minus-circle class="cursor-pointer text-[#EF4444]" />
                        </div>
                    @endfor

                    <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                        <livewire:components.custom-selectbox
                            :selectedOption="'Mudah'"
                            :options="['Mudah', 'Susah']"
                            modalStyle="full"
                        />
                    </div>
                    <div class="col-span-2 text-sm font-medium" x-data="{ isDropdownOpen: false }">
                        <livewire:components.custom-selectbox
                            :selectedOption="'Mudah'"
                            :options="['Mudah', 'Susah']"
                            modalStyle="full"
                        />
                    </div>
                    <div class="col-span-2 text-sm font-medium">
                        <input
                            type="text"
                            name="multiple_choice_text"
                            class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                        />
                    </div>
                    <div class="col-span-7 text-sm font-medium">
                        <input
                            type="text"
                            name="multiple_choice_text"
                            class="h-full w-full rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                        />
                    </div>
                    <div class="flex items-center justify-center">
                        <x-icon-plus class="h-[34px] w-[34px] cursor-pointer" />
                    </div>
                </div>
            </div>
            <hr />
            <button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white" wire:click="debug">
                Simpan Soal Baru
            </button>
            <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-[#6B7280]">Batal</button>
        </div>
    @endif

    @if ($this->testType == 'multiple_choice_reading')
        <x-cards.project-group-card
            :title="'Bacaan'"
            :description="'Anda dapat memasukan text maupun gambar pada kontent bacaan'"
        >
            <p class="mb-[10px] text-sm font-semibold">Judul Bacaan</p>
            <input
                type="text"
                name="multiple_choice_text"
                class="w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
            />
            <div class="relative mt-5 w-full">
                <p class="mb-[10px] text-sm font-semibold">Konten Bacaan (ID : 987161)</p>
                <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                <button class="absolute bottom-4 right-5" wire:click="checkContent">
                    <x-icon-send class="text-[#6B7280]" />
                </button>
            </div>
        </x-cards.project-group-card>

        <x-cards.project-group-card
            :classNames="['container' => 'mt-[30px]', 'card' => 'min-h-[300px] max-h-fit flex-col flex items-center justify-center']"
            :title="'Daftar Soal'"
            :description="'Anda dapat memasukan text atau gambar pada konten soal maupun jawaban.'"
        >
            @if (! $this->isAddingQuestions)
                <x-icon-e-commerce-03 />
                <button
                    class="flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-3 text-[15px] text-blue-ui"
                    wire:click="modalHandler('isAddingQuestions')"
                >
                    <x-icon-plus />
                    Tambah Soal
                </button>
            @else
                {{-- available card --}}
                <div class="w-full rounded-lg bg-[#F7FBFF] px-[30px] py-[25px] *:mb-5">
                    <div class="flex w-full">
                        <div class="mr-[72px]">
                            <p class="text-xs font-normal text-[#6B7280]">Kode Soal</p>
                            <p class="text-lg font-semibold">SO0129345</p>
                        </div>
                        <div class="">
                            <p class="text-xs font-normal text-[#6B7280]">Level</p>
                            <p class="text-lg font-semibold">Mudah</p>
                        </div>
                        <div class="flex flex-1 items-center justify-end gap-x-5">
                            <x-icon-trash-2 class="h-6 w-6 text-[#DC2626]" />
                            <x-icon-pencil-line class="h-6 w-6" />
                        </div>
                    </div>
                    <hr />
                    <h3 class="text-lg font-semibold">Konten Soal</h3>
                    <p class="w-[95%] text-sm">
                        Konten Soal For covered which flatter he is parents the doing it and how evening. Hand. Of into
                        to the to and by coffee he worthy the want when ticket options explains spree. Country. Free
                        intentionally on first the for on didn't before always how the clock bright time not build the
                        origin than even thing having behind issues of to this be to the I until of person,
                        considerations, preparation escape, the a his be the our at of made gone phase inn a not
                        officers in networks. Human shall was the left of sovereignty. Select he them. Tone who
                        gradually.
                    </p>
                    <hr />
                    <h3 class="text-lg font-semibold">Pilihan Jawaban</h3>
                    <ul class="w-fit list-decimal pl-[20px] text-[15px]">
                        <li>Validitas</li>
                        <li class="relative">
                            <span class="font-bold text-[#009F7D]">Kepribadian</span>
                            <span class="absolute left-[110%] top-0 rounded-full bg-[#CCFBF1] p-1">
                                <x-icon-check class="text-tertiary-green h-3 w-3" />
                            </span>
                        </li>
                        <li>Reliabilitas</li>
                        <li>Bakat</li>
                        <li>Minat</li>
                    </ul>
                </div>
                {{-- add new --}}
                <div class="mt-5 h-full w-full rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]">
                    <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
                        <p class="mb-[10px] text-[14px] font-semibold">Level Soal</p>
                        <livewire:components.custom-selectbox
                            :selectedOption="'Mudah'"
                            :options="['Mudah', 'Susah']"
                            modalStyle="full"
                        />
                    </div>
                    <div class="relative mt-5 w-full">
                        <p class="mb-[10px] text-[14px] font-semibold">Konten Soal (ID: SO987161)</p>
                        <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                        <button class="absolute bottom-4 right-5" wire:click="checkContent">
                            <x-icon-send class="text-[#6B7280]" />
                        </button>
                    </div>
                    <div class="mt-[24px] flex w-full items-center justify-between">
                        <div class="">
                            <p class="text-lg font-semibold">Pilihan Jawaban</p>
                            <p class="text-xs font-normal text-[#6B7280]">
                                Jawaban benar dapat ditandai dengan memilih salah satu.
                            </p>
                        </div>
                        <div class="flex w-[175px] items-center gap-x-5" x-data="{ isDropdownOpen: false }">
                            <p class="text-lg font-semibold">Tipe</p>
                            <livewire:components.custom-selectbox
                                :selectedOption="$this->selectedQuestionType"
                                :options="['Text', 'Gambar']"
                                :info="'selectedQuestionType'"
                                modalStyle="full"
                            />
                        </div>
                    </div>
                    <div class="mt-5 flex w-full flex-col gap-y-5 border-y py-5">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="flex w-full items-center">
                                <label
                                    for="multiple-{{ $i }}"
                                    class="mr-[29px] flex h-[14px] w-[14px] cursor-pointer items-center justify-center rounded-sm border bg-white has-[:checked]:bg-blue-ui"
                                >
                                    <input
                                        type="radio"
                                        name="multiple_choice_answer"
                                        class="hidden"
                                        wire:model="correctAnswerMultipleChoice"
                                        value="multiple-{{ $i }}"
                                        id="multiple-{{ $i }}"
                                    />
                                    <x-icon-check class="h-[10px] w-[10px] text-white" />
                                </label>

                                @if ($this->selectedQuestionType == 'Text')
                                    <input
                                        type="text"
                                        name="multiple_choice_text"
                                        id=""
                                        class="w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                                        disabled
                                        value=""
                                    />
                                @else
                                    <livewire:components.image-uploader :image="$image" :withPreview="true" />
                                @endif
                                <x-icon-minus-circle class="ml-5 cursor-pointer text-[#EF4444]" />
                            </div>
                        @endfor

                        <div class="flex w-full items-center">
                            <label
                                for="multiple_choice_answer"
                                class="mr-[29px] flex h-[14px] w-[14px] cursor-pointer items-center justify-center rounded-sm border bg-white has-[:checked]:bg-blue-ui"
                            >
                                <input
                                    type="radio"
                                    name="multiple_choice_answer"
                                    class="hidden"
                                    id="multiple_choice_answer"
                                    disabled
                                />
                                <x-icon-check class="h-[10px] w-[10px] text-white" />
                            </label>
                            {{-- new --}}
                            @if ($this->selectedQuestionType == 'Text')
                                <input
                                    type="text"
                                    name="multiple_choice_text"
                                    id="multiple_choice_text"
                                    class="w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-[#6B7280]"
                                    wire:model="multipleChoiceQuestionInput"
                                />
                            @else
                                <livewire:components.image-uploader :image="$image" :withPreview="true" />
                            @endif
                            <x-icon-plus
                                class="ml-5 h-[33.99px] w-[33.99px] cursor-pointer text-[#1F2937]"
                                wire:click="addNewMultipleChoiceQuestion"
                            />
                        </div>
                    </div>
                    <button
                        class="mt-5 flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-2 text-[15px] text-blue-ui"
                        wire:click="debug"
                    >
                        Simpan ke Daftar Soal
                    </button>
                </div>
                <button
                    class="mt-[15px] flex h-fit items-center gap-x-[10px] self-end rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-3 text-[15px] text-blue-ui"
                    wire:click="debug"
                >
                    <x-icon-plus />
                    Tambah Soal
                </button>
            @endif
        </x-cards.project-group-card>
    @endif
</div>
