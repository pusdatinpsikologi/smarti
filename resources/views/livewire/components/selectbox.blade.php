<div x-data="{ isSelectBoxOpen: false }">
    <div
        x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
        class="{{ $disabled ? 'pointer-events-none bg-[#F8FAFC]' : 'cursor-pointer bg-white' }} relative z-10 flex h-[47px] items-center justify-between gap-2 rounded-lg border px-4 text-[15px] font-medium text-secondary-gray"
    >
        <p>{{ $selected_option }}</p>

        <ul
            class="medium-scrollbar absolute left-0 top-[45px] z-40 flex max-h-[250px] min-h-fit w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
            x-show="isSelectBoxOpen"
        >
            @foreach ($data_source as $item)
                <div class="transition-300 flex cursor-pointer gap-2 rounded-lg hover:bg-medium-gray">
                    <li
                        wire:click="setOption('{{ $item->name }}', '{{ $item->id }}', '{{ $item->type }}')"
                        class="flex items-center justify-center gap-2 px-3 py-1"
                    >
                        @if ($isUseIcon)
                            @if ($item->name == 'Gambar')
                                <x-icon-image-type class="h-4 w-4" />
                            @endif

                            @if ($item->name == 'Teks')
                                <x-icon-text-cursor-input class="h-5 w-5" />
                            @endif
                        @endif

                        {{ $item->name }}
                    </li>
                </div>
            @endforeach
        </ul>
        <x-icon-chevrons-up-down class="h-4 w-4" />
    </div>
</div>
