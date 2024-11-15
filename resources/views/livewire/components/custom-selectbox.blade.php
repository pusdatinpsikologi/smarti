<label class="relative block max-h-[47px] min-w-20 max-w-full select-none rounded-lg border bg-white shadow-text-input">
    <button
        class="flex w-full items-center justify-between gap-x-2 px-4 py-2.5 text-gray-500"
        x-on:click="isDropdownOpen = !isDropdownOpen"
    >
        <span class="text text-base font-medium">
            {{ $selectedOption }}
        </span>

        <x-icon-chevrons-up-down class="h-4 w-4" />
    </button>

    <ul
        class="medium-scrollbar {{ $this->modalStyle == 'full' ? 'min-w-full' : 'min-w-24 max-w-fit' }} absolute left-0 top-[45px] z-50 flex max-h-[250px] min-h-fit flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
        x-show="isDropdownOpen"
    >
        @foreach ($options as $item)
            <li
                class="transition-300 hover:bg-medium-gray w-full cursor-pointer rounded-lg px-3 py-1"
                wire:click="selectItem('{{ $item }}')"
            >
                {{ $item }}
            </li>
        @endforeach
    </ul>
</label>
