<div class="flex flex-col gap-5">
    <div class="w-[450px]">
        <livewire:components.selectbox :data_source="$categories" :selected_option="$selected_category->name" />
    </div>

    <div class="flex w-28 flex-col gap-2" x-data="{ isDropdownOpen: false }">
        <p class="text-[14px] font-semibold">{{ __('Tingkat') }}</p>
        <livewire:components.selectbox :data_source="$level" :selected_option="$selected_level->name" />
        @if ($showLevelValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                {{ __('Silahkan isi') }}
            </p>
        @endif
    </div>
    <div class="flex w-full gap-x-5">
        <div class="flex w-1/2 flex-col gap-2">
            <x-forms.input-label for="first_level" :value="__('Pertanyaan Tingkat 1')" class="font-semibold" />
            <x-forms.text-input
                type="text"
                id="first_level"
                name="first_level"
                disabled="{{ $selected_level->id === '' ? 'disabled' : '' }}"
                wire:model.live="level_one_questions"
            />
            <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                @error('level_one_questions')
                    {{ __('Silahkan isi') }}
                @enderror
            </span>
        </div>

        @if ($selected_level->id === '2')
            <div class="flex flex-1 flex-col gap-2">
                <x-forms.input-label for="second_level" :value="__('Pertanyaan Tingkat 2')" class="font-semibold" />
                <x-forms.text-input
                    id="second_level"
                    type="text"
                    name="second_level"
                    wire:model.live="level_two_questions"
                />
                <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                    @error('level_two_questions')
                        {{ __('Silahkan isi') }}
                    @enderror
                </span>
            </div>
        @endif
    </div>
    <div class="flex flex-col gap-1">
        <p class="text-sm font-semibold">{{ __('Skala') }}</p>
        <div class="flex gap-x-5">
            <div class="z-20 flex w-28 flex-col" x-data="{ isDropdownOpen: false }">
                <livewire:components.selectbox
                    :data_source="$minimum_scales"
                    :selected_option="$selected_minimum_scale->name"
                    disabled="{{ $selected_level->id === '' ? 'disabled' : '' }}"
                />
            </div>

            <p class="self-center">s/d</p>

            <div class="z-20 flex w-28 flex-col" x-data="{ isDropdownOpen: false }">
                <livewire:components.selectbox
                    :data_source="$maximum_scales"
                    :selected_option="$selected_maximum_scale->name"
                    disabled="{{ $selected_level->id === '' || $selected_minimum_scale->id === '' || $selected_minimum_scale->id === '6' ? 'disabled' : '' }}"
                />
            </div>
        </div>
        <div>
            @if ($showMinimumScaleValidationMessage)
                <span class="text-sm text-red-600 dark:text-red-400">
                    {{ __('Silahkan isi Skala Minimum') }}
                </span>
            @endif
        </div>

        <div>
            @if ($showMaximumScaleValidationMessage)
                <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                    {{ __('Silahkan isi Skala Maksimum') }}
                </span>
            @endif
        </div>
    </div>
    <hr />
    <div class="flex flex-col gap-4">
        <div class="grid w-full gap-1 rounded-lg border border-light-blue bg-[#D9ECFB] p-[30px]">
            <div class="grid w-full grid-cols-12 gap-4 text-sm font-medium">
                <span class="col-span-2">{{ __('Dimensi') }}</span>
                <span class="col-span-3">{{ __('Skala') }}</span>
                <span class="col-span-2">{{ __('Kode Item') }}</span>
                <span>{{ __('Item') }}</span>
            </div>

            @foreach ($inputs as $index => $input)
                <div class="mb-2 grid grid-cols-12 gap-4" wire:key="{{ $index }}">
                    <div x-data="{ isSelectBoxOpen: false }" class="col-span-2">
                        <div
                            x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                            @class([
                                'relative flex h-[47px] w-[165px] items-center justify-between gap-2 rounded-lg border px-4 text-[15px] font-medium text-secondary-gray',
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
                                'relative flex h-[47px] w-full items-center justify-between gap-2 rounded-lg border px-4 text-[15px] font-medium text-secondary-gray',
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
                <p class="space-y-1 text-sm text-red-600 dark:text-red-400">Silahkan isi bidang yang masih kosong</p>
            @endif
        </div>

        @if ($isScaleNameIsSame)
            <p class="text-sm text-solid-red">*Terdapat Skala yang sama, silahkan isi dengan Skala yang berbeda.</p>
        @endif
    </div>
    <hr />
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
