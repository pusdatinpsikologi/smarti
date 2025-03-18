<div class="flex w-full flex-col gap-4">
    <div class="w-80">
        <x-forms.input-label :value="__('Pilih Kategori untuk Kode Item')" class="mb-1" />
        <livewire:components.selectbox
            :data_source="$categories"
            :selected_option="$selected_category->name"
            id="category"
        />
    </div>

    {{-- FIXS QUESTIONS --}}
    <div wire:show="show_fix_models" class="flex flex-col gap-4">
        <div class="grid w-full gap-1 rounded-lg border border-light-blue bg-[#D9ECFB] p-[30px]">
            <div class="grid w-full grid-cols-12 gap-4 text-sm font-medium">
                <span class="col-span-2">{{ __('Dimensi') }}</span>
                <span class="col-span-3">{{ __('Skala') }}</span>
                <span class="col-span-2">{{ __('Kode Item') }}</span>
                <span>Item</span>
            </div>

            @foreach ($inputs as $index => $input)
                <div class="mb-2 grid grid-cols-12 gap-4" wire:key="{{ $index }}">
                    <div x-data="{ isSelectBoxOpen: false }" class="col-span-2">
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

                    <div x-data="{ isSelectBoxOpen: false }" class="col-span-3">
                        <div
                            x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                            @class([
                                'relative flex h-[47px] w-full items-center justify-between gap-2 rounded-lg border px-4 text-sm font-medium text-secondary-gray',
                                'pointer-events-none bg-[#F8FAFC]' => $selected_dimension[$index]->id === '',
                                'cursor-pointer bg-white' => $selected_dimension[$index]->id !== '',
                            ])
                        >
                            <p>{{ $selected_scales[$index]->name }}</p>

                            <ul
                                wire:key="scales-{{ $index }}"
                                class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                x-show="isSelectBoxOpen"
                            >
                                @foreach ($scales as $item)
                                    <li
                                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                        wire:click="selectScales('{{ $index }}', '{{ $item->name }}')"
                                    >
                                        {{ $item->name }}
                                    </li>
                                @endforeach
                            </ul>
                            <x-icon-chevrons-up-down class="h-4 w-4" />
                        </div>
                    </div>

                    <input
                        type="text"
                        disabled
                        wire:model.defer="inputs.{{ $index }}.item_code"
                        class="col-span-2 w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-base font-medium text-gray-600"
                    />

                    <input
                        type="text"
                        wire:model.defer="inputs.{{ $index }}.item_name"
                        @class([
                            'col-span-4 w-full rounded-lg border border-gray-300 text-base font-medium text-gray-600',
                            'pointer-events-none bg-[#F8FAFC]' => $inputs[$index]->item_code === '',
                            'bg-white' => $inputs[$index]->item_code !== '',
                        ])
                    />

                    @if ($index === count($inputs) - 1)
                        <x-buttons.primary-button
                            wire:click="addInput({{$index}})"
                            class="w-20 border-none bg-transparent"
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
            <p class="text-sm text-solid-red">
                *{{ __('Terdapat Skala yang sama, silahkan isi dengan Skala yang berbeda') }}
            </p>
        @endif

        <hr class="my-2" />

        <div class="flex gap-2">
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

    {{-- CUSTOM QUESTIONS --}}
    <div wire:show="show_custom_models" class="flex flex-col gap-4">
        <div class="w-80">
            <x-forms.input-label :value="__('Kelompokan Item')" class="mb-1" />
            <livewire:components.selectbox
                :data_source="$item_group"
                :selected_option="$selected_item_group->name"
                id="item_group"
            />
        </div>

        <div
            class="grid w-full gap-1 rounded-lg border border-light-blue bg-[#D9ECFB] p-[30px]"
            wire:show="show_items_table"
        >
            <div class="grid w-full grid-cols-12 gap-4 text-sm font-medium">
                <span class="col-span-2" wire:show="show_dimensions">{{ __('Dimensi') }}</span>
                <span class="col-span-3" wire:show="show_scales">{{ __('Skala') }}</span>
                <span class="col-span-2">{{ __('Kode Item') }}</span>
                <span>Item</span>
            </div>

            @foreach ($inputs as $index => $input)
                <div class="mb-2 grid grid-cols-12 gap-4" wire:key="{{ $index }}">
                    <div x-data="{ isSelectBoxOpen: false }" class="col-span-2" wire:show="show_dimensions">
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
                                class="medium-scrollbar absolute left-0 top-[45px] z-40 flex max-h-[250px] min-h-fit w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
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

                    <div x-data="{ isSelectBoxOpen: false }" class="col-span-3" wire:show="show_scales">
                        <div
                            x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                            @class([
                                'relative flex h-[47px] w-full items-center justify-between gap-2 rounded-lg border px-4 text-sm font-medium text-secondary-gray',
                                'pointer-events-none bg-[#F8FAFC]' => $selected_dimension[$index]->id === '',
                                'cursor-pointer bg-white' => $selected_dimension[$index]->id !== '',
                            ])
                        >
                            <p>{{ $selected_scales[$index]->name }}</p>

                            <ul
                                wire:key="scales-{{ $index }}"
                                class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                                x-show="isSelectBoxOpen"
                            >
                                @foreach ($scales as $item)
                                    <li
                                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                        wire:click="selectScales('{{ $index }}', '{{ $item->name }}')"
                                    >
                                        {{ $item->name }}
                                    </li>
                                @endforeach
                            </ul>
                            <x-icon-chevrons-up-down class="h-4 w-4" />
                        </div>
                    </div>

                    <input
                        type="text"
                        disabled
                        wire:model.defer="inputs.{{ $index }}.item_code"
                        class="col-span-2 w-full cursor-not-allowed rounded-lg border border-gray-300 bg-[#F8FAFC] text-base font-medium text-gray-600"
                    />

                    <input
                        type="text"
                        wire:model.defer="inputs.{{ $index }}.item_name"
                        @class([
                            'col-span-4 w-full rounded-lg border border-gray-300 text-base font-medium text-gray-600',
                            'pointer-events-none bg-[#F8FAFC]' => $inputs[$index]->item_code === '',
                            'bg-white' => $inputs[$index]->item_code !== '',
                        ])
                    />

                    @if ($index === count($inputs) - 1)
                        <x-buttons.primary-button
                            wire:click="addInput({{$index}})"
                            class="w-20 border-none bg-transparent"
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

        <div wire:show="show_items_table" class="mt-2">
            <h3 class="mb-3 font-semibold">{{ __('Deskripsikan Pilihan Most Least') }}</h3>
            <div class="flex flex-1 gap-4">
                <div class="flex-1">
                    <x-forms.input-label for="most" :value="__('Most')" class="font-semibold" />
                    <x-forms.text-input id="most" class="mt-1 w-full" type="text" name="most" autocomplete="off" />
                </div>
                <div class="flex-1">
                    <x-forms.input-label for="least" :value="__('Least')" class="font-semibold" />
                    <x-forms.text-input id="least" class="mt-1 w-full" type="text" name="least" autocomplete="off" />
                </div>
            </div>
        </div>

        <div wire:show="show_items_table" class="mt-10 text-center">
            <span
                class="transition-300 cursor-pointer font-semibold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
            >
                {{ __('Pratinjau Soal') }}
            </span>
        </div>
    </div>
</div>
