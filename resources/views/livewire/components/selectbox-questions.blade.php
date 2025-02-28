<article
    wire:cloak
    x-init="isDropdownOpen = false"
    x-data="{ isDropdownOpen: false }"
    class="relative min-w-40 cursor-pointer rounded-lg border border-gray-200 bg-none font-medium shadow-text-input"
>
    <ul
        x-show="isDropdownOpen"
        class="absolute bottom-full left-0 z-50 max-h-[232px] w-[200%] -translate-y-2 overflow-x-scroll rounded-xl border border-gray-200 bg-white p-2 shadow-dropdown"
    >
        @foreach ($questions as $question)
            <li
                wire:click="selectQuestion({{ $question->order }})"
                x-on:click="isDropdownOpen = false"
                class="flex w-full items-center justify-between rounded-lg p-2 px-3 py-2 text-left hover:bg-gray-100"
                x-bind:disabled="$refs['trigger-button']?.disabled"
            >
                <p class="text-sm font-medium tracking-[0.5%]">Soal ke {{ $question->order }}</p>

                @if ($question->choices->answered_at !== null)
                    <x-icon-check class="text-blue-500" />
                @endif
            </li>
        @endforeach
    </ul>

    <button
        id="question-select-button"
        type="button"
        class="flex w-full items-center justify-between px-4 py-3.5 disabled:cursor-not-allowed disabled:opacity-50"
        x-on:click="isDropdownOpen = !isDropdownOpen"
        x-ref="trigger-button"
        {{ $this->isDisabled ? 'disabled' : '' }}
    >
        <p class="text-base font-medium tracking-[0.5%]">Soal ke {{ $this->questionAt }}</p>

        <div class="absolute end-4 top-1/2 -translate-y-1/2">
            <x-icon-chevrons-up-down class="h-4 w-4" />
        </div>
    </button>
</article>
