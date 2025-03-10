<div class="flex w-full items-center justify-center pt-24">
    <div class="flex w-full flex-col items-center px-20">
        <blockquote class="w-full flex-1 text-gray-800">
            <br />
            <div id="instruction" class="space-y-5"></div>
            <div class="hidden">
                {{ $this->question->description }}
            </div>
        </blockquote>

        <div class="flex w-full flex-1 items-center justify-center gap-20">
            <div class="flex w-52 max-w-52 items-center justify-center">
                <div>
                    <h3 class="text-base font-semibold text-[#374151]">Ketentuan</h3>
                    <ol class="text-sm">
                        <li>1 = Sangat Tidak Suka/Yakin</li>
                        <li>2 = Tidak Suka / Yakin</li>
                        <li>3 = Agak Tidak Suka / Yakin</li>
                        <li>4 = Agak Suka / Yakin</li>
                        <li>5 = Suka / Yakin</li>
                        <li>6 = Sangat Suka / Yakin</li>
                    </ol>
                </div>
            </div>

            <div>
                <div class="mb-2 flex w-full select-none flex-col items-end text-[15px]">
                    @if (array_search('item_validasi1', array_column($this->question->choices->items, 'item_code')) !== false)
                        <div class="mb-2 flex w-full select-none flex-col items-end text-[15px]">
                            <div class="flex gap-x-[50px] pb-[13px] font-normal text-[#1F2937]">
                                <p class="text-black-ui">Khusus pernyataan ini, ikutilah instruksi di bawah ini</p>
                            </div>
                            <div class="flex w-[420px] max-w-[420px]">
                                <div
                                    class="flex w-[420px] max-w-[420px] gap-x-16 rounded-xl bg-[#0369A1] px-5 py-1 text-white"
                                >
                                    <p>1</p>
                                    <p>2</p>
                                    <p>3</p>
                                    <p>4</p>
                                    <p>5</p>
                                    <p>6</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (array_search('item_validasi1', array_column($this->question->choices->items, 'item_code')) === false)
                        <div class="mx-6 flex gap-x-[50px] pb-[13px] font-normal text-black-ui">
                            <p class="text-center">
                                Seberapa
                                <b class="text-[#0369A1]">Suka</b>
                                <br />
                                Anda dengan aktivitas ini
                            </p>
                            <p class="text-center">
                                Seberapa
                                <b class="text-secondary-green">Yakin</b>
                                <br />
                                Anda dengan aktivitas ini
                            </p>
                        </div>
                        <div class="flex font-[400] text-white">
                            <div class="flex gap-x-[25px] rounded-l-xl bg-[#0369A1] px-[25px] py-1">
                                <p>1</p>
                                <p>2</p>
                                <p>3</p>
                                <p>4</p>
                                <p>5</p>
                                <p>6</p>
                            </div>
                            <div class="flex gap-x-[25px] rounded-r-xl bg-secondary-green px-[25px] py-1">
                                <p>1</p>
                                <p>2</p>
                                <p>3</p>
                                <p>4</p>
                                <p>5</p>
                                <p>6</p>
                            </div>
                        </div>
                    @endif
                </div>

                @foreach ($this->question->choices->items as $key => $choice)
                    <div class="mb-2 flex overflow-hidden rounded-xl border">
                        <div
                            wire:key="choice-{{ $choice->id }}"
                            class="thin-scrollbar flex-1 select-none overflow-x-scroll whitespace-nowrap px-[20px] py-[10px] text-[14px]"
                        >
                            {{ $choice->text }}
                        </div>

                        @if (array_search('item_validasi1', array_column($this->question->choices->items, 'item_code')) !== false)
                            <div class="flex w-[420px] max-w-[420px]">
                                <label
                                    for="like.{{ $choice->id }}"
                                    class="flex h-full flex-1 items-center gap-x-14 border-x bg-[#EDF6FF] px-4"
                                >
                                    @for ($index = 0; $index < 6; $index++)
                                        <input
                                            type="radio"
                                            name="like.{{ $choice->id }}"
                                            id="like.{{ $choice->id }}.{{ $index }}"
                                            value="{{ $index + 1 }}"
                                            wire:model.live="like.{{ $choice->item_code }}"
                                            class="cursor-pointer"
                                        />
                                    @endfor
                                </label>
                            </div>
                        @endif

                        @if (array_search('item_validasi1', array_column($this->question->choices->items, 'item_code')) === false)
                            <div class="flex w-[455px]">
                                <label
                                    for="like.{{ $choice->id }}"
                                    class="flex h-full flex-1 items-center gap-x-[19px] border-x bg-[#EDF6FF] px-[16px]"
                                >
                                    @for ($index = 0; $index < 6; $index++)
                                        <input
                                            type="radio"
                                            name="like.{{ $choice->id }}"
                                            id="like.{{ $choice->id }}.{{ $index }}"
                                            value="{{ $index + 1 }}"
                                            wire:model.live="like.{{ $choice->item_code }}"
                                            class="cursor-pointer"
                                        />
                                    @endfor
                                </label>

                                <label
                                    for="confident.{{ $choice->id }}"
                                    class="flex h-full flex-1 items-center gap-x-[19px] bg-[#E9FFF1] px-[16px]"
                                >
                                    @for ($index = 0; $index < 6; $index++)
                                        <input
                                            type="radio"
                                            name="confident.{{ $choice->id }}"
                                            id="confident.{{ $choice->id }}.{{ $index }}"
                                            value="{{ $index + 1 }}"
                                            class="cursor-pointer accent-secondary-green checked:bg-secondary-green active:bg-secondary-green"
                                            wire:model.live="confident.{{ $choice->item_code }}"
                                        />
                                    @endfor
                                </label>
                            </div>
                        @endif
                    </div>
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
            :disabled="!$this->allInputsFilled"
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
