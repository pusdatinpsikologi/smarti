@props([
    'icon' => '',
    'type' => 'success',
])

<div
    x-data="{
        show: false,
        title: '',
        description: '',
    }"
    x-init="
        $wire.on('show-toast', (event) => {
            message = event.message
            title = event.title
            description = event.description
            show = true
            setTimeout(() => {
                show = false
            }, 3000)
        })
    "
>
    <div
        x-show="show"
        x-transition:enter="transition duration-300 ease-out"
        x-transition:enter-start="translate-y-4 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition duration-300 ease-in"
        x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="translate-y-4 opacity-0"
        @class([
            'shadow-l fixed left-0 right-0 top-4 z-50 m-auto w-1/3 rounded-lg border-t-2 p-4 text-white',
            'border-t-[#14B8A6] bg-smooth-green' => $type === 'success',
            'border-t-[#E53E3E] bg-soft-red' => $type === 'error',
        ])
    >
        <div class="flex gap-2">
            @if ($icon === 'alert-check')
                <x-icon-alert-check class="h-8 w-8" />
            @endif

            <div>
                <p x-text="title" class="font-semibold text-tertiary-green"></p>
                <p x-text="description" class="text-sm text-tertiary-green"></p>
            </div>
        </div>
        <x-icon-x
            @class([
                'absolute right-3 top-3 cursor-pointer ',
                'text-[#E53E3E] ' => $type === 'error',
                'text-[#14B8A6] ' => $type === 'success',
            ])
            @click="show = false"
        />
    </div>
</div>
