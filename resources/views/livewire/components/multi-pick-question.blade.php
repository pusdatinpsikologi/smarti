<div class="flex flex-col gap-20">
    <div class="flex flex-col gap-5">
        <p class="text-sm text-secondary-gray">
            {{ __('Multipick dapat berupa pilihan tunggal atau pilihan lebih dari satu.') }}
        </p>

        <div class="w-[250px]">
            <livewire:components.selectbox
                :data_source="$options_type"
                :selected_option="$selected_option_type->name"
            />
        </div>

        <div class="flex w-full flex-col gap-2">
            <p class="text-[14px] font-semibold">{{ __('Konten Soal') }}</p>
            <x-tiptap-editor wire:model="content"></x-tiptap-editor>
            @if ($showContentValidationMessage)
                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">{{ __('Silahkan isi') }}</p>
            @endif
        </div>

        <div wire:show="show_radio_button_options" class="flex flex-col space-y-5">
            <div class="flex gap-4">
                <div class="pt-8">
                    <input type="radio" class="my-auto h-5 w-5 cursor-not-allowed" disabled />
                </div>

                <div class="w-full">
                    <x-forms.input-label for="first_radio_button" :value="__('Opsi 1')" class="font-semibold" />
                    <x-forms.text-input
                        id="first_radio_button"
                        class="mt-1 w-full"
                        type="text"
                        name="first_radio_button"
                        autocomplete="off"
                        wire:model="first_radio_button"
                    />
                </div>
            </div>
            <div class="flex gap-4">
                <div class="pt-8">
                    <input type="radio" class="my-auto h-5 w-5 cursor-not-allowed" disabled />
                </div>

                <div class="w-full">
                    <x-forms.input-label for="first_radio_button" :value="__('Opsi 2')" class="font-semibold" />
                    <x-forms.text-input
                        id="second_radio_button"
                        class="mt-1 w-full"
                        type="text"
                        name="second_radio_button"
                        autocomplete="off"
                        wire:model="second_radio_button"
                    />
                </div>
            </div>
        </div>

        <div class="flex justify-between">
            <p class="my-auto font-semibold">{{ __('Subsoal (Opsional)') }}</p>
            <hr />
            <x-buttons.primary-button
                wire:click="addSubQuestionInput"
                class="transition-300 rounded-lg border border-blue-ui bg-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                wire:loading.attr="disabled"
            >
                {{ __('Tambah Subsoal') }}
            </x-buttons.primary-button>
        </div>

        <hr />

        @if (! empty($this->subquestion_inputs))
            @foreach ($this->subquestion_inputs as $index => $subquestion_input)
                <div class="flex gap-2">
                    <div
                        class="mb-2 flex flex-1 flex-col gap-4 rounded-lg border border-light-blue bg-[#D9ECFB] p-[30px]"
                    >
                        <p class="font-bold">{{ __('Subsoal ' . $index + 1) }}</p>

                        <div x-data="{ isSelectBoxOpen: false }">
                            <div
                                x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                class="relative flex h-[47px] w-[250px] cursor-pointer items-center justify-between gap-2 rounded-lg border bg-white px-4 text-sm font-medium text-secondary-gray"
                                ,
                            >
                                <p>{{ $selected_option_type_child[$index]->name }}</p>

                                <ul
                                    wire:key="option_type_child-{{ $index }}"
                                    class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                    x-show="isSelectBoxOpen"
                                >
                                    @foreach ($options_type as $item)
                                        <li
                                            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                            wire:click="selectOptionTypeChild('{{ $index }}', '{{ $item->name }}')"
                                        >
                                            {{ $item->name }}
                                        </li>
                                    @endforeach
                                </ul>
                                <x-icon-chevrons-up-down class="h-4 w-4" />
                            </div>
                        </div>

                        @if ($subquestion_input->show_option_questions)
                            <div class="w-80">
                                <p class="mb-2 text-sm font-semibold">{{ __('Pilih Opsi') }}</p>
                                <div x-data="{ isSelectBoxOpen: false }">
                                    <div
                                        x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                        class="relative flex h-[47px] w-[250px] cursor-pointer items-center justify-between gap-2 rounded-lg border bg-white px-4 text-sm font-medium text-secondary-gray"
                                        ,
                                    >
                                        <p>{{ $selected_option_questions[$index]->name }}</p>

                                        <ul
                                            wire:key="option_questions-{{ $index }}"
                                            class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                            x-show="isSelectBoxOpen"
                                        >
                                            @foreach ($all_options_questions[$index] as $item)
                                                <li
                                                    class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                                    wire:click="selectOptionQuestions('{{ $index }}', '{{ $item->name }}')"
                                                >
                                                    {{ $item->name }}
                                                </li>
                                            @endforeach
                                        </ul>
                                        <x-icon-chevrons-up-down class="h-4 w-4" />
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="flex w-full flex-col gap-2">
                            <p class="text-sm font-semibold">{{ __('Konten Subsoal') }}</p>
                            <x-tiptap-editor wire:model="subquestion_inputs.{{ $index }}.text" />
                        </div>

                        <div class="flex flex-1 flex-col gap-6">
                            @if ($subquestion_inputs[$index]->mode === 'Pilihan Tunggal')
                                @foreach ($subquestion_inputs[$index]->options as $option_index => $option)
                                    <div class="flex gap-4">
                                        <input type="radio" class="my-auto h-5 w-5 cursor-not-allowed" disabled />
                                        <input
                                            id="options.{{ $option_index }}"
                                            type="text"
                                            autocomplete="off"
                                            wire:model="subquestion_inputs.{{ $index }}.options.{{ $option_index }}.text"
                                            class="block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                        />
                                    </div>
                                @endforeach
                            @endif

                            @if ($subquestion_inputs[$index]->mode === 'Pilihan Lebih dari satu')
                                @foreach ($subquestion_inputs[$index]->options as $option_index => $option)
                                    <div class="flex gap-4">
                                        <input
                                            type="checkbox"
                                            disabled
                                            class="my-auto h-5 w-5 rounded accent-blue-ui"
                                        />
                                        <input
                                            id="options.{{ $option_index }}"
                                            type="text"
                                            autocomplete="off"
                                            wire:model="subquestion_inputs.{{ $index }}.options.{{ $option_index }}.text"
                                            class="block w-full rounded-lg border-gray-200 px-4 py-3 text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:cursor-not-allowed disabled:opacity-50 dark:border-neutral-700 dark:bg-neutral-900 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"
                                        />

                                        @if ($option_index === count($subquestion_inputs[$index]->options) - 1)
                                            <x-buttons.primary-button
                                                wire:click="addSubQuestionOptions({{ $index }})"
                                                class="border-none bg-transparent"
                                            >
                                                <x-icon-plus class="h-7 w-7 text-gray-700" />
                                            </x-buttons.primary-button>
                                        @else
                                            <x-buttons.primary-button
                                                wire:click.prevent="removeSubQuestionOption({{ $index }}, {{  $option_index}})"
                                                class="border-none bg-transparent"
                                            >
                                                <x-icon-trash-2 class="h-7 w-7 cursor-pointer text-solid-red" />
                                            </x-buttons.primary-button>
                                        @endif
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <x-buttons.primary-button
                        wire:click.prevent="removeSubQuestionInput({{ $index }})"
                        class="border-none bg-transparent"
                    >
                        <x-icon-trash-2 class="h-7 w-7 cursor-pointer text-solid-red" />
                    </x-buttons.primary-button>
                </div>
            @endforeach
        @endif
    </div>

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
