<div class="*:mb-5">
    <div class="flex w-[175px] flex-col" x-data="{ isDropdownOpen: false }">
        <p class="mb-[10px] text-[14px] font-semibold">Level Soal</p>

        <livewire:components.selectbox
            :data_source="$questionLevel"
            :selected_option="$selected_question_level->name"
        />
    </div>

    <div class="relative w-full">
        <p class="mb-[10px] text-[14px] font-semibold">Konten Soal</p>
        <x-tiptap-editor wire:model="content"></x-tiptap-editor>
    </div>

    <div class="flex w-full justify-between">
        <div class="">
            <p class="text-[14px] font-semibold">Pilihan Jawaban</p>
            <p class="text-xs text-secondary-gray">Jawaban benar dapat ditandai dengan memilih salah satu.</p>
        </div>
        <div class="flex items-center gap-x-5" x-data="{ isDropdownOpen: false }">
            <p class="text-[14px] font-semibold">Tipe</p>

            <livewire:components.selectbox :data_source="$choiceType" :selected_option="$selected_choice_type->name" />
        </div>
    </div>

    @if ($selected_choice_type->id === 0)
        <div class="flex items-center justify-center rounded-lg border-2 border-dotted border-[#ADDBFF] p-5">
            <span>Silahkan pilih Tipe Soal</span>
        </div>
    @endif

    @if ($selected_choice_type->id > 0)
        <div class="w-full">
            @foreach ($inputs as $index => $input)
                <div class="mb-2 flex items-center space-x-2" wire:key="input-{{ $input->id }}">
                    <input
                        type="checkbox"
                        wire:model.lazy="inputs.{{ $index }}.checked"
                        class="h-5 w-5 rounded accent-blue-ui"
                    />

                    <livewire:components.selectbox
                        wire:key="inputs-{{ $index }}"
                        :data_source="$questionLevel"
                        :selected_option="$selected_question_level->name"
                    />

                    <input
                        type="text"
                        wire:model.defer="inputs.{{ $index }}.text"
                        class="w-full flex-1 rounded-lg border border-gray-300 text-base font-medium text-gray-600"
                    />

                    @if ($index === count($inputs) - 1)
                        <x-buttons.primary-button wire:click="addInput" class="border-none bg-transparent">
                            <x-icon-plus class="h-[34px] w-[34px] text-gray-700" />
                        </x-buttons.primary-button>
                    @else
                        <x-buttons.primary-button
                            wire:click.prevent="removeInput({{ $index }})"
                            class="border-none bg-transparent"
                        >
                            <x-icon-minus-circle class="cursor-pointer text-[#EF4444]" />
                        </x-buttons.primary-button>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <x-buttons.primary-button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white" wire:click="save">
        Simpan Soal Baru
    </x-buttons.primary-button>

    <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-secondary-gray">Batal</button>
</div>
