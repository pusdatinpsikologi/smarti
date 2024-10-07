@props([
    'title',
    'description' => null,
])

<div class="w-full">
    <div class="mb-5">
        <p class="text-lg font-semibold">{{ $title }}</p>
        @if ($description)
            <p class="text-xs font-normal text-[#6B7280]">
                {{ $description }}
            </p>
        @endif
    </div>
    <div
        class="flex w-full flex-col rounded-2xl border border-[#ADDBFF] bg-[#D9ECFB] p-6"
    >
        {{ $slot }}
    </div>
</div>
