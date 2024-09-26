<section class="flex w-full flex-nowrap gap-0 overflow-auto">
    <article class="w-full pl-12 pr-24 pt-44">
        <h5
            class="w-fit rounded-full border border-badge-blue px-3.5 py-2.5 text-xs text-badge-blue"
        >
            Induction
        </h5>
        <br />
        <div class="ml-10 mt-[42px] h-[375px] w-full">
            <div
                class="h-full max-w-[375px] bg-contain bg-top bg-no-repeat"
                style="
                    background-image: url('{{ $this->questionsLists[$this->questionAt - 1]->description }}');
                "
            >
                {{--
                    <img
                    /images/quantitative/quantitative-choice.png
                    src="/images/inductions/1/soal.png"
                    alt=""
                    class="h-full max-w-[375px]"
                    />
                --}}
            </div>
        </div>
    </article>
    <article class="mb-[100px] h-fit w-full pb-10 pl-24 pr-32 pt-44">
        <h6 class="mt-14 text-base font-semibold" wire:click="debug">
            Penyelesaian
        </h6>
        <br />
        <p class="select-none font-[400] text-[#1F2937]">
            {{ $this->questionsParagraph }}
        </p>
        <div class="mx-auto mt-[48px] flex h-fit w-[300px] flex-wrap gap-5">
            @foreach ($this->questionsLists[$this->questionAt - 1]->choices as $choice)
                <label
                    for="test{{ $choice->id }}"
                    class="flex h-[130px] w-[130px] cursor-pointer select-none items-center justify-center overflow-hidden rounded-2xl bg-white shadow-lg has-[:checked]:border has-[:checked]:border-[#3F79C5] has-[:checked]:bg-[#E6F1FF]"
                >
                    <input
                        type="radio"
                        name="test"
                        id="test{{ $choice->id }}"
                        value="{{ $choice->id }}"
                        wire:model="selectedAnswer"
                        class="hidden"
                    />
                    <img
                        src="{{ $choice->image_url }}"
                        class="h-1/2 w-1/2 object-contain object-center mix-blend-multiply"
                        alt=""
                    />
                </label>
            @endforeach
        </div>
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
                wire:click="submit"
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
