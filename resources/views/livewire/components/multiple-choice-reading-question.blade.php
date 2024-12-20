<div>
    <x-cards.project-group-card
        :title="'Bacaan'"
        :description="'Anda dapat memasukan text maupun gambar pada kontent bacaan'"
    >
        <p class="mb-[10px] text-sm font-semibold">Judul Bacaan</p>
        <input
            type="text"
            name="multiple_choice_text"
            class="w-full flex-1 rounded-lg border border-soft-grey text-[15px] font-medium text-secondary-gray"
        />
        <div class="relative mt-5 w-full">
            <p class="mb-[10px] text-sm font-semibold">Konten Bacaan</p>
            <x-tiptap-editor wire:model="literature_content"></x-tiptap-editor>
        </div>
    </x-cards.project-group-card>

    <x-cards.project-group-card
        :classNames="['container' => 'mt-[30px]', 'card' => 'min-h-[300px] max-h-fit flex-col flex items-center justify-center gap-4']"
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

        @if(!empty($this->list_of_questions))
           @foreach($this->list_of_questions as $index =>$question)
            <div wire:key="question-{{ $index }}" class="flex h-full w-full flex-col gap-4 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]">
                <p>{{ $question->level }}</p>
            </div>
           @endforeach
        @endif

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
                                wire:click="check"
                                class="h-fit w-fit rounded-lg border border-blue-ui bg-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                            >
                                {{ __('Simpan Daftar Soal') }}
                            </x-buttons.primary-button>
                        </div>
                    </div>
                @endif

                <div class="flex justify-end">
                    <x-buttons.primary-button
                        wire:click="addQuestion"
                        disabled="{{empty($this->list_of_questions)}}"
                        class="flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] bg-transparent px-3 py-3 text-[15px] text-blue-ui hover:bg-blue-200"
                    >
                        <x-icon-plus />
                        {{ __('Tambah Soal') }}
                    </x-buttons.primary-button>
                </div>
            </div>
        @endif
    </x-cards.project-group-card>
</div>
