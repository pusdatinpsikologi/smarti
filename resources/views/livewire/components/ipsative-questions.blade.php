<div class="flex w-full items-center justify-center pt-24">
    <div class="flex w-full flex-col items-center px-36">
        <blockquote class="w-full flex-1 text-gray-800">
            <br />
            <div id="instruction" class="space-y-5"></div>
            <div class="hidden">
                {{ $this->question->description }}
            </div>
        </blockquote>
        <menu
            x-data="{
                isLiked: false,
                isDisliked: false,
            }"
            class="w-[900px] max-w-[900px] space-y-5"
        >
            <h6 class="w-full text-right">
                <span class="inline-block w-1/5 text-center">Disukai</span>
                <span class="inline-block w-1/5 text-center">Tidak Disukai</span>
            </h6>

            @foreach ($this->question->choices->items as $key => $choice)
                <li class="grid select-none grid-cols-5 divide-x overflow-hidden rounded-xl border text-gray-800">
                    <p class="col-span-3 px-5 py-2.5">
                        {{ $choice->text }}
                    </p>

                    <label
                        for="__{{ $choice->id }}"
                        class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:disabled]:cursor-not-allowed has-[:checked]:bg-blue-100 has-[:disabled]:opacity-50"
                    >
                        <input
                            id="__{{ $choice->id }}"
                            wire:model.live="mostLikeOption"
                            name="like"
                            type="radio"
                            x-on:change="isLiked = '{{ $choice->id }}'"
                            x-bind:disabled="isDisliked === '{{ $choice->id }}'"
                            value="{{ $choice->item_code }}"
                            class="cursor-pointer"
                        />
                    </label>
                    <label
                        for="{{ $choice->id }}__"
                        class="col-span-1 grid cursor-pointer place-items-center bg-white has-[:disabled]:cursor-not-allowed has-[:checked]:bg-red-100 has-[:disabled]:opacity-50"
                    >
                        <input
                            id="{{ $choice->id }}__"
                            wire:model.live="leastLikeOption"
                            name="dislike"
                            type="radio"
                            x-on:change="isDisliked = '{{ $choice->id }}'"
                            x-bind:disabled="isLiked === '{{ $choice->id }}'"
                            value="{{ $choice->item_code }}"
                            class="cursor-pointer"
                        />
                    </label>
                </li>
            @endforeach
        </menu>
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
            :disabled="$this->allInputsFilled"
            wire:click="{{$this->questionAt === $this->totalQuestions ? 'submit' : 'moveToNextQuestion'}}"
        >
            {{ $this->questionAt === $this->totalQuestions ? 'Submit' : 'Selanjutnya' }}
        </x-buttons.primary-button>
    </div>

    <div x-data="{ isModalOpen: $wire.entangle('isModalOpen') }">
        <div
            x-show="isModalOpen"
            class="absolute bottom-0 left-0 right-0 top-0 z-40 flex h-screen w-full items-center justify-center bg-black/40 backdrop-blur-md"
        >
            <div
                class="rouded-xl flex w-1/2 flex-col gap-2 rounded-xl bg-white px-[50px] py-10 text-center"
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
