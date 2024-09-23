<section class="flex w-full flex-nowrap gap-0">
    <article class="w-full py-44 pl-12 pr-24">
        <h5
            class="w-fit rounded-full border border-badge-blue px-3.5 py-2.5 text-xs text-badge-blue"
        >
            Quantitative
        </h5>
        <br />
        <div class="ml-10 mt-[42px] h-[375px] w-full">
            <div
                class="h-full w-full bg-contain bg-center bg-no-repeat"
                style="
                    background-image: url({{ $this->questionsLists[$this->questionAt - 1]->description }});
                "
            ></div>
        </div>
    </article>

    <article class="mb-10 w-full py-44 pl-24 pr-32">
        <h6 class="mt-14 text-base font-semibold">Penyelesaian</h6>
        <br />
        <p>
            {{ $this->questionsParagraph }}
        </p>
        <input
            type="number"
            name="answer"
            id="answer"
            class="mt-5 w-full rounded-lg border-black/25"
            wire:model="selectedAnswer"
        />
    </article>
    <div
        class="fixed bottom-0 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
    >
        <button
            class="has-[:disabled]: rounded-lg bg-gray-200 px-[16px] py-[14px] text-[15px] font-semibold"
            wire:click="previous"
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
                wire:click="calculateSubtestScore"
                class="rounded-lg px-4 py-[14px] text-[15px] font-semibold text-white"
            >
                Selesai
            </x-primary-button>
        @else
            <button
                class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white"
                wire:click="next"
            >
                Selanjutnya
            </button>
        @endif
    </div>
</section>
