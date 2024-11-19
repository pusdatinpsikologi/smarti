<div x-data="{ isSelectBoxOpen: false }">
    <div
        x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
        class="{{ $disabled ? 'pointer-events-none bg-[#F8FAFC]' : 'cursor-pointer bg-white' }} relative flex h-[47px] items-center justify-between gap-2 rounded-lg border px-4 text-[15px] font-medium text-secondary-gray"
    >
        <p>{{ $selected_option }}</p>

        <ul
            class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
            x-show="isSelectBoxOpen"
        >
            @foreach ($data_source as $item)
                <li
                    wire:key="{{ $item->id }}"
                    class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                    wire:click="setOption('{{ $item->name }}', '{{ $item->id }}', '{{ $item->type }}')"
                >
                    {{ $item->name }}
                </li>
            @endforeach
        </ul>
        <x-icon-chevrons-up-down class="h-4 w-4" />
    </div>
</div>
