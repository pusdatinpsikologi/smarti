<div
    class="{{ ($this->config->border == 'right' ? 'border-r' : $this->config->border) ? 'border shadow-text-input' : 'border-none' }} {{ $this->config->rounded ? 'rounded-lg' : '' }} relative w-full select-none rounded-l-lg bg-white"
>
    @if ($this->disabled)
        <div class="absolute top-0 h-full w-full rounded-lg bg-slate-400/10"></div>
    @endif

    <button
        class="flex w-full items-center justify-between gap-x-2 px-4 py-2.5 text-gray-500"
        x-on:click="isDropdownOpen = !isDropdownOpen"
    >
        <span class="text flex items-center gap-x-[10px] text-base font-medium">
            @if ($this->config->icon)
                <x-icon-id-flag />
            @endif

            {{ $itemSelected }}
        </span>

        <x-icon-chevrons-up-down class="h-4 w-4" />
    </button>

    <ul
        class="medium-scrollbar absolute left-0 top-[45px] z-50 flex max-h-[250px] min-w-[300px] max-w-fit flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
        x-show="isDropdownOpen"
    >
        @foreach ($array_selections as $item)
            <li
                key="{{ $item }}t"
                class="transition-300 hover:bg-medium-gray w-full cursor-pointer rounded-lg px-3 py-1"
                wire:click="selectItem('{{ $item }}', '{{ $this->group_name }}' , '{{ $this->item_name }}', '{{ $this->mode }}')"
                x-on:click="isDropdownOpen = !isDropdownOpen"
            >
                {{ $item }}
            </li>
        @endforeach
    </ul>
</div>
