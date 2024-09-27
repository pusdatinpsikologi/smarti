<div>
    <div class="flex h-full items-center justify-center">
        <div class="flex w-1/2 flex-col gap-y-5 px-14">
            <x-badge
                name="Reading Comprehension"
                class="w-fit px-3.5 py-2.5 text-xs"
            />

            <p class="h-[380px] w-full overflow-y-auto overflow-x-hidden">
                {{ $questionsParagraph }}
            </p>
        </div>

        <div class="mt-12 flex w-1/2 px-[70px]">
            <div class="flex h-[380px] w-full flex-col gap-y-5 overflow-y-auto">
                <p>
                    {{ $questionsLists[$this->questionAt - 1]->description ?? '' }}
                </p>
                @foreach ($questionsLists[$this->questionAt - 1]->choices as $item)
                    <label
                        for="{{ $item->id }}"
                        class="group flex w-full shrink-0 select-none items-center gap-x-[20px] rounded-lg border px-3 py-[10px] transition-all duration-100 has-[:checked]:bg-[#C7E7FF]"
                    >
                        <div
                            class="grid h-4 min-h-4 w-4 min-w-4 place-items-center rounded border bg-white group-has-[:checked]:border-badge-blue group-has-[:checked]:bg-badge-blue"
                        >
                            <x-icon-check class="h-full w-full text-white" />
                        </div>

                        <input
                            type="radio"
                            name="{{ $item->id }}"
                            id="{{ $item->id }}"
                            wire:model="selectedAnswer"
                            value="{{ substr($item->text, 0, 1) }}"
                            class="hidden"
                            {{ $this->selectedAnswer == substr($item->text, 0, 1) ? 'checked' : '' }}
                        />

                        {{ $item->text }}
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <div
        class="fixed bottom-0 z-50 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
    >
        <button
            class="has-[:disabled]: rounded-lg bg-gray-200 px-[16px] py-[14px] text-[15px] font-semibold"
            wire:click="moveToPreviousQuestion"
        >
            Sebelumnya
        </button>
        <fieldset class="text-center">
            <p class="mb-[10px] text-sm font-semibold">
                Total soal {{ $this->totalQuestions ?? '' }}
            </p>

            <livewire:components.selectbox-questions
                :questions="$questionsLists"
                :question-at="$questionAt"
            />
        </fieldset>

        @if ($this->questionAt === $this->totalQuestions)
            <x-primary-button
                type="button"
                wire:click="submit"
                class="rounded-lg px-4 py-[14px] text-[15px] font-semibold text-white"
            >
                Submit
            </x-primary-button>
        @else
            <button
                class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white"
                wire:click="moveToNextQuestion"
            >
                Selanjutnya
            </button>
        @endif
    </div>
</div>
