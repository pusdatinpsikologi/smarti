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

    <div class="flex-cl w-full">
        <p class="mb-[10px] text-[14px] font-semibold">Kunci Jawaban</p>

        @foreach ($inputs as $index => $input)
            <div class="mb-2 flex items-center space-x-2" wire:key="input-{{ $input->id }}">
                <input
                    type="text"
                    wire:model.defer="inputs.{{ $index }}.text"
                    placeholder="{{ __('Deskripsikan Jawaban') }}"
                    class="w-full flex-1 rounded-lg border border-gray-300 text-base font-medium text-gray-600"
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
                        <x-icon-minus-circle class="text-medium-red cursor-pointer" />
                    </x-buttons.primary-button>
                @endif
            </div>
        @endforeach

        {{--
            <div class="flex w-full items-center gap-x-[26px]">
            <label
            for="lock_questions"
            class="transition-300 relative flex h-[28px] w-[50px] cursor-pointer items-center rounded-3xl bg-medium-gray p-[4px] has-[:checked]:bg-[#2563EB]"
            >
            <label
            for="lock_questions"
            class="transition-300 h-[100%] w-1/2 cursor-pointer rounded-full bg-white shadow-md has-[:checked]:translate-x-full"
            >
            <input
            type="checkbox"
            class="hidden"
            name="lock_questions"
            id="lock_questions"
            wire:model.live="isLockAnswer"
            />
            </label>
            </label>
            <input
            type="text"
            name="essay-answer"
            placeholder="Deskripsikan Jawaban"
            wire:model="answer"
            {{ $this->isLockAnswer ? '' : 'disabled' }}
            class="{{ $this->isLockAnswer ? 'text-secondary-gray' : 'bg-[#F8FAFC] text-medium-grey shadow-sm backdrop-blur-lg' }} mr-5 w-full flex-1 rounded-lg border border-soft-grey text-[15px] font-medium"
            />
            </div>
        --}}
        <x-forms.input-error :messages="$errors->get('answer')" class="mt-2" />
    </div>
    <hr />
    <button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white" wire:click="save">
        Simpan Soal Baru
    </button>
    <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-secondary-gray">Batal</button>
</div>
