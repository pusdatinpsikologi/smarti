<section class="flex w-full flex-nowrap gap-0">
    <div class="m-auto w-full">
        <div class="relative bottom-28 left-10">
            <x-badge name="Quantitative" class="w-fit px-3.5 py-2.5 text-xs" />
        </div>
        <img
            src="{{ $questionsLists[$this->questionAt - 1]->description }}"
            alt="Quantitative question image"
            class="m-auto w-3/4"
        />
    </div>

    <div class="m-auto w-full pl-20 pr-10">
        <h6 class="mt-14 text-base font-semibold">Penyelesaian</h6>
        <br />
        <p>
            {{ $this->questionInstruction }}
        </p>
        <input
            type="text"
            name="answer"
            id="answer"
            onkeypress="return /[0-9]/i.test(event.key)"
            class="no-spinner mt-5 w-full rounded-lg border-black/25"
            wire:model="selectedAnswer"
        />
    </div>
    <div
        class="fixed bottom-0 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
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
                Selesai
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
</section>
