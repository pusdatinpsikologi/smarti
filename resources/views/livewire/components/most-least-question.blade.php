<div class="flex w-full flex-col gap-4">
    <div class="w-80">
        <x-forms.input-label :value="__('Pilih Kategori untuk Kode Item')" class="mb-2" />
        <livewire:components.selectbox
            :data_source="$categories"
            :selected_option="$selected_category->name"
            id="category"
        />
    </div>

    <div class="w-80" wire:show="show_custom_models">
        <x-forms.input-label :value="__('Kelompokan Item')" class="mb-1" />
        <livewire:components.selectbox
            :data_source="$item_group"
            :selected_option="$selected_item_group->name"
            id="item_group"
        />
    </div>

    <div wire:show="show_items_table">
        <x-forms.input-label :value="__('Pertanyaan')" class="mb-2 font-semibold" />
        <x-tiptap-editor
            class="w-full"
            wire:model="description"
            isShowAttachment="$isShowAttachment"
            :isShowButtonStrike="false"
            :isShowButtonLink="false"
            :isShowButtonOrderedList="false"
            :isShowButtonAlignment="false"
        />
    </div>

    <div class="flex w-full flex-col gap-2" wire:show="show_items_table">
        <div class="pr-12 text-right">
            <a
                class="transition-300 text-sm text-blue-ui hover:font-semibold"
                href="/dimension-scales?type=most-least-create"
                wire:navigate
            >
                {{ __('Daftar Dimensi dan Skala') }}
            </a>
        </div>
        @foreach ($inputs as $index => $input)
            <div class="flex gap-2">
                <div
                    class="mb-2 flex flex-1 flex-col gap-4 rounded-lg border border-light-blue bg-[#D9ECFB] p-[30px]"
                    wire:key="{{ $index }}"
                >
                    <div class="flex gap-4">
                        <div wire:show="show_dimensions" class="flex-1">
                            <span wire:show="show_dimensions" class="text-sm">{{ __('Dimensi') }}</span>
                            <div x-data="{ isSelectBoxOpen: false }">
                                <div
                                    x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                    @class([
                                        'relative flex h-[47px] w-full items-center justify-between gap-2 rounded-lg border px-4 text-sm font-medium text-secondary-gray',
                                        'pointer-events-none bg-[#F8FAFC]' => $selected_category->id === '',
                                        'cursor-pointer bg-white' => $selected_category->id !== '',
                                    ])
                                >
                                    <p>{{ $selected_dimension[$index]->name }}</p>

                                    <ul
                                        wire:key="dimensions-{{ $index }}"
                                        class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                        x-show="isSelectBoxOpen"
                                    >
                                        @foreach ($dimensions as $item)
                                            <li
                                                class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                                wire:click="selectDimension('{{ $index }}', '{{ $item->name }}')"
                                            >
                                                {{ $item->name }}
                                            </li>
                                        @endforeach
                                    </ul>
                                    <x-icon-chevrons-up-down class="h-4 w-4" />
                                </div>
                            </div>
                        </div>

                        <div wire:show="show_scales" class="flex-1">
                            <span wire:show="show_scales" class="text-sm">{{ __('Skala') }}</span>
                            <div x-data="{ isSelectBoxOpen: false }">
                                <div
                                    x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                                    @class([
                                        'relative flex h-[47px] w-full items-center justify-between gap-2 rounded-lg border px-4 text-sm font-medium text-secondary-gray',
                                        'pointer-events-none bg-[#F8FAFC]' => $selected_item_group->name !== 'Berdasarkan Skala' && $selected_dimension[$index]->id === '',
                                        'cursor-pointer bg-white' => $selected_item_group->name === 'Berdasarkan Skala' || $selected_dimension[$index]->id !== '',
                                    ])
                                >
                                    <p>{{ $selected_scales[$index]->name }}</p>

                                    <ul
                                        wire:key="scales-{{ $index }}"
                                        class="medium-scrollbar absolute left-0 top-[45px] z-40 flex max-h-[250px] min-h-fit w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                        x-show="isSelectBoxOpen"
                                    >
                                        @foreach ($scales as $item)
                                            <li
                                                class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                                wire:click="selectScales('{{ $index }}', '{{ $item->name }}', '{{ $item->code }}')"
                                            >
                                                {{ $item->name }}
                                            </li>
                                        @endforeach
                                    </ul>
                                    <x-icon-chevrons-up-down class="h-4 w-4" />
                                </div>
                            </div>
                        </div>

                        <div class="flex-1">
                            <span class="text-sm">{{ __('Kode Item') }}</span>
                            <input
                                type="text"
                                disabled
                                wire:model.defer="inputs.{{ $index }}.item_code"
                                class="h-[47px] w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-sm font-medium text-gray-600"
                            />
                        </div>
                    </div>

                    <div class="flex flex-1 gap-2">
                        <div class="flex-1">
                            <span class="text-sm">Item</span>
                            <x-tiptap-editor
                                class="w-full"
                                wire:model="inputs.{{ $index }}.item_name"
                                isShowAttachment="$isShowAttachment"
                                :isShowButtonStrike="false"
                                :isShowButtonLink="false"
                                :isShowButtonOrderedList="false"
                                :isShowButtonAlignment="false"
                            />
                        </div>
                    </div>
                </div>

                @if ($index === count($inputs) - 1)
                    <x-buttons.primary-button
                        wire:click="addInput({{$index}})"
                        class="border-none bg-transparent"
                        type="button"
                    >
                        <x-icon-plus class="h-7 w-7 text-gray-700" />
                    </x-buttons.primary-button>
                @else
                    <x-buttons.primary-button
                        type="button"
                        wire:click.prevent="removeInput({{ $index }})"
                        class="border-none bg-transparent"
                    >
                        <x-icon-trash-2 class="h-7 w-7 text-solid-red" />
                    </x-buttons.primary-button>
                @endif
            </div>
        @endforeach

        @if ($showTextValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                {{ __('Silahkan isi bidang yang masih kosong') }}
            </p>
        @endif
    </div>

    @if ($isScaleNameIsSame)
        <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
            {{ __('Terdapat Skala yang sama, silahkan isi dengan Skala yang berbeda') }}
        </p>
    @endif

    <div wire:show="show_items_table" class="mt-2">
        <p class="text-base font-medium text-gray-700">{{ __('Deskripsikan Pilihan Most Least') }}</p>
        <hr class="my-5" />
        <div class="mb-3 flex flex-1 gap-4">
            <div class="flex-1">
                <x-forms.input-label for="most" :value="__('Most')" class="font-semibold" />
                <x-forms.text-input
                    id="most"
                    class="mt-1 w-full"
                    type="text"
                    name="most"
                    autocomplete="off"
                    wire:model="most"
                />
            </div>
            <div class="flex-1">
                <x-forms.input-label for="least" :value="__('Least')" class="font-semibold" />
                <x-forms.text-input
                    id="least"
                    class="mt-1 w-full"
                    type="text"
                    name="least"
                    autocomplete="off"
                    wire:model="least"
                />
            </div>
        </div>
        @if ($showQuestionValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                {{ __('Silahkan isi Pernyataan Most dan Least') }}
            </p>
        @endif
    </div>

    <div wire:show="show_items_table" class="mt-10 text-center">
        <span
            wire:click="showPreview"
            class="transition-300 cursor-pointer font-semibold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
        >
            {{ $this->show_question_preview ? __('Pratinjau Ulang Soal') : __('Pratinjau Soal') }}
        </span>
    </div>

    <div class="space-y-5 rounded-lg border border-light-blue p-5" wire:show="show_question_preview">
        <h6 class="w-full text-right text-sm">
            <span class="inline-block w-1/5 text-center">{!! $this->most !!}</span>
            <span class="inline-block w-1/5 text-center">{!! $this->least !!}</span>
        </h6>

        @foreach ($this->inputs as $key => $input)
            <li class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-sm text-gray-800">
                <div class="col-span-3 bg-white px-5 py-2.5">
                    {!! $input->item_name !!}
                </div>

                <label
                    for="__{{ $input->id }}"
                    class="col-span-1 grid cursor-pointer place-items-center bg-blue-100 has-[:disabled]:cursor-not-allowed"
                >
                    <input
                        id="__{{ $input->id }}"
                        name="most"
                        type="radio"
                        value="{{ $input->item_code }}"
                        disabled
                    />
                </label>
                <label
                    for="{{ $input->id }}__"
                    class="col-span-1 grid cursor-pointer place-items-center bg-red-100 has-[:disabled]:cursor-not-allowed"
                >
                    <input
                        id="{{ $input->id }}__"
                        name="least"
                        type="radio"
                        disabled
                        value="{{ $input->item_code }}"
                    />
                </label>
            </li>
        @endforeach
    </div>

    <div class="flex gap-2" wire:show="show_items_table">
        <hr class="my-2" />
        <x-buttons.primary-button
            wire:click="save"
            disabled="{{ $this->selected_category->id === '' }}"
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
