<div class="flex flex-col gap-5">
    <div class="flex w-[175px] flex-col gap-2" x-data="{ isDropdownOpen: false }">
        <p class="text-[14px] font-semibold">{{ __('Level Soal') }}</p>

        <livewire:components.selectbox
            :data_source="$questionLevel"
            :selected_option="$selected_question_level->name"
        />
        @if ($showLevelValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">{{ __('Silahkan isi') }}</p>
        @endif
    </div>

    <div class="flex w-full flex-col gap-2">
        <p class="text-[14px] font-semibold">{{ __('Konten Soal') }}</p>
        <x-tiptap-editor wire:model="content"></x-tiptap-editor>
        @if ($showContentValidationMessage)
            <p class="space-y-1 text-sm text-red-600 dark:text-red-400">{{ __('Silahkan isi') }}</p>
        @endif
    </div>

    <div class="w-full flex-col">
        <p class="mb-[10px] text-[14px] font-semibold">{{ __('Kunci Jawaban') }}</p>

        @foreach ($inputs as $index => $input)
            <div class="mb-2 flex items-center space-x-2" wire:key="input-{{ $input->id }}">
                <input
                    type="text"
                    id="inputs.{{ $index }}"
                    wire:model.defer="inputs.{{ $index }}.text"
                    class="w-full flex-1 rounded-lg border border-gray-300 text-sm font-medium text-gray-600"
                />

                @if ($index === count($inputs) - 1)
                    <x-buttons.primary-button wire:click="addInput" class="border-none bg-blue-ui bg-transparent">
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
                {{ __('Silahkan isi jawaban yang masih kosong') }}
            </p>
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

@script
    <script>
        Livewire.on('content changed', () => {
            Livewire.dispatch('content already changed');
        });
    </script>
@endscript
