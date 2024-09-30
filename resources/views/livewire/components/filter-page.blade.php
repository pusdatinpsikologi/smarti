<label
    class="relative w-20 select-none rounded-lg border bg-white shadow-text-input"
>
    <button
        class="flex w-full items-center justify-between gap-x-2 px-4 py-2.5 text-gray-500"
        x-on:click="isDropdownOpen = !isDropdownOpen"
    >
        <span class="text text-base font-medium">
            {{ $itemsPerPage }}
        </span>

        <x-icon-chevrons-up-down class="h-4 w-4" />
    </button>

    <ul
        class="medium-scrollbar absolute left-0 top-[45px] flex max-h-[250px] min-h-fit min-w-[300px] max-w-fit flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
        x-show="isDropdownOpen"
    >
        <li
            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
            wire:click="selectItemPerPage(5)"
        >
            5
        </li>
        <li
            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
            wire:click="selectItemPerPage(10)"
        >
            10
        </li>
        <li
            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
            wire:click="selectItemPerPage(15)"
        >
            15
        </li>
        <li
            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
            wire:click="selectItemPerPage(20)"
        >
            20
        </li>
        <li
            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
            wire:click="selectItemPerPage(30)"
        >
            30
        </li>
        <li
            class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
            wire:click="selectItemPerPage(50)"
        >
            50
        </li>
    </ul>
</label>
