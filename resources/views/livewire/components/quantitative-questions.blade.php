<section class="flex w-full flex-nowrap gap-0">
    <div class="m-auto w-full">
        <div class="relative bottom-28 left-10">
            <x-badge name="Quantitative" class="w-fit px-3.5 py-2.5 text-xs" />
        </div>
        <img src="{{ $question->attachment }}" alt="Quantitative question image" class="m-auto w-3/4" />
    </div>

    <div class="m-auto w-full pl-20 pr-10">
        <h6 class="mt-14 text-base font-semibold">Penyelesaian</h6>
        <br />
        <p>
            {!! $question->description !!}
        </p>
        <div class="flex gap-4">
            <input
                type="text"
                name="answer"
                id="answer"
                onkeypress="return /[0-9]/i.test(event.key)"
                value="{{ is_array($selectedAnswer) ? implode('', $selectedAnswer) : $selectedAnswer }}"
                class="no-spinner mt-5 w-1/4 max-w-[25%] rounded-lg border-black/25"
                wire:model="selectedAnswer"
                autocomplete="off"
            />

            @if ($question->level === 'Hard')
                <input
                    type="text"
                    name="addition-answer"
                    id="addition-answer"
                    onkeypress="return /[0-9]/i.test(event.key)"
                    value="{{ is_array($additionAnswer) ? implode('', $additionAnswer) : $additionAnswer }}"
                    class="no-spinner mt-5 w-1/4 max-w-[25%] rounded-lg border-black/25"
                    wire:model="additionAnswer"
                    autocomplete="off"
                />
            @endif
        </div>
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
            <p class="mb-[10px] text-sm font-semibold">Total soal {{ $this->totalQuestions ?? '' }}</p>

            <livewire:components.selectbox-questions :questions="$questionList" :question-at="$questionAt" />
        </fieldset>

        <x-buttons.primary-button
            type="button"
            class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white"
            wire:click="{{$this->questionAt === $this->totalQuestions ? 'submit' : 'moveToNextQuestion'}}"
        >
            {{ $this->questionAt === $this->totalQuestions ? 'Submit' : 'Selanjutnya' }}
        </x-buttons.primary-button>
    </div>

    <div x-data="{ isModalOpen: $wire.entangle('isModalOpen') }">
        <div
            x-show="isModalOpen"
            class="absolute bottom-0 left-0 right-0 top-0 z-40 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-md"
        >
            <div
                class="rouded-xl flex flex-col items-center justify-center gap-5 rounded-xl bg-white px-[50px] py-10"
                onclick="event.stopPropagation()"
            >
                <p class="font-quicksand text-lg font-bold">
                    {{ __('Waktu sudah habis') }}
                </p>
                <x-buttons.primary-button
                    id="btn-fullscreen"
                    type="button"
                    :disabled="false"
                    wire:click="submit"
                    class="h-[46px] w-full rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                >
                    {{ __('Simpan Jawaban') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </div>
</section>
