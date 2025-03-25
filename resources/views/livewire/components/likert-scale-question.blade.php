<div class="flex flex-col gap-5">
    <div class="w-[450px]">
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

    <div class="flex w-28 flex-col gap-2" x-data="{ isDropdownOpen: false }" wire:show="show_level">
        <p class="text-[14px] font-semibold">{{ __('Tingkat') }}</p>
        <livewire:components.selectbox :data_source="$level" :selected_option="$selected_level->name" />
        @if ($showLevelValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">
                {{ __('Silahkan isi') }}
            </p>
        @endif
    </div>

    <div class="flex flex-wrap gap-x-4 gap-y-6" wire:show="show_level_inputs">
        @for ($index = 1; $index <= $this->selected_level->id; $index++)
            <div class="flex w-[40%] flex-col gap-2">
                <x-forms.input-label
                    for="level.{{ $index }}"
                    :value="__('Pernyataan Tingkat '.($index))"
                    class="font-semibold"
                />
                <x-forms.text-input
                    type="text"
                    id="level.{{ $index }}"
                    name="level.{{ $index }}"
                    wire:model="levels.{{ $index }}.name"
                />
                <span class="space-y-1 text-sm text-red-600 dark:text-red-400">
                    @error('levels.' . $index . '.name')
                        {{ __('Silahkan isi') }}
                    @enderror
                </span>
            </div>
        @endfor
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

    <div class="flex flex-col gap-1" wire:show="show_items_table">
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
                    disabled="{{ $selected_level->id === '' || $selected_minimum_scale->id === '' || $selected_minimum_scale->id === '10' ? 'disabled' : '' }}"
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
        <hr class="my-2" />
    </div>

    <div wire:show="show_scale_description" class="flex gap-2">
        <x-buttons.primary-button
            wire:click="showExistingScaleInputs"
            class="transition-300 flex h-fit w-fit items-center gap-x-[10px] rounded-lg border border-blue-ui bg-blue-ui bg-transparent px-3 py-3 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
        >
            {{ __('Pilih Skala Yang Tersedia') }}
        </x-buttons.primary-button>

        <x-buttons.primary-button
            wire:click="showNewScaleInputs"
            class="transition-300 h-fit w-fit rounded-lg border bg-blue-ui px-3 py-3 text-[15px] font-medium text-white hover:bg-slightly-dark-blue-ui"
        >
            {{ __('Buat Skala Baru') }}
        </x-buttons.primary-button>
    </div>

    <div class="flex flex-col flex-wrap gap-y-2" wire:show="show_scale_inputs">
        <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Deskripsikan Skala') }}</p>

        <div class="flex flex-col gap-4 rounded-2xl border border-light-blue bg-[#D9ECFB] p-4">
            @for ($index = $this->selected_minimum_scale->id; $index <= $this->getScaleAmount(); $index++)
                <div class="flex w-2/6 gap-4">
                    <div class="my-auto">
                        <span class="text-secondary-gray">{{ $index }}</span>
                    </div>

                    <div class="flex flex-col gap-2">
                        <x-forms.text-input
                            type="text"
                            id="scale_description.{{ $index }}"
                            name="scale_description.{{ $index }}"
                            wire:model="scale_descriptions.{{ $index }}.name"
                        />
                        <span class="text-sm text-red-600 dark:text-red-400">
                            @error('scale_descriptions.' . $index . '.name')
                                {{ __('Silahkan isi') }}
                            @enderror
                        </span>
                    </div>
                </div>
            @endfor
        </div>

        <hr class="my-2" />

        <div class="mt-5 flex gap-4">
            <label
                for="scale_on_table"
                class="transition-300 {{ $this->scale_on_row ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
            >
                <label
                    for="scale_on_table"
                    class="transition-300 {{ $this->scale_on_row ? 'cursor-not-allowed' : 'cursor-pointer' }} h-[100%] w-1/2 rounded-full bg-white has-[:checked]:translate-x-full"
                >
                    <input
                        type="checkbox"
                        class="hidden"
                        name="scale_on_table"
                        id="scale_on_table"
                        wire:model.live="scale_on_table"
                        {{ $this->scale_on_row ? 'disabled' : '' }}
                    />
                </label>
            </label>
            <div class="my-auto">
                <span class="text-sm">
                    {{ __('Jadikan deskripsi skala sebagai informasi skala pada tabel pengerjaan soal') }}
                </span>
            </div>
        </div>
        <div class="flex gap-4">
            <label
                for="scale_on_row"
                class="transition-300 {{ $this->scale_on_table ? 'cursor-not-allowed' : 'cursor-pointer' }} relative flex h-[28px] w-[50px] items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
            >
                <label
                    for="scale_on_row"
                    class="transition-300 {{ $this->scale_on_table ? 'cursor-not-allowed' : 'cursor-pointer' }} h-[100%] w-1/2 rounded-full bg-white has-[:checked]:translate-x-full"
                >
                    <input
                        type="checkbox"
                        class="hidden"
                        name="scale_on_row"
                        id="scale_on_row"
                        wire:model.live="scale_on_row"
                        {{ $this->scale_on_table ? 'disabled' : '' }}
                    />
                </label>
            </label>
            <div class="my-auto">
                <span class="text-sm">
                    {{ __('Tambahkan informasi deskripsi skala yaitu skala nilai terkecil dan skala nilai terbesar pada kedua sisi item soal') }}
                </span>
            </div>
        </div>

        <span
            class="space-y-1 text-sm text-red-600 dark:text-red-400"
            wire:show="showScaleDescriptionValidationMessage"
        >
            {{ __('Silahkan pilih salah satu opsi untuk menampilkan Deskripsi Skala') }}
        </span>
    </div>

    <div wire:show="show_scale_inputs" class="mt-10 text-center">
        <span
            wire:click="showPreview"
            class="transition-300 cursor-pointer font-semibold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
        >
            {{ $this->show_question_preview ? __('Pratinjau Ulang Soal') : __('Pratinjau Soal') }}
        </span>
    </div>

    <div class="mt-8 flex gap-2" wire:show="show_scale_inputs">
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

    <div
        wire:show="showModalScaleDescription"
        class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center bg-black/40"
    >
        <div
            class="{{ count($this->existing_scale_descriptions) <= 2 ? 'h-auto' : 'h-[70%]' }} flex w-[70%] flex-col rounded-xl bg-white px-[30px] py-[30px]"
            onclick="event.stopPropagation()"
        >
            <div class="mb-4 flex w-full items-center">
                <p class="font-quicksand text-2xl font-semibold text-[#1F2937]">{{ __('Skala Tersedia') }}</p>
            </div>

            <div class="thin-scrollbar flex w-full flex-1 flex-col gap-y-5 overflow-y-auto">
                @foreach ($this->existing_scale_descriptions as $index => $scale)
                    <div
                        class="flex max-h-fit min-h-[200px] w-full justify-between rounded-[20px] border p-5 hover:bg-soft-blue-ui"
                    >
                        <div>
                            <p class="font-quicksand text-[15px] font-semibold text-[#1F2937]">
                                {{ $scale->name }}
                            </p>
                            @foreach ($scale->items as $item)
                                <p class="text-sm">{{ $item->id }}. {{ $item->name }}</p>
                            @endforeach
                        </div>
                        <div class="my-auto">
                            <button
                                wire:click="selectExistingScale('{{ json_encode($scale->items) }}')"
                                class="transition-300 rounded-lg border border-blue-ui px-4 py-1 text-[15px] font-medium text-blue-ui hover:bg-blue-200"
                            >
                                {{ __('Pilih') }}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
