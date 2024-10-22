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
        if (!$this->multipleChoiceQuestionInput) {
            return;
        }
        $isValid = true;
        if (!empty($this->multipleChoiceOptions)) {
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
        $this->$path = !$this->$path;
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

<div class="flex h-screen w-full flex-col overflow-y-auto pl-8 pr-[56px] pb-5 first:py-8 ">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    {{-- title  & Breadcrumbs --}}
    <h2 class="font-quicksand text-3xl font-bold flex items-center gap-x-4 mt-[10px] mb-[30px]">
        Buat Soal Baru <x-badge :name="'Tipe Soal: ' . $this->testType"
            class="text-blue-ui bg-[#DBEAFE] text-xs font-medium px-3 font-inter py-2" />
    </h2>
    @if ($this->testType == 'multiple_choice')
        <div class="*:mb-5">
            {{-- level --}}
            <div class="w-[175px] flex flex-col" x-data="{ isDropdownOpen: false }">
                <p class="text-[14px] font-semibold mb-[10px]">Level Soal</p>
                <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
            </div>
            {{-- soal --}}
            <div class="w-full relative">
                <p class="text-[14px] font-semibold  mb-[10px]">Konten Soal (ID: SO987161)</p>
                <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                <button class="absolute bottom-4 right-5" wire:click="checkContent"><x-icon-send
                        class="text-[#6B7280]" /></button>
            </div>
            {{-- jawaban --}}
            <div class="w-full flex justify-between ">
                <div class="">
                    <p class="text-[14px] font-semibold">Pilihan Jawaban</p>
                    <p class="text-[#6B7280] text-xs ">Jawaban benar dapat ditandai dengan memilih salah satu.</p>
                </div>
                <div class="flex items-center gap-x-5" x-data="{ isDropdownOpen: false }">
                    <p class="text-[14px] font-semibold">Tipe</p>
                    <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
                </div>
            </div>
            <div class="w-full py-5 border-y flex flex-col gap-y-5">
                @if (!is_null($this->multipleChoiceOptions) || $this->multipleChoiceOptions)
                    @foreach ($this->multipleChoiceOptions as $item)
                        <div class="w-full flex items-center">
                            <label for="{{ $item->key }}"
                                class=" w-[14px] h-[14px] rounded-sm flex items-center mr-[29px] justify-center border bg-white has-[:checked]:bg-blue-ui cursor-pointer">
                                <input type="radio" name="multiple_choice_answer" class="hidden"
                                    wire:model='correctAnswerMultipleChoice' value="{{ $item->key }}"
                                    id="{{ $item->key }}">
                                <x-icon-check class="text-white w-[10px] h-[10px]" />
                            </label>
                            <input type="text" name="multiple_choice_text" id="{{ $item->key }}"
                                class="w-full flex-1 mr-5 rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]"
                                disabled value="">
                            <x-icon-minus-circle class="text-[#EF4444] cursor-pointer" />
                        </div>
                    @endforeach
                @endif
                <div class="w-full flex items-center">
                    <label for="multiple_choice_answer"
                        class=" w-[14px] h-[14px] rounded-sm flex items-center mr-[29px] justify-center border bg-white has-[:checked]:bg-blue-ui cursor-pointer">
                        <input type="radio" name="multiple_choice_answer" class="hidden" id="multiple_choice_answer"
                            disabled>
                        <x-icon-check class="text-white w-[10px] h-[10px]" />
                    </label>
                    {{-- new  --}}
                    <input type="text" name="multiple_choice_text" id="multiple_choice_text"
                        class="w-full flex-1 mr-5 rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]"
                        wire:model='multipleChoiceQuestionInput'>
                    <x-icon-plus class="w-[33.99px] h-[33.99px] text-[#1F2937] cursor-pointer"
                        wire:click="addNewMultipleChoiceQuestion" />
                </div>
            </div>
            <button class="px-3 h-fit py-2 bg-blue-ui text-[15px] text-white rounded-lg " wire:click='debug'>Simpan Soal
                Baru</button>
            <button class="px-3 h-fit py-2 text-[15px] ml-[10px] text-[#6B7280]">Batal</button>
        </div>
    @endif
    @if ($this->testType == 'essay')
        <div class="*:mb-5">
            {{-- level --}}
            <div class="w-[175px] flex flex-col" x-data="{ isDropdownOpen: false }">
                <p class="text-[14px] font-semibold mb-[10px]">Level Soal</p>
                <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
            </div>
            <div class="w-full relative">
                <p class="text-[14px] font-semibold  mb-[10px]">Konten Soal (ID: SO987161)</p>
                <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                <button class="absolute bottom-4 right-5" wire:click="checkContent"><x-icon-send
                        class="text-[#6B7280]" /></button>
            </div>
            <div class="w-full flex-cl">
                <p class="text-[14px] font-semibold  mb-[10px]">Kunci Jawaban</p>
                <div class="w-full flex gap-x-[26px] items-center">
                    {{-- checklists --}}
                    <label for="lock_questions"
                        class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-[#F3F4F6] p-[4px] has-[:checked]:bg-[#2563EB]">
                        <label for="lock_questions"
                            class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white has-[:checked]:translate-x-full shadow-md">
                            <input type="checkbox" class="hidden" name="lock_questions" id="lock_questions"
                                wire:model.live="isLockAnswer" />
                        </label>
                    </label>
                    <input type="text" name="multiple_choice_text" placeholder="Deskripsikan Jawaban"
                        {{ $this->isLockAnswer ? '' : 'disabled' }}
                        class="w-full flex-1 mr-5 rounded-lg  border border-[#E5E7EB] font-medium text-[15px] {{ $this->isLockAnswer ? 'text-[#6B7280]' : 'bg-[#F8FAFC] text-[#D1D5DB] shadow-sm backdrop-blur-lg' }}">
                </div>
            </div>
            <hr>
            <button class="px-3 h-fit py-2 bg-blue-ui text-[15px] text-white rounded-lg " wire:click='debug'>Simpan Soal
                Baru</button>
            <button class="px-3 h-fit py-2 text-[15px] ml-[10px] text-[#6B7280]">Batal</button>
        </div>
    @endif
    @if ($this->testType == 'most_least')
        <div class="w-full">
            <p class="text-[14px] font-semibold  mb-[10px]">Kode Group : S00197345</p>
            <div
                class="w-full bg-[#D9ECFB] border-[#ADDBFF] grid grid-cols-[repeat(14,minmax(0,1fr))] border rounded-lg  p-[30px] gap-y-[15px] gap-x-5">
                <div class="text-sm font-medium col-span-2">Dimensi</div>
                <div class="text-sm font-medium col-span-2">Scale</div>
                <div class="text-sm font-medium col-span-2">Kode Item</div>
                <div class="text-sm font-medium col-span-7">Item</div>
                <div class="">
                </div>
                @for ($i = 0; $i < 5; $i++)
                    <div class="text-sm font-medium col-span-2" x-data="{ isDropdownOpen: false }">
                        <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
                    </div>
                    <div class="text-sm font-medium col-span-2" x-data="{ isDropdownOpen: false }">
                        <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']"
                            modalStyle='full' />
                    </div>
                    <div class="text-sm font-medium col-span-2">
                        <input type="text" name="multiple_choice_text"
                            class="w-full h-full rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]">
                    </div>
                    <div class="text-sm font-medium col-span-7">
                        <input type="text" name="multiple_choice_text"
                            class="w-full h-full rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]">
                    </div>
                    <div class="flex items-center justify-center">
                        <x-icon-minus-circle class="text-[#EF4444] cursor-pointer" />
                    </div>
                @endfor
                <div class="text-sm font-medium col-span-2" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
                </div>
                <div class="text-sm font-medium col-span-2" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
                </div>
                <div class="text-sm font-medium col-span-2">
                    <input type="text" name="multiple_choice_text"
                        class="w-full h-full rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]">
                </div>
                <div class="text-sm font-medium col-span-7">
                    <input type="text" name="multiple_choice_text"
                        class="w-full h-full rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]">
                </div>
                <div class="flex items-center justify-center">
                    <x-icon-plus class="w-[34px] h-[34px] cursor-pointer" />
                </div>

            </div>
            <hr class="my-5">
            <button class="px-3 h-fit py-2 bg-blue-ui text-[15px] text-white rounded-lg " wire:click='debug'>Simpan
                Soal
                Baru</button>
            <button class="px-3 h-fit py-2 text-[15px] ml-[10px] text-[#6B7280]">Batal</button>
        </div>
    @endif
    @if ($this->testType == 'likert_scale')
        <div class="*:mb-5">
            <div class="w-[175px] flex flex-col" x-data="{ isDropdownOpen: false }">
                <p class="text-[14px] font-semibold mb-[10px]">Tingkat</p>
                <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
            </div>
            <div class="w-full flex gap-x-5">
                <div class="flex-1 flex flex-col" x-data="{ isDropdownOpen: false }">
                    <p class="text-[14px] font-semibold mb-[10px]">Pertanyaan Tingkat 1</p>
                    <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
                </div>
                <div class="flex-1 flex flex-col" x-data="{ isDropdownOpen: false }">
                    <p class="text-[14px] font-semibold mb-[10px]">Pertanyaan Tingkat 2</p>
                    <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
                </div>
            </div>
            <p class="text-[14px] font-semibold mb-[10px]">Skala</p>
            <div class="flex items-end gap-x-5">
                <div class="w-[175px] flex flex-col" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
                </div>
                <p class="self-center">s/d</p>
                <div class="w-[175px] flex flex-col" x-data="{ isDropdownOpen: false }">
                    <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']" modalStyle='full' />
                </div>
            </div>
            <hr>
            <div class="">
                <p class="text-[14px] font-semibold  mb-[10px]">Kode Group : S00197345</p>
                <div
                    class="w-full bg-[#D9ECFB] border-[#ADDBFF] grid grid-cols-[repeat(14,minmax(0,1fr))] border rounded-lg  p-[30px] gap-y-[15px] gap-x-5">
                    <div class="text-sm font-medium col-span-2">Dimensi</div>
                    <div class="text-sm font-medium col-span-2">Scale</div>
                    <div class="text-sm font-medium col-span-2">Kode Item</div>
                    <div class="text-sm font-medium col-span-7">Item</div>
                    <div class="">
                    </div>
                    @for ($i = 0; $i < 5; $i++)
                        <div class="text-sm font-medium col-span-2" x-data="{ isDropdownOpen: false }">
                            <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']"
                                modalStyle='full' />
                        </div>
                        <div class="text-sm font-medium col-span-2" x-data="{ isDropdownOpen: false }">
                            <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']"
                                modalStyle='full' />
                        </div>
                        <div class="text-sm font-medium col-span-2">
                            <input type="text" name="multiple_choice_text"
                                class="w-full h-full rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]">
                        </div>
                        <div class="text-sm font-medium col-span-7">
                            <input type="text" name="multiple_choice_text"
                                class="w-full h-full rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]">
                        </div>
                        <div class="flex items-center justify-center">
                            <x-icon-minus-circle class="text-[#EF4444] cursor-pointer" />
                        </div>
                    @endfor
                    <div class="text-sm font-medium col-span-2" x-data="{ isDropdownOpen: false }">
                        <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']"
                            modalStyle='full' />
                    </div>
                    <div class="text-sm font-medium col-span-2" x-data="{ isDropdownOpen: false }">
                        <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']"
                            modalStyle='full' />
                    </div>
                    <div class="text-sm font-medium col-span-2">
                        <input type="text" name="multiple_choice_text"
                            class="w-full h-full rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]">
                    </div>
                    <div class="text-sm font-medium col-span-7">
                        <input type="text" name="multiple_choice_text"
                            class="w-full h-full rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]">
                    </div>
                    <div class="flex items-center justify-center">
                        <x-icon-plus class="w-[34px] h-[34px] cursor-pointer" />
                    </div>

                </div>
            </div>
            <hr>
            <button class="px-3 h-fit py-2 bg-blue-ui text-[15px] text-white rounded-lg " wire:click='debug'>Simpan
                Soal
                Baru</button>
            <button class="px-3 h-fit py-2 text-[15px] ml-[10px] text-[#6B7280]">Batal</button>
        </div>
    @endif
    @if ($this->testType == 'multiple_choice_reading')
        <x-cards.project-group-card :title="'Bacaan'" :description="'Anda dapat memasukan text maupun gambar pada kontent bacaan'">
            <p class="mb-[10px] text-sm font-semibold">Judul Bacaan</p>
            <input type="text" name="multiple_choice_text"
                class="w-full flex-1 rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]">
            <div class="w-full relative mt-5">
                <p class="mb-[10px] text-sm font-semibold">Konten Bacaan (ID : 987161)</p>
                <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                <button class="absolute bottom-4 right-5" wire:click="checkContent"><x-icon-send
                        class="text-[#6B7280]" /></button>
            </div>
        </x-cards.project-group-card>

        <x-cards.project-group-card :classNames="['container' => 'mt-[30px]', 'card' => 'min-h-[300px] max-h-fit flex items-center justify-center']" :title="'Daftar Soal'" :description="'Anda dapat memasukan text atau gambar pada konten soal maupun jawaban.'">
            @if (!$this->isAddingQuestions)
                <x-icon-e-commerce-03 />
                <button
                    class="px-3 h-fit py-3 bg-[#E9F5FF] border border-blue-ui text-[15px] gap-x-[10px] text-blue-ui rounded-lg flex items-center"
                    wire:click="modalHandler('isAddingQuestions')"><x-icon-plus />
                    Tambah Soal</button>
            @else
                {{-- available card --}}
                <div class="w-full  rounded-lg bg-[#F7FBFF] px-[30px] py-[25px] *:mb-5">
                    <div class="w-full flex">
                        <div class="mr-[72px]">
                            <p class="text-xs font-normal text-[#6B7280]">
                                Kode Soal
                            </p>
                            <p class="text-lg font-semibold">SO0129345</p>
                        </div>
                        <div class="">
                            <p class="text-xs font-normal text-[#6B7280]">
                                Level
                            </p>
                            <p class="text-lg font-semibold">Mudah</p>
                        </div>
                        <div class="flex-1 flex justify-end items-center gap-x-5">
                            <x-icon-trash-2 class="w-6 h-6 text-[#DC2626]" />
                            <x-icon-pencil-line class="w-6 h-6" />
                        </div>
                    </div>
                    <hr>
                    <h3 class="text-lg font-semibold">Konten Soal</h3>
                    <p class="w-[95%] text-sm">Konten Soal
                        For covered which flatter he is parents the doing it and how evening. Hand. Of into to the to
                        and by coffee he worthy the want when ticket options explains spree. Country. Free intentionally
                        on first the for on didn't before always how the clock bright time not build the origin than
                        even thing having behind issues of to this be to the I until of person, considerations,
                        preparation escape, the a his be the our at of made gone phase inn a not officers in networks.
                        Human shall was the left of sovereignty. Select he them. Tone who gradually.</p>
                    <hr>
                    <h3 class="text-lg font-semibold">Pilihan Jawaban</h3>
                    <ul class="list-decimal pl-[20px] w-fit text-[15px]">
                        <li>Validitas</li>
                        <li class="relative ">
                            <span class="text-[#009F7D] font-bold ">Kepribadian</span>
                            <span class=" p-1 bg-[#CCFBF1] rounded-full  absolute top-0 left-[110%]"><x-icon-check
                                    class="w-3 h-3 text-[#115E59]" />
                            </span>
                        </li>
                        <li>Reliabilitas</li>
                        <li>Bakat</li>
                        <li>Minat</li>
                    </ul>
                </div>
                {{-- add new  --}}
                <div class="w-full h-full rounded-lg bg-[#F7FBFF] px-[30px] py-[25px] mt-5">
                    <div class="w-[175px] flex flex-col" x-data="{ isDropdownOpen: false }">
                        <p class="text-[14px] font-semibold mb-[10px]">Level Soal</p>
                        <livewire:components.custom-selectbox :selectedOption="'Mudah'" :options="['Mudah', 'Susah']"
                            modalStyle='full' />
                    </div>
                    <div class="w-full relative mt-5">
                        <p class="text-[14px] font-semibold  mb-[10px]">Konten Soal (ID: SO987161)</p>
                        <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                        <button class="absolute bottom-4 right-5" wire:click="checkContent"><x-icon-send
                                class="text-[#6B7280]" /></button>
                    </div>
                    <div class="w-full flex justify-between items-center mt-[24px]">
                        <div class="">
                            <p class="text-lg font-semibold">Pilihan Jawaban</p>
                            <p class="text-xs font-normal text-[#6B7280]">
                                Jawaban benar dapat ditandai dengan memilih salah satu.
                            </p>
                        </div>
                        <div class="w-[175px] gap-x-5 flex  items-center " x-data="{ isDropdownOpen: false }">
                            <p class="text-lg font-semibold">Tipe</p>
                            <livewire:components.custom-selectbox :selectedOption="$this->selectedQuestionType" :options="['Text', 'Gambar']"
                                :info="'selectedQuestionType'" modalStyle='full' />
                        </div>
                    </div>
                    <div class="w-full mt-5 py-5 border-y gap-y-5 flex flex-col">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="w-full flex items-center">
                                <label for="multiple-{{ $i }}"
                                    class=" w-[14px] h-[14px] rounded-sm flex items-center mr-[29px] justify-center border bg-white has-[:checked]:bg-blue-ui cursor-pointer">
                                    <input type="radio" name="multiple_choice_answer" class="hidden"
                                        wire:model='correctAnswerMultipleChoice' value="multiple-{{ $i }}"
                                        id="multiple-{{ $i }}">
                                    <x-icon-check class="text-white w-[10px] h-[10px]" />
                                </label>

                                @if ($this->selectedQuestionType == 'Text')
                                    <input type="text" name="multiple_choice_text" id=""
                                        class="w-full flex-1 rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]"
                                        disabled value="">
                                @else
                                    <livewire:components.image-uploader :image="$image" :withPreview="true" />
                                @endif
                                <x-icon-minus-circle class="text-[#EF4444] cursor-pointer ml-5" />
                            </div>
                        @endfor
                        <div class="w-full flex items-center">
                            <label for="multiple_choice_answer"
                                class=" w-[14px] h-[14px] rounded-sm flex items-center mr-[29px] justify-center border bg-white has-[:checked]:bg-blue-ui cursor-pointer">
                                <input type="radio" name="multiple_choice_answer" class="hidden"
                                    id="multiple_choice_answer" disabled>
                                <x-icon-check class="text-white w-[10px] h-[10px]" />
                            </label>
                            {{-- new  --}}
                            @if ($this->selectedQuestionType == 'Text')
                                <input type="text" name="multiple_choice_text" id="multiple_choice_text"
                                    class="w-full flex-1 rounded-lg text-[#6B7280] border border-[#E5E7EB] font-medium text-[15px]"
                                    wire:model='multipleChoiceQuestionInput'>
                            @else
                                <livewire:components.image-uploader :image="$image" :withPreview="true" />
                            @endif
                            <x-icon-plus class="w-[33.99px] h-[33.99px] text-[#1F2937] cursor-pointer ml-5"
                                wire:click="addNewMultipleChoiceQuestion" />
                        </div>
                    </div>
                    <button
                        class="px-3 h-fit py-2 mt-5  bg-[#E9F5FF] border border-blue-ui text-[15px] gap-x-[10px] text-blue-ui rounded-lg flex items-center"
                        wire:click='debug'>
                        Simpan ke Daftar Soal</button>
                </div>
                <button
                    class="px-3 mt-[15px] self-end h-fit py-3 bg-[#E9F5FF] border border-blue-ui text-[15px] gap-x-[10px] text-blue-ui rounded-lg flex items-center"
                    wire:click='debug'><x-icon-plus />
                    Tambah Soal</button>
            @endif
        </x-cards.project-group-card>
    @endif
</div>
