<div class="flex w-auto flex-col justify-end">
    <div class="mx-3 inline-flex flex-nowrap items-center gap-2.5 border-b-2">
        @foreach ($this->tab as $item)
            <button
                wire:click="changeTab('{{ $item->key }}')"
                class="{{ $this->tabChecker($item->key, 'text-blue-ui border-blue-ui') }} transition-300 relative -mb-0.5 flex items-center border-b-2 px-[22px] pb-2 text-[14px] font-medium xl:text-[16px]"
            >
                <x-dynamic-component
                    :stroke-width="1.5"
                    :component="'icon-' . $item->icon"
                    class="mr-2 inline-block h-[16px] w-[16px] xl:h-[20px] xl:w-[20px]"
                />
                <p class="whitespace-nowrap">{{ $item->label }}</p>

                @if ($item->counter)
                    <span
                        class="ml-2 inline-block rounded-full px-[8px] py-[2px] text-[12px]"
                        style="background-color: {{ $item->counterColor }}; color: {{ $item->textCounterColor }}"
                    >
                        @if (isset($item->arrayToCount))
                            {{ gettype($item->arrayToCount) === 'integer' ? $item->arrayToCount : count($item->arrayToCount) }}
                        @endif
                    </span>
                @endif
            </button>
        @endforeach
    </div>
</div>
