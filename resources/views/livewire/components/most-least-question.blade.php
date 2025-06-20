<div class="flex w-full flex-col gap-4">
    <x-toast-success />

    <div class="w-80">
        <x-forms.input-label :value="__('Pilih Kategori untuk Kode Item')" class="mb-2" />
        <livewire:components.selectbox
            :data_source="$categories"
            :selected_option="$selected_category->name"
            id="category"
        />
    </div>

    <div class="w-80" wire:show="show_custom_models" wire:cloak>
        <x-forms.input-label :value="__('Kelompokan Item')" class="mb-1" />
        <livewire:components.selectbox
            :data_source="$item_group"
            :selected_option="$selected_item_group->name"
            id="item_group"
        />
    </div>

    <div wire:show="show_items_table" wire:cloak>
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

    <div class="flex w-full flex-col gap-2" wire:show="show_items_table" wire:cloak>
        @if ($this->selected_item_group->name !== 'Tanpa Dimensi dan Skala')
            <div class="pr-12 text-right">
                <span
                    class="transition-300 cursor-pointer text-sm text-blue-ui hover:font-semibold"
                    wire:click="openScaleDimensionModal"
                >
                    @if ($this->selected_category->name === 'Tanpa Kategori')
                        @if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala')
                            {{ __('Daftar Dimensi dan Skala') }}
                        @elseif ($this->selected_item_group->name === 'Berdasarkan Dimensi')
                            {{ __('Daftar Dimensi') }}
                        @elseif ($this->selected_item_group->name === 'Berdasarkan Skala')
                            {{ __('Daftar Skala') }}
                        @endif
                    @endif
                </span>
            </div>
        @endif

        @foreach ($inputs as $index => $input)
            <div class="flex gap-2">
                <div
                    class="mb-2 flex flex-1 flex-col gap-4 rounded-lg border border-light-blue bg-[#D9ECFB] p-[30px]"
                    wire:key="{{ $index }}"
                >
                    <div class="flex gap-4">
                        @if ($this->show_dimensions)
                            <div class="flex-1">
                                <span class="text-sm">{{ __('Dimensi') }}</span>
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
                        @endif

                        @if ($this->show_scales)
                            <div class="flex-1">
                                <span class="text-sm">{{ __('Skala') }}</span>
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
                        @endif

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

        <p class="space-y-1 text-sm text-red-600 dark:text-red-400" wire:show="showTextValidationMessage" wire:cloak>
            {{ __('Silahkan isi bidang yang masih kosong') }}
        </p>
    </div>

    <p class="space-y-1 text-sm text-red-600 dark:text-red-400" wire:show="isScaleNameIsSame" wire:cloak>
        {{ __('Terdapat Skala yang sama, silahkan isi dengan Skala yang berbeda') }}
    </p>

    <div wire:show="show_items_table" class="mt-2" wire:cloak>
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

        <p
            class="space-y-1 text-sm text-red-600 dark:text-red-400"
            wire:show="showQuestionValidationMessage"
            wire:cloak
        >
            {{ __('Silahkan isi Pernyataan Most dan Least') }}
        </p>
    </div>

    <div wire:show="show_items_table" class="mt-10 text-center" wire:cloak>
        <span
            wire:click="showPreview"
            class="transition-300 cursor-pointer font-semibold text-blue-ui hover:font-bold hover:text-slightly-dark-blue-ui"
        >
            {{ $this->show_question_preview ? __('Pratinjau Ulang Soal') : __('Pratinjau Soal') }}
        </span>
    </div>

    <div class="space-y-5 rounded-lg border border-light-blue p-5" wire:show="show_question_preview" wire:cloak>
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

    <div class="flex gap-2" wire:show="show_items_table" wire:cloak>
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
            wire:click="backToPreviousPage"
        >
            {{ __('Batal') }}
        </x-buttons.primary-button>
    </div>

    {{-- ================= DIMENSION && SCALE MODAL ================= --}}
    @if ($this->showScaleDimensionModal)
        <div class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center bg-black/40">
            <div
                class="thin-scrollbar flex h-[70%] w-[70%] flex-col gap-8 overflow-y-auto rounded-[20px] bg-soft-blue-ui px-8 pt-2"
            >
                <div class="relative">
                    <div class="transition-300 absolute right-0 cursor-pointer rounded-full p-2 hover:bg-gray-200">
                        <x-icon-x class="h-5 w-5" wire:click="closeScaleDimensionModal" />
                    </div>
                </div>
                <div class="flex w-full items-end justify-center">
                    <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
                </div>

                <div class="flex flex-col gap-4 px-8">
                    <div class="flex justify-end">
                        <x-buttons.primary-button
                            class="transition-300 shrink-0 rounded-lg bg-blue-ui px-4 py-2 text-sm font-medium text-white hover:bg-slightly-dark-blue-ui"
                            wire:click="redirectToOperationModal"
                        >
                            {{ $this->tabSelected === 'dimensions' ? __('Tambah Dimensi') : __('Tambah Skala') }}
                        </x-buttons.primary-button>
                    </div>

                    @if ($this->tabSelected === 'dimensions' && ($this->selected_item_group->name === 'Berdasarkan Dimensi' || $this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala'))
                        <div class="flex h-full flex-col gap-[15px]">
                            @foreach ($this->all_dimension as $index => $dimension)
                                <div
                                    class="h-fit w-full rounded-xl border"
                                    wire:key="{{ $dimension->id }}"
                                    x-data="{ isCollapsed: false }"
                                >
                                    <div
                                        class="flex h-[74px] w-full overflow-hidden rounded-xl border bg-white shadow-sm"
                                    >
                                        <div
                                            class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#FFD503]"
                                        >
                                            <x-icon-puzzle class="h-6 w-6" />
                                        </div>
                                        <div
                                            class="flex h-full w-full items-center justify-between p-5 hover:bg-[#FFFEF7]"
                                        >
                                            <div class="flex gap-3">
                                                <p class="flex-1 text-sm font-semibold text-[#1F2937]">
                                                    {{ $dimension->name }}
                                                </p>
                                                <x-icon-pencil-line
                                                    class="my-auto h-5 w-5 cursor-pointer text-[#1F2937]"
                                                    wire:click="openEditDimensionModal('{{ $dimension->id }}')"
                                                />
                                            </div>

                                            @if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala')
                                                <div class="flex items-center">
                                                    <x-icon-list-line class="mr-2" />
                                                    <p class="mr-10 text-sm">
                                                        {{ $dimension->total_scales }} {{ __('Skala') }}
                                                    </p>
                                                    <div
                                                        x-on:click="isCollapsed = ! isCollapsed"
                                                        class="transition-transform duration-500 ease-in-out"
                                                        :class="isCollapsed ?'rotate-90 ' : 'rotate-0'"
                                                    >
                                                        <x-icon-chevron-right
                                                            height="17"
                                                            class="h-[35px] w-[35px] cursor-pointer text-[#1F2937]"
                                                        />
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    @if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala')
                                        <div
                                            class="max-h-[500px] w-full rounded-xl bg-white p-[30px]"
                                            x-show="isCollapsed"
                                            wire:key="{{ $dimension->id }}"
                                        >
                                            <div
                                                class="h-fit w-full rounded-xl border border-light-blue bg-[#D9ECFB] p-8"
                                            >
                                                @if (count($dimension->scales) > 0)
                                                    @foreach ($dimension->scales as $scale)
                                                        <div
                                                            class="flex h-[46px] w-full items-center gap-x-5"
                                                            wire:key="{{ $scale->id }}"
                                                        >
                                                            <div class="relative flex h-full flex-1 items-center">
                                                                <p class="text-sm font-medium text-secondary-gray">
                                                                    {{ $scale->name }}
                                                                </p>
                                                                <div
                                                                    class="absolute bottom-0 h-[1px] w-full bg-light-blue"
                                                                ></div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif

                                                @if (count($dimension->scales) === 0)
                                                    <p class="text-center text-sm font-medium text-secondary-gray">
                                                        {{ __('Tidak ada Skala') }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if ($this->tabSelected === 'scales' && ($this->selected_item_group->name === 'Berdasarkan Skala' || $this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala'))
                        <div class="flex h-full flex-col gap-[15px]">
                            @foreach ($this->all_scale as $index => $scale)
                                <div
                                    class="h-fit w-full rounded-xl border"
                                    wire:key="{{ $scale->id }}"
                                    x-data="{ isCollapsed: false }"
                                >
                                    <div
                                        class="flex h-[74px] w-full overflow-hidden rounded-xl border bg-white shadow-sm"
                                    >
                                        <div
                                            class="flex h-full w-[62px] shrink-0 items-center justify-center bg-[#FFD503]"
                                        >
                                            <x-icon-puzzle class="h-6 w-6" />
                                        </div>
                                        <div
                                            class="flex h-full w-full items-center justify-between p-5 hover:bg-[#FFFEF7]"
                                        >
                                            <div class="flex gap-3">
                                                <p class="flex-1 text-sm font-semibold text-[#1F2937]">
                                                    {{ $scale->name }}
                                                </p>
                                                <x-icon-pencil-line
                                                    class="my-auto h-5 w-5 cursor-pointer text-[#1F2937]"
                                                    wire:click="openEditScaleModal('{{ $scale->id }}')"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- ================= DIMENSION MODAL ================= --}}
    <div
        wire:show="showDimensionModal"
        wire:cloak
        class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center bg-black/40"
    >
        <div class="w-full max-w-lg space-y-8 rounded-[20px] bg-white px-10 pb-4 pt-10 shadow">
            <div class="flex-1">
                <x-forms.input-label for="dimension_name" :value="__('Nama Dimensi')" class="font-semibold" />
                <x-forms.text-input
                    id="dimension_name"
                    class="mt-1 w-full"
                    type="text"
                    name="dimension_name"
                    autocomplete="off"
                    wire:model.live="dimension_name"
                />
                <x-forms.input-error class="mt-2" :messages="$errors->get('dimension_name')" />
            </div>

            @if ($this->selected_item_group->name === 'Berdasarkan Dimensi dan Skala')
                <div class="flex flex-1 flex-col gap-y-1">
                    <x-forms.input-label :value="__('Daftar Skala (Opsional)')" class="font-semibold" />
                    <div class="h-fit w-full rounded-xl border border-light-blue bg-[#D9ECFB] px-[30px] pt-[15px]">
                        @foreach ($this->scale_options as $index => $scale)
                            <div class="flex h-[46px] w-full items-center gap-x-5" wire:key="{{ $scale->id }}">
                                <div class="relative flex h-full flex-1 items-center">
                                    <p class="text-[15px] text-sm font-medium text-secondary-gray">
                                        {{ $scale->name }}
                                    </p>
                                    <div class="absolute bottom-0 h-[1px] w-full bg-light-blue"></div>
                                </div>
                                <div
                                    class="cursor-pointer rounded-full border-solid-red p-2 hover:border hover:bg-soft-red"
                                    wire:click="removeScaleOption({{ $index }})"
                                >
                                    <x-icon-trash-2 class="text-solid-red" />
                                </div>
                            </div>
                        @endforeach

                        <div class="mb-[30px] mt-[15px] flex h-[46px] w-full items-center gap-x-5">
                            <div class="flex-1" x-data="{ isDropdownOpen: false }">
                                <livewire:components.selectbox
                                    :data_source="$list_of_scale"
                                    :selected_option="$selected_scale_option->name"
                                />
                            </div>
                            <x-icon-plus
                                class="{{ $this->selected_scale_option->name === 'Pilih' ? 'cursor-not-allowed' : 'cursor-pointer' }} h-5 w-5 text-[#14B8A6]"
                                wire:click="addScaleOption"
                            />
                        </div>
                    </div>
                </div>
            @endif

            <div class="space-y-3">
                <x-buttons.primary-button
                    type="button"
                    class="transition-300 w-full rounded-lg bg-blue-ui py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    wire:click="saveDimension"
                >
                    {{ __('Simpan') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit w-full border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancelAddDimension"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>

    {{-- ================= SCALE MODAL ================= --}}
    <div
        wire:show="showScaleModal"
        wire:cloak
        class="fixed left-0 top-0 z-20 flex h-screen w-screen items-center justify-center bg-black/40"
    >
        <div class="w-full max-w-lg space-y-8 rounded-[20px] bg-white px-10 pb-4 pt-10 shadow">
            <div class="flex-1">
                <x-forms.input-label for="scale_code" :value="__('Kode Skala')" class="font-semibold" />
                <x-forms.text-input
                    id="scale_code"
                    class="mt-1 w-full"
                    type="text"
                    name="scale_code"
                    autocomplete="off"
                    wire:model.live="scale_code"
                    oninput="this.value = this.value.toUpperCase()"
                />
                <x-forms.input-error class="mt-2" :messages="$errors->get('scale_code')" />
            </div>

            <div class="flex-1">
                <x-forms.input-label for="scale_name" :value="__('Nama Skala')" class="font-semibold" />
                <x-forms.text-input
                    id="scale_name"
                    class="mt-1 w-full"
                    type="text"
                    name="scale_name"
                    autocomplete="off"
                    wire:model.live="scale_name"
                />
                <x-forms.input-error class="mt-2" :messages="$errors->get('scale_name')" />
            </div>

            <div class="flex-1">
                <x-forms.input-label
                    for="scale_definition"
                    :value="__('Definisi Skala (Opsional)')"
                    class="font-semibold"
                />
                <x-forms.text-area
                    id="scale_definition"
                    class="mt-1 w-full"
                    type="text"
                    placeholder=""
                    name="scale_definition"
                    autocomplete="off"
                    wire:model.live="scale_definition"
                />
            </div>

            <div class="space-y-3">
                <x-buttons.primary-button
                    type="button"
                    class="transition-300 w-full rounded-lg bg-blue-ui py-3 text-sm font-semibold text-white hover:bg-slightly-dark-blue-ui"
                    wire:click="saveScale"
                >
                    {{ __('Simpan') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    type="button"
                    class="transition-300 h-fit w-full border-none px-4 py-3 text-sm font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="cancelAddScale"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>
</div>
