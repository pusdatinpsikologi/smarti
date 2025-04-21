<div class="flex flex-col gap-5">
    <x-toast-error />

    <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
        <p class="mb-[10px] text-[14px] font-semibold">{{ __('Level Soal') }}</p>
        <livewire:components.selectbox
            :data_source="$questionLevel"
            :selected_option="$selected_question_level->name"
        />
        @if ($showLevelValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
        @endif
    </div>

    <div>
        <p class="text-sm font-semibold">{{ __('Konten Soal') }}</p>
    </div>

    <div class="flex flex-col gap-2">
        <x-tiptap-editor wire:model="content" isShowAttachment="$isShowAttachment"></x-tiptap-editor>
        @if ($showContentValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi</p>
        @endif

        @error('attachment')
            <span class="error space-y-1 text-sm text-red-600 dark:text-red-400">
                {{ __('File tidak boleh lebih dari 1MB') }}
            </span>
        @enderror
    </div>

    <div class="flex w-full justify-between">
        <div>
            <p class="text-[14px] font-semibold">{{ __('Pilihan Jawaban') }}</p>
            <p class="text-xs text-secondary-gray">
                {{ __('Jawaban benar dapat ditandai dengan memilih salah satu') }}
            </p>
        </div>
        <div class="flex items-center gap-x-5" x-data="{ isDropdownOpen: false }">
            <p class="text-[14px] font-semibold">{{ __('Tipe') }}</p>

            <div class="w-[140px]">
                <livewire:components.selectbox
                    :data_source="$choiceType"
                    :selected_option="$selected_choice_type->name"
                    :isUseIcon="true"
                    :disabled="$this->selected_question_level->id === ''"
                />
            </div>
        </div>
    </div>

    @if ($selected_choice_type->id === '')
        <div
            class="flex items-center justify-center rounded-lg border-2 border-dotted border-light-blue p-5 text-sm text-black-ui"
        >
            <span>{{ __('Silahkan pilih Tipe Jawaban') }}</span>
        </div>
        @if ($showAnswerValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                {{ __('Silahkan pilih Tipe Jawaban') }}
            </p>
        @endif
    @endif

    @if ($selected_choice_type->id === 'Teks')
        <div class="w-full">
            @foreach ($inputs as $index => $input)
                <div class="mb-2 flex items-center space-x-2" wire:key="inputs.{{ $index }}">
                    <input
                        id="inputs.{{ $index }}"
                        type="checkbox"
                        wire:model.lazy="inputs.{{ $index }}.checked"
                        class="h-5 w-5 rounded accent-blue-ui"
                    />

                    <input
                        id="inputs.{{ $index }}"
                        type="text"
                        wire:model.defer="inputs.{{ $index }}.text"
                        class="w-full flex-1 rounded-lg border border-gray-300 text-base font-medium text-gray-600"
                    />

                    @if ($index === count($inputs) - 1)
                        <x-buttons.primary-button wire:click="addInput" class="border-none bg-transparent">
                            <x-icon-plus class="h-7 w-7 text-gray-700" />
                        </x-buttons.primary-button>
                    @else
                        <x-buttons.primary-button
                            wire:click.prevent="removeInput({{ $index }})"
                            class="border-none bg-transparent"
                        >
                            <x-icon-trash-2 class="h-7 w-7 cursor-pointer text-solid-red" />
                        </x-buttons.primary-button>
                    @endif
                </div>
            @endforeach

            @if ($showTextValidationMessage)
                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi jawaban yang masih kosong</p>
            @endif
        </div>
    @endif

    @if ($selected_choice_type->id === 'Gambar')
        @foreach ($inputs as $index => $input)
            <label
                for="image-uploader-{{ $index }}"
                class="flex w-full flex-col justify-between"
                x-on:livewire-upload-error="$wire.showImageValidation()"
            >
                <input
                    id="image-uploader-{{ $index }}"
                    name="image-uploader-{{ $index }}"
                    type="file"
                    hidden
                    class="hidden"
                    accept="image/jpg, image/jpeg, image/png"
                    wire:model="inputs.{{ $index }}.image"
                />

                <div class="flex gap-5">
                    <div class="m-auto">
                        <input
                            id="inputs.{{ $index }}"
                            type="checkbox"
                            wire:model.lazy="inputs.{{ $index }}.checked"
                            class="h-5 w-5 rounded accent-blue-ui"
                        />
                    </div>
                    <div class="mt-1 flex w-full flex-1 gap-x-5 rounded-xl border bg-slate-50 p-5 hover:cursor-pointer">
                        <div class="flex h-60 w-[341px] shrink-0 items-center justify-center rounded-lg bg-white">
                            @if ($inputs[$index]->image)
                                <figure class="h-full w-full p-2">
                                    <img
                                        src="{{ $inputs[$index]->image->temporaryUrl() }}"
                                        alt="Image Preview"
                                        class="h-full w-full rounded-lg object-cover"
                                    />
                                </figure>
                            @else
                                <x-icon-multiple-choice-empty />
                            @endif
                        </div>

                        <div
                            class="flex h-60 flex-1 items-center justify-center rounded-lg border border-dashed border-gray-200 bg-white"
                        >
                            <div class="flex h-full flex-col items-center justify-center">
                                <figure class="w-[70px]">
                                    <x-icon-three-cover-image />
                                </figure>
                                <p class="mt-5 font-medium text-gray-800">
                                    <span class="font-semibold text-blue-600">Browse File</span>
                                </p>
                                <p class="mt-1 text-sm font-medium text-gray-400">Maximum size: 50MB</p>
                            </div>
                        </div>
                    </div>

                    <div class="m-auto">
                        @if ($index === count($inputs) - 1)
                            <x-buttons.primary-button wire:click="addInput" class="border-none bg-transparent">
                                <x-icon-plus class="h-[34px] w-[34px] text-gray-700" />
                            </x-buttons.primary-button>
                        @else
                            <x-buttons.primary-button
                                wire:click.prevent="removeInput({{ $index }})"
                                class="border-none bg-transparent"
                            >
                                <x-icon-trash-2 class="h-[34px] w-[34px] text-solid-red" />
                            </x-buttons.primary-button>
                        @endif
                    </div>
                </div>
            </label>
        @endforeach

        @if ($showImageValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi jawaban yang masih kosong</p>
        @endif
    @endif

    <div class="flex gap-2">
        <x-buttons.primary-button
            wire:click="save"
            class="transition-300 h-fit rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] text-white hover:bg-slightly-dark-blue-ui"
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
