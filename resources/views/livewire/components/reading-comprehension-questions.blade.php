<div class="flex">
    <div class="flex">
        <div
            class="flex h-full w-1/2 flex-col items-center justify-center gap-y-5 px-[100px]"
        >
            <p class="h-[300px] w-full overflow-y-auto overflow-x-hidden">
                {{ $questionsParagraph }}
            </p>
        </div>
        <div class="flex w-1/2 items-center justify-center px-[70px]">
            <div class="flex h-[380px] w-full flex-col gap-y-5 overflow-y-auto">
                <p>
                    {{ $questionsLists[$this->questionAt - 1]->description ?? '' }}
                </p>
                @foreach ($questionsLists[$this->questionAt - 1]->choices as $item)
                    <label
                        for="{{ $item->id }}"
                        class="group z-40 flex w-full shrink-0 select-none items-center gap-x-[20px] rounded-lg border px-3 py-[10px] transition-all duration-100 has-[:checked]:bg-[#C7E7FF]"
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
            wire:click="previous"
        >
            Sebelumnya
        </button>
        <fieldset class="text-center">
            <p class="mb-[10px] text-sm font-semibold">
                Total soal {{ $this->totalQuestions ?? '' }}
            </p>

            <article
                x-data="{ isDropdownOpen: false }"
                class="relative min-w-40 cursor-pointer rounded-lg border border-gray-200 bg-none font-medium shadow-text-input"
            >
                <ul
                    x-data="{ selectedQuestion: {{ $this->questionAt }} }"
                    x-show="isDropdownOpen"
                    class="absolute bottom-full left-0 z-50 max-h-[232px] w-[200%] -translate-y-2 overflow-x-scroll rounded-xl border border-gray-200 bg-white p-2 shadow-dropdown"
                >
                    @foreach ($this->questionsLists as $item)
                        <li
                            wire:click="selectQuestion({{ $item->order }})"
                            x-on:click="isDropdownOpen = false"
                            class="flex w-full items-center justify-between rounded-lg p-2 px-3 py-2 text-left hover:bg-gray-100"
                        >
                            <p class="text-sm font-medium tracking-[0.5%]">
                                Soal ke {{ $item->order }}
                            </p>

                            @if ($this->findAnswerByQuestionId($item->id) != false)
                                <x-icon-check class="text-blue-500" />
                            @endif
                        </li>
                    @endforeach
                </ul>

                <button
                    class="flex w-full items-center justify-between px-4 py-3.5"
                    x-on:click="isDropdownOpen = !isDropdownOpen"
                >
                    <p class="text-base font-medium tracking-[0.5%]">
                        Soal ke {{ $this->questionAt }}
                    </p>

                    <div class="absolute end-4 top-1/2 -translate-y-1/2">
                        <x-icon-chevrons-up-down class="h-4 w-4" />
                    </div>
                </button>
            </article>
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
</div>
