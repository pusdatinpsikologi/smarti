@props([
    'message',
    'icon',
    'btnMsg',
    'btnLink',
])

<div {{ $attributes->merge(['class' => 'flex flex-1 flex-col items-center gap-y-10 py-[10px]']) }}>
    <p class="font-normal text-secondary-gray">
        {{ $message }}
    </p>
    <x-dynamic-component :component="'icon-' . $icon" />
    <a href="{{ $btnLink }}" wire:navigate>
        <x-buttons.primary-button
            type="button"
            :disabled="false"
            class="transition-300 block w-auto bg-blue-ui px-6 py-[14px] text-[14px] text-white hover:bg-slightly-dark-blue-ui"
        >
            {{ $btnMsg }}
        </x-buttons.primary-button>
    </a>
</div>
