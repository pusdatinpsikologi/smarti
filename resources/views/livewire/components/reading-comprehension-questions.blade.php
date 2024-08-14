<div class="flex">
    <div class="flex">
        <div
            class="flex h-full w-1/2 flex-col items-center justify-center gap-y-5 px-[100px]"
        >
            <p class="h-[300px] w-full overflow-y-auto overflow-x-hidden">
                {{ $questionsParagraph }}
            </p>
            <p>
                {{ $questionsLists[$this->questionAt - 1]->description ?? '' }}
            </p>
        </div>
        <div class="flex w-1/2 items-center justify-center px-[70px]">
            <div class="flex h-[380px] flex-col gap-y-5 overflow-y-auto">
                @foreach ($questionsLists[$this->questionAt - 1]->choices as $item)
                    <label
                        for="{{ $item->id }}"
                        class="group flex w-full shrink-0 select-none items-center gap-x-[20px] rounded-lg border px-3 py-[10px] transition-all duration-100 has-[:checked]:bg-[#C7E7FF]"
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
        class="fixed bottom-0 flex h-[100px] w-full items-center justify-between border-t border-neutral-200 bg-white px-[42px]"
    >
        <button
            class="has-[:disabled]: rounded-lg bg-gray-200 px-[16px] py-[14px] text-[15px] font-semibold"
            wire:click="previous"
        >
            Sebelumnya
        </button>
        <div class="justify-center text-center">
            <p class="mb-[10px] text-sm font-semibold">
                Total soal {{ $this->totalQuestions ?? '' }}
            </p>
            <select
                name=""
                id=""
                wire:model="questionAt"
                wire:change="selectQuestion($event.target.value)"
                class="col-start-1 row-start-1 appearance-none bg-slate-50 dark:bg-slate-800"
            >
                @foreach ($this->questionsLists as $item)
                    <option
                        value="{{ $item->order }}"
                        class="block appearance-none p-2 font-bold"
                    >
                        Soal ke {{ $item->order }}
                    </option>
                @endforeach
            </select>
        </div>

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
