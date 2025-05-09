<div class="flex w-full items-center justify-center pt-24">
    <div class="flex w-full flex-col items-center px-20">
        <blockquote class="w-full flex-1 text-gray-800">
            <br />
            <div id="instruction" class="space-y-5"></div>
            <div class="hidden">
                {{ $this->question->description }}
            </div>
        </blockquote>

        <div class="flex gap-10">
            <div class="my-auto max-w-[45%] flex-1">
                {!! $this->question->choices->items[0]->text !!}
            </div>

            @if ($this->question->type === 'Skala Likert')
                <div class="flex flex-1 flex-col gap-1">
                    <div class="flex w-full flex-col text-[15px]">
                        <div class="flex w-full justify-end">
                            <div class="flex flex-1 gap-4 rounded-xl bg-[#0369A1] px-5 py-1 text-white">
                                @if ($this->question->settings->scale_on_row)
                                    @foreach ($this->question->settings->scale_description as $key => $scale)
                                        <div class="flex flex-1 items-center justify-center">{{ $key }}</div>
                                    @endforeach
                                @endif

                                @if ($this->question->settings->scale_on_table)
                                    @foreach ($this->question->settings->scale_description as $key => $scale)
                                        <div class="flex flex-1 items-center justify-center">{{ $scale->name }}</div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        @if ($this->question->settings->scale_on_row)
                            <div class="flex w-full justify-end">
                                <div class="flex max-w-[60%] flex-1 gap-4">
                                    @foreach ($this->question->settings->scale_description as $key => $scale)
                                        <div class="flex-1 items-center justify-center text-secondary-gray">
                                            @if ($loop->first || $loop->last)
                                                {{ $scale->name }}
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="mb-2 flex w-full rounded-xl border">
                        <div class="flex w-full bg-[#EDF6FF] px-4 py-[10px]">
                            <div class="flex w-full flex-1 justify-between">
                                @foreach ($this->question->settings->scale_description as $index => $scale)
                                    <div
                                        class="flex flex-1 items-center justify-center"
                                        wire:key="{{ $currentQuestionId . '-' . $index }}"
                                    >
                                        <input
                                            type="radio"
                                            class="h-6 w-6 cursor-pointer"
                                            id="scale-{{ $index }}"
                                            name="like[{{ $currentQuestionId }}]"
                                            value="{{ $index }}"
                                            wire:model.live="like"
                                        />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if ($this->question->type === 'Most-Least')
                <div
                    class="flex flex-1 items-center justify-center"
                    wire:key="{{ $currentQuestionId . '-' . $index }}"
                >
                    <input
                        type="radio"
                        class="h-6 w-6 cursor-pointer"
                        id="most-{{ $index }}"
                        name="most_least[{{ $currentQuestionId }}]"
                        value="0"
                        wire:model.live="most_least"
                    />

                    <input
                        type="radio"
                        class="h-6 w-6 cursor-pointer"
                        id="least-{{ $index }}"
                        name="most_least[{{ $currentQuestionId }}]"
                        value="1"
                        wire:model.live="most_least"
                    />
                </div>
            @endif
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
                :disabled="!$this->allInputsFilled"
            >
                {{ $this->questionAt === $this->totalQuestions ? 'Submit' : 'Selanjutnya' }}
            </x-buttons.primary-button>
        </div>

        <div
            wire:show="isModalOpen"
            wire:cloak
            class="fixed bottom-0 left-0 right-0 top-0 z-40 flex h-screen w-full items-center justify-center bg-black/40 backdrop-blur-md"
        >
            <div
                class="rouded-xl flex w-1/3 flex-col gap-2 rounded-xl bg-white px-[50px] py-10 text-center"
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
</div>
