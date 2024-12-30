<div class="flex flex-col gap-5">
    <x-cards.project-group-card
        :title="'Bacaan'"
        :description="'Anda dapat memasukan text maupun gambar pada konten bacaan'"
    >
        <p class="mb-[10px] text-sm font-semibold">Judul Bacaan</p>
        <div class="flex flex-col gap-2">
            <input
                type="text"
                name="literature_title"
                wire:model.live="literature_title"
                autocomplete="off"
                class="w-full flex-1 rounded-lg border border-soft-grey text-[15px] font-medium text-secondary-gray"
            />
            <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                @error('literature_title')
                    {{ __('Silahkan isi') }}
                @enderror
            </span>
        </div>

        <div class="mt-5 flex w-full flex-col gap-2">
            <p class="mb-[10px] text-sm font-semibold">Konten Bacaan</p>
            <x-tiptap-editor wire:model="literature_content"></x-tiptap-editor>
            @if ($showContentValidationMessage)
                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
            @endif
        </div>
    </x-cards.project-group-card>

    <x-cards.project-group-card
        :classNames="['card' => 'min-h-[300px] max-h-fit flex-col flex items-center justify-center gap-4']"
        :title="'Daftar Soal'"
        :description="'Anda dapat memasukan text atau gambar pada konten soal maupun jawaban.'"
    >
        @if ($this->dontWannaAddQuestion && ! $this->isQuestionListReady)
            <x-icon-e-commerce-03 />
            <button
                wire:click="wannaAddQuestion"
                class="transition-300 flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] px-3 py-3 text-[15px] text-blue-ui hover:bg-blue-200"
            >
                <x-icon-plus />
                Tambah Soal
            </button>
        @endif

        @if (! empty($this->list_of_questions))
            @foreach ($this->list_of_questions as $index => $question)
                <div
                    wire:key="question-{{ $index }}"
                    class="flex h-full w-full flex-col gap-2 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]"
                >
                    <div class="flex flex-col gap-1">
                        <p class="text-xs text-secondary-gray">Level</p>
                        <p class="text-sm font-semibold">{{ $question->level }}</p>
                    </div>

                    <hr class="my-2" />

                    <div class="flex flex-col gap-2">
                        <p class="text-[15px] font-bold">Konten Soal</p>
                        {!! $question->content !!}
                    </div>

                    <hr class="my-4" />

                    <div class="flex w-full flex-col gap-y-2">
                        <p class="text-[15px] font-bold">Pilihan Jawaban</p>
                        <div class="flex w-full flex-col gap-y-4 pl-4">
                            <ol class="list-decimal">
                                @foreach ($question->inputs as $index => $choice)
                                    <div class="flex gap-x-2">
                                        <li
                                            wire:key="input-{{ $index }}"
                                            @class([
                                                'text-sm',
                                                'font-bold text-dark-green' => $choice->checked,
                                            ])
                                        >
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

            @if ($this->showButtonForNewQuestion)
                <div class="flex w-full justify-end">
                    <x-buttons.primary-button
                        wire:click="addQuestion"
                        class="transition-300 flex h-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-[#E9F5FF] bg-transparent px-3 py-3 text-[15px] text-blue-ui hover:bg-blue-200"
                    >
                        <x-icon-plus />
                        {{ __('Tambah Soal') }}
                    </x-buttons.primary-button>
                </div>
            @endif
        @endif

        @if (! $this->dontWannaAddQuestion && ! $this->isQuestionListReady)
            <div class="flex w-full flex-col gap-4">
                <div class="flex h-full w-full flex-col gap-4 rounded-lg bg-[#F7FBFF] px-[30px] py-[25px]">
                    <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
                        <p class="mb-[10px] text-[14px] font-semibold">Level Soal</p>
                        <livewire:components.selectbox
                            :data_source="$questionLevel"
                            :selected_option="$selected_question_level->name"
                        />
                    </div>
                    <div class="flex w-full flex-col gap-2">
                        <p class="mb-[10px] text-[14px] font-semibold">Konten Soal</p>
                        <x-tiptap-editor wire:model="question_content"></x-tiptap-editor>
                        @if ($showQuestionContentValidationMessage)
                            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
                        @endif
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
                            class="flex items-center justify-center rounded-lg border-2 border-dotted border-light-blue p-5"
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

                            @if ($showTextValidationMessage)
                                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                                    Silahkan isi jawaban yang masih kosong
                                </p>
                            @endif
                        </div>
                    @endif

                    <div class="mt-4">
                        <hr class="py-2" />
                        <x-buttons.primary-button
                            type="button"
                            :disabled="$selected_choice_type->id == ''"
                            wire:click="addTemporaryQuestion"
                            class="transition-300 flex h-fit w-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                        >
                            {{ __('Simpan ke Daftar Soal') }}
                        </x-buttons.primary-button>
                    </div>
                </div>
            </div>
        @endif
    </x-cards.project-group-card>

    <div class="flex gap-4">
        <x-buttons.primary-button
            wire:click="save"
            class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] text-white hover:bg-blue-600"
            wire:loading.attr="disabled"
        >
            {{ __('Simpan Soal Baru') }}
        </x-buttons.primary-button>

        <x-buttons.primary-button
            class="transition-300 h-fit border-none px-4 py-[14px] text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
            wire:click="cancel"
        >
            {{ __('Batal') }}
        </x-buttons.primary-button>
    </div>
</div>

@script
    <script>
        Livewire.on('content changed', () => {
            Livewire.dispatch('content already changed');
        });
    </script>
@endscript
