<div>
    <div class="flex h-full items-center justify-center">
        <div class="flex w-1/2 flex-col gap-y-5 px-14">
            <div class="h-[500px] w-full overflow-y-auto overflow-x-hidden">
                <p class="text-center text-lg font-bold">{{ $question->literature_title }}</p>
                <div id="literature-content">{!! $question->literature_content !!}</div>
            </div>
        </div>

        <div class="mt-12 flex w-1/2 px-[70px]">
            <div class="flex h-[500px] w-full flex-col gap-y-5 overflow-y-auto">
                {!! $question->description ?? '' !!}

                @foreach ($question->choices->items as $key => $choice)
                    @php
                        $prefix = '';
                        if ($key === 0) {
                            $prefix = 'a.';
                        }
                        if ($key === 1) {
                            $prefix = 'b.';
                        }
                        if ($key === 2) {
                            $prefix = 'c.';
                        }
                        if ($key === 3) {
                            $prefix = 'd.';
                        }
                        if ($key === 4) {
                            $prefix = 'e.';
                        }
                    @endphp

                    <label
                        for="{{ $choice->id }}"
                        wire:key="{{ $choice->id }}"
                        class="group flex w-full shrink-0 select-none items-center gap-x-[20px] rounded-lg border px-3 py-[10px] transition-all duration-100 has-[:checked]:bg-[#C7E7FF]"
                    >
                        <div
                            class="grid h-4 min-h-4 w-4 min-w-4 place-items-center rounded border bg-white group-has-[:checked]:border-badge-blue group-has-[:checked]:bg-badge-blue"
                        >
                            <x-icon-check class="h-full w-full text-white" />
                        </div>

                        <input
                            type="radio"
                            name="{{ $choice->id }}"
                            id="{{ $choice->id }}"
                            wire:model.defer="selectedAnswer"
                            value="{{ $choice->text }}"
                            class="hidden"
                            {{ $this->selectedAnswer === $choice->text ? 'checked' : '' }}
                        />

                        {{ $prefix . ' ' . $choice->text }}
                    </label>
                @endforeach
            </div>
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

    <div
        wire:show="isModalOpen"
        wire:cloak
        class="fixed bottom-0 left-0 right-0 top-0 z-40 flex h-screen w-full items-center justify-center bg-black/40 backdrop-blur-md"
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

@script
    <script>
        Livewire.on('redirect to next subtest', () => {
            let counter = 5;
            waitingText = document.getElementById('waiting-text');

            const redirectionInterval = setInterval(() => {
                waitingText.textContent = `Tunggu Sebentar ${counter--}`;
                if (counter === 0) {
                    clearInterval(redirectionInterval);
                    $wire.$call('submit');
                }
            }, 1000);
        });
    </script>
@endscript
