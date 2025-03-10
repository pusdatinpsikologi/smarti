<section class="flex w-full flex-nowrap gap-0">
    <div class="m-auto w-full">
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
        class="fixed bottom-0 z-20 flex h-[100px] w-full flex-wrap items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
    >
        <button
            class="rounded-lg bg-soft-blue px-[16px] py-[14px] text-[15px] font-semibold disabled:cursor-not-allowed disabled:bg-gray-200"
            wire:click="moveToPreviousQuestion"
            {{ $this->questionAt === 1 || $this->is_back_to_previous_question ? 'disabled' : '' }}
        >
            Sebelumnya
        </button>
        <fieldset class="text-center">
            <p class="mb-[10px] text-sm font-semibold">Total soal {{ $this->totalQuestions ?? '' }}</p>

            <livewire:components.selectbox-questions :questions="$questionList" :question-at="$questionAt" />
        </fieldset>

        <x-buttons.primary-button
            type="button"
            wire:loading.attr="disabled"
            class="rounded-lg bg-blue-ui px-4 py-[14px] text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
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
                class="rouded-xl spx-[50px] flex w-1/2 flex-col gap-2 rounded-xl bg-white py-10 text-center"
                onclick="event.stopPropagation()"
            >
                <p class="font-quicksand text-2xl font-bold">
                    {{ __('Waktu pengerjaan :subtesName telah habis', ['subtesName' => $subtestName]) }}
                </p>
                <p>{{ __('Jawaban Anda telah tersimpan secara otomatis. Harap lanjutkan tahap Tes berikutnya') }}</p>
                <p id="waiting-text">
                    {{ __('Tunggu Sebentar') }}
                </p>
            </div>
        </div>
    </div>
</section>

@script
    <script>
        Livewire.on('redirect to next subtest', () => {
            let counter = 5;
            waitingText = document.getElementById('waiting-text');

            const redirectionInterval = setInterval(() => {
                waitingText.textContent = `Tunggu Sebentar ${counter--}`;
                if (counter === 0) {
                    clearInterval(redirectionInterval);
                    $wire.submit();
                }
            }, 1000);
        });
    </script>
@endscript
