@props([
    'object',
])
@php
    $date_service = new \App\Services\DateService();

    $schedule_date = $date_service->getFormattedDate();
    $schedule_time = $date_service->getFormattedTime();
@endphp

<div
    class="max-w-[calc(33.333%-30px)] overflow-hidden rounded-lg border bg-white"
    wire:key="{{ $object->id }}"
>
    <div class="h-[200px] w-full">
        <img
            src="{{ $object->thumbnail }}"
            alt="thumbnail test"
            class="h-full w-full object-cover"
        />
    </div>

    {{-- desc --}}
    <div class="flex flex-col gap-y-[16px] p-[20px]">
        <h1 class="text-base font-semibold">
            {{ $object->name }}
        </h1>
        <p class="text-sm font-normal">
            {{ $object->description }}
        </p>
        <div class="flex items-center">
            <p class="text-xs font-medium">Jadwal Tes</p>
            <div class="ml-[16px] h-[1px] flex-1 bg-slate-400"></div>
        </div>

        <div class="flex h-[48px] w-full items-center justify-between">
            {{-- date & time --}}
            <div class="">
                <div class="mb-[8px] flex">
                    <x-icon-calendar-check-2 />
                    <p class="ms-[8px] text-sm font-medium">
                        {{ $schedule_date }}
                    </p>
                </div>
                <div class="flex">
                    <x-icon-clock-5 class="h-[16px] w-[16px]" />
                    <p class="ms-[8px] text-sm font-medium">
                        {{ $schedule_time }}
                    </p>
                </div>
            </div>
            <div
                class="h-[28px] w-[63px] rounded-xl border-2 border-[#60A5FA] p-1"
            >
                <p class="text-center text-xs font-medium text-badge-blue">
                    {{ $object->shift }}
                </p>
            </div>
        </div>
        <div class="h-[1px] w-full bg-gray-200"></div>

        <a href="/my-test/{{ $object->id }}/detail" wire:navigate>
            <x-primary-button
                type="button"
                :disabled="false"
                class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
            >
                Mulai Test
            </x-primary-button>
        </a>
    </div>
</div>
