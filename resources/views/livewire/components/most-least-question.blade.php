<div class="w-full">
    <div class="w-full gap-x-5 gap-y-[15px] rounded-lg border border-[#ADDBFF] bg-[#D9ECFB] p-[30px]">
        <div class="grid w-full grid-cols-[repeat(4,minmax(0,1fr))] gap-x-5 gap-y-[15px]">
            <div class="text-sm font-medium">Dimensi</div>
            <div class="text-sm font-medium">Scale</div>
            <div class="text-sm font-medium">Kode Item</div>
            <div class="text-sm font-medium">Item</div>
        </div>

        @foreach ($inputs as $index => $input)
            <div class="mb-2 flex items-center space-x-2" wire:key="input-{{ $input->id }}">
                <div x-data="{ isSelectBoxOpen: false }">
                    <div
                        x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                        class="relative flex h-[47px] w-52 items-center justify-between gap-2 rounded-lg border bg-white px-4 text-[15px] font-medium text-secondary-gray"
                    >
                        <p>{{ $selected_dimension[$index]->name }}</p>

                        <ul
                            class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                            x-show="isSelectBoxOpen"
                        >
                            @foreach ($dimensions as $item)
                                <li
                                    class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                    wire:click="selectDimension('{{ $index }}', '{{ $item->name }}')"
                                >
                                    {{ $item->name }}
                                </li>
                            @endforeach
                        </ul>
                        <x-icon-chevrons-up-down class="h-4 w-4" />
                    </div>
                </div>

                <div x-data="{ isSelectBoxOpen: false }">
                    <div
                        x-on:click="isSelectBoxOpen = !isSelectBoxOpen"
                        class="relative flex h-[47px] w-52 items-center justify-between gap-2 rounded-lg border bg-white px-4 text-[15px] font-medium text-secondary-gray"
                    >
                        <p>{{ $selected_scales[$index]->name }}</p>

                        <ul
                            class="medium-scrollbar min-h-f it absolute left-0 top-[45px] z-40 flex max-h-[250px] w-full flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                            x-show="isSelectBoxOpen"
                        >
                            @foreach ($dimensions as $item)
                                <li
                                    class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-medium-gray"
                                    wire:click="selectScales('{{ $index }}', '{{ $item->name }}')"
                                >
                                    {{ $item->name }}
                                </li>
                            @endforeach
                        </ul>
                        <x-icon-chevrons-up-down class="h-4 w-4" />
                    </div>
                </div>

                <input
                    type="text"
                    wire:model.defer="inputs.{{ $index }}.text"
                    class="w-full flex-1 rounded-lg border border-gray-300 text-base font-medium text-gray-600"
                />

                <input
                    type="text"
                    wire:model.defer="inputs.{{ $index }}.text"
                    class="w-full flex-1 rounded-lg border border-gray-300 text-base font-medium text-gray-600"
                />

                @if ($index === count($inputs) - 1)
                    <x-buttons.primary-button wire:click="addInput" class="border-none bg-transparent">
                        <x-icon-plus class="h-[34px] w-[34px] text-gray-700" />
                    </x-buttons.primary-button>
                @else
                    <x-buttons.primary-button
                        wire:click.prevent="removeInput({{ $index }})"
                        class="border-none bg-transparent"
                    >
                        <x-icon-minus-circle class="cursor-pointer text-[#EF4444]" />
                    </x-buttons.primary-button>
                @endif
            </div>
        @endforeach
    </div>
    <hr class="my-5" />
    <button class="h-fit rounded-lg bg-blue-ui px-3 py-2 text-[15px] text-white">Simpan Soal Baru</button>
    <button class="ml-[10px] h-fit px-3 py-2 text-[15px] text-secondary-gray">Batal</button>
</div>
