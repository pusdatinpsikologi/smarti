<div class="flex w-auto flex-col justify-end">
    <div class="mx-3 inline-flex flex-nowrap">
        @foreach ($this->tab as $item)
            <button
                wire:click="changeTab('{{ $item->key }}')"
                class="{{ $this->tabChecker($item->key, 'text-blue-ui') }} relative flex items-center px-[22px] pb-2 text-[14px] font-medium xl:text-[16px]"
            >
                <x-dynamic-component
                    :component="'icon-' . $item->icon"
                    class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]"
                />
                <p class="whitespace-nowrap">{{ $item->label }}</p>

                @if ($item->counter)
                    <span
                        class="{{ 'bg-[' . $item->counterColor . '] text-[' . $item->textCounterColor . ']' }} ml-2 inline-block rounded-full px-[8px] py-[2px] text-[12px]"
                    >
                        <span class="relative -bottom-[1px]">
                            {{ $this->countArrayByStatus($item->key) }}
                        </span>
                    </span>
                @endif

                <div
                    class="{{ $this->tabChecker($item->key, 'bg-blue-ui', 'bg-[#E5E7EB]') }} absolute inset-x-0 bottom-0 h-[2px] w-full"
                ></div>
            </button>
        @endforeach
    </div>
</div>
