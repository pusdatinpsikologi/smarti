<div class="inline-flex items-center gap-x-4">
    @foreach ($breadcrumbs as $item)
        <div class="inline-flex items-center gap-x-2.5">
            @if ($item->icon !== null)
                <x-dynamic-component :component="'icon-' . $item->icon" class="h-5 w-5 text-blue-ui" />
            @endif

            <span
                @class([
                    "cursor-pointer" => ! $item->is_current_page,
                    "font-medium text-blue-ui" => ! $item->is_current_page,
                    "font-semibold" => $item->is_current_page,
                ])
                @if (! $item->is_current_page)
                    wire:click="backToPreviousPage"
                @endif
            >
                {{ __($item->name) }}
            </span>
        </div>
        @if (! $item->is_current_page)
            <x-icon-chevron-right />
        @endif
    @endforeach
</div>
