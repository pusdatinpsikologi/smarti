<div class="flex flex-col gap-5">
    <x-cards.project-group-card
        :title="'Bacaan'"
        :description="'Anda dapat memasukan text maupun gambar pada kontent bacaan'"
    >
        <p class="mb-[10px] text-sm font-semibold">Judul Bacaan</p>
        <input
            type="text"
            name="literature_title"
            wire:model="literature_title"
            autocomplete="off"
            class="w-full flex-1 rounded-lg border border-soft-grey text-[15px] font-medium text-secondary-gray"
        />
        <div class="relative mt-5 w-full">
            <p class="mb-[10px] text-sm font-semibold">Konten Bacaan</p>
            <x-tiptap-editor wire:model="literature_content"></x-tiptap-editor>
        </div>
    </x-cards.project-group-card>

    <x-cards.project-group-card
        :classNames="['card' => 'min-h-[300px] max-h-fit flex-col flex items-center justify-center gap-4']"
        :title="'Daftar Soal'"
        :description="'Anda dapat memasukan text atau gambar pada konten soal maupun jawaban.'"
    >
        @if ($this->dontWannaAddQuestion && !$this->isQuestionListReady)
            <x-icon-e-commerce-03 />
            <button
                wire:click="wannaAddQuestion"
                class="flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-3 text-[15px] text-blue-ui"
            >
                <x-icon-plus />
                Tambah Soal
            </button>
        @endif

        @if(!empty($this->list_of_questions))
           @foreach($this->list_of_questions as $index => $question)
            <div wire:key="question-{{ $index }}" class="flex h-full w-full flex-col gap-2 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]">
                <div class'flex flex-col gap-1'>
                    <p class="text-xs text-secondary-gray">Level</p>
                    <p class="text-sm font-semibold">{{ $question->level }}</p>
                </div>

                <hr class="my-2" />

                <div class="flex flex-col gap-2">
                    <p class="text-[15px] font-bold">Konten Soal</p>
                   {!! $question->content !!}
                </div>

                <hr class="my-4" />

                <div class="flex gap-y-2 flex-col w-full">
                    <p class="text-[15px] font-bold">Pilihan Jawaban</p>
                    <div class="flex w-full gap-y-4 flex-col pl-4">
                        <ol class="list-decimal">
                            @foreach($question->inputs as $index => $choice)
                                <div class="flex gap-x-2">
                                    <li
                                        wire:key="input-{{ $index }}"
                                        @class([
                                            'text-sm',
                                            'font-bold text-dark-green' => $choice->checked,
                                        ])>
                                            {{ $choice->text }}
                                        </li>
                                    <div>
                                        @if ($choice->checked)
                                            <p class="rounded-full bg-smooth-green p-1">
                                                <x-icon-check class="h-3 w-3 text-tertiary-green" />
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
           @endforeach
        @endif

        @if (!$this->dontWannaAddQuestion && !$this->isQuestionListReady)
            <div class="flex w-full flex-col gap-4">
                @if ($question)
                        <div class="flex h-full w-full flex-col gap-4 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]">
                            <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
                                <p class="mb-[10px] text-[14px] font-semibold">Level Soal</p>
                                <livewire:components.selectbox
                                    :data_source="$questionLevel"
                                    :selected_option="$selected_question_level->name"
                                />
                            </div>
                            <div class="w-full">
                                <p class="mb-[10px] text-[14px] font-semibold">Konten Soal</p>
                                <x-tiptap-editor wire:model="question_content"></x-tiptap-editor>
                                <button class="absolute bottom-4 right-5" wire:click="checkContent">
                                    <x-icon-send class="text-secondary-gray" />
                                </button>
                            </div>
                            <div class="flex w-full items-center justify-between">
                                <div class="">
                                    <p class="text-lg font-semibold">Pilihan Jawaban</p>
                                    <p class="text-xs font-normal text-secondary-gray">
                                        Jawaban benar dapat ditandai dengan memilih salah satu.
                                    </p>
                                </div>
                                <div class="flex items-center gap-x-5" x-data="{ isDropdownOpen: false }">
                                    <p class="text-lg font-semibold">Tipe</p>

                                    <livewire:components.selectbox
                                        :data_source="$choiceType"
                                        :selected_option="$selected_choice_type->name"
                                    />
                                </div>
                            </div>

                            @if ($selected_choice_type->id === '')
                                <div
                                    class="border-light-blue flex items-center justify-center rounded-lg border-2 border-dotted p-5"
                                >
                                    <span>Silahkan pilih Tipe Soal</span>
                                </div>
                            @endif

                            @if ($selected_choice_type->id !== '')
                                <div class="w-full">
                                    @foreach ($this->inputs as $index => $input)
                                        <div class="mb-2 flex items-center space-x-2" wire:key="input-{{ $index }}">
                                            <input
                                                type="checkbox"
                                                wire:model.lazy="inputs.{{ $index }}.checked"
                                                class="h-5 w-5 rounded accent-blue-ui"
                                            />

                                            <input
                                                type="text"
                                                wire:model.defer="inputs.{{ $index }}.text"
                                                class="w-full flex-1 rounded-lg border border-gray-300 text-base font-medium text-gray-600"
                                            />

                                            @if ($index === count($this->inputs) - 1)
                                                <x-buttons.primary-button
                                                    wire:click="addInput"
                                                    class="border-none bg-transparent"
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
                                </div>
                            @endif

                            <div class="mt-4">
                                <hr class="py-2" />
                                <x-buttons.primary-button
                                    wire:click="addTemporaryQuestion"
                                    class="h-fit w-fit rounded-lg border border-blue-ui bg-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                                >
                                    {{ __('Simpan Daftar Soal') }}
                                </x-buttons.primary-button>
                            </div>
                        </div>
                @endif
            </div>
        @endif

       @if (!empty($this->list_of_questions) || !$this->dontWannaAddQuestion)
            <div class="flex justify-end w-full">
                <x-buttons.primary-button
                    wire:click="addQuestion"
                    class="flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] bg-transparent px-3 py-3 text-[15px] text-blue-ui hover:bg-blue-200"
                >
                    <x-icon-plus />
                    {{ __('Tambah Soal') }}
                </x-buttons.primary-button>
            </div>
       @endif
    </x-cards.project-group-card>

    <div class="flex gap-4">
        <x-buttons.primary-button
            wire:click="save"
            class="bg-blue-ui hover:bg-blue-600 px-3 py-3 text-white"
        >
            {{ __('Simpan Soal Baru') }}
        </x-buttons.primary-button>
        <x-buttons.primary-button
            wire:click="cancel"
            class="bg-transparent px-2 py-2 text-secondary-gray border-none"
        >
            {{ __('Batal') }}
        </x-buttons.primary-button>
    </div>
</div>
