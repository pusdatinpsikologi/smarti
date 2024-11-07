<div>
    <x-cards.project-group-card
        :title="'Bacaan'"
        :description="'Anda dapat memasukan text maupun gambar pada kontent bacaan'"
    >
        <p class="mb-[10px] text-sm font-semibold">Judul Bacaan</p>
        <input
            type="text"
            name="multiple_choice_text"
            class="w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-secondary-gray"
        />
        <div class="relative mt-5 w-full">
            <p class="mb-[10px] text-sm font-semibold">Konten Bacaan (ID : 987161)</p>
            <x-tiptap-editor wire:model="content"></x-tiptap-editor>
            <button class="absolute bottom-4 right-5" wire:click="checkContent">
                <x-icon-send class="text-secondary-gray" />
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
                        <p class="text-xs font-normal text-secondary-gray">Kode Soal</p>
                        <p class="text-lg font-semibold">SO0129345</p>
                    </div>
                    <div class="">
                        <p class="text-xs font-normal text-secondary-gray">Level</p>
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
                    Konten Soal For covered which flatter he is parents the doing it and how evening. Hand. Of into to
                    the to and by coffee he worthy the want when ticket options explains spree. Country. Free
                    intentionally on first the for on didn't before always how the clock bright time not build the
                    origin than even thing having behind issues of to this be to the I until of person, considerations,
                    preparation escape, the a his be the our at of made gone phase inn a not officers in networks. Human
                    shall was the left of sovereignty. Select he them. Tone who gradually.
                </p>
                <hr />
                <h3 class="text-lg font-semibold">Pilihan Jawaban</h3>
                <ul class="w-fit list-decimal pl-[20px] text-[15px]">
                    <li>Validitas</li>
                    <li class="relative">
                        <span class="font-bold text-dark-green">Kepribadian</span>
                        <span class="absolute left-[110%] top-0 rounded-full bg-[#CCFBF1] p-1">
                            <x-icon-check class="h-3 w-3 text-tertiary-green" />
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
                    <p class="mb-[10px] text-[14px] font-semibold">Konten Soal</p>
                    <x-tiptap-editor wire:model="content"></x-tiptap-editor>
                    <button class="absolute bottom-4 right-5" wire:click="checkContent">
                        <x-icon-send class="text-secondary-gray" />
                    </button>
                </div>
                <div class="mt-[24px] flex w-full items-center justify-between">
                    <div class="">
                        <p class="text-lg font-semibold">Pilihan Jawaban</p>
                        <p class="text-xs font-normal text-secondary-gray">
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
                                    class="w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-secondary-gray"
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
                                class="w-full flex-1 rounded-lg border border-[#E5E7EB] text-[15px] font-medium text-secondary-gray"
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
</div>
