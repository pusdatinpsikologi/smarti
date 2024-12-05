@props([
    'message',
    'icon',
    'btnMsg',
    'btnLink',
])

<div {{ $attributes->merge(['class' => 'flex flex-1 flex-col items-center gap-y-[50px] py-[10px]']) }}>
    <p class="text-xl font-normal text-secondary-gray">
        {{ $message }}
    </p>
    <x-dynamic-component :component="'icon-' . $icon" />
    <a href="{{ $btnLink }}" wire:navigate>
        <x-buttons.primary-button
            type="button"
            :disabled="false"
            class="block w-[246px] bg-blue-ui py-[10px] text-[14px] text-white hover:bg-blue-600"
        >
            {{ $btnMsg }}
        </x-buttons.primary-button>
    </a>
</div>
