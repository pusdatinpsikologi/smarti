@props([
    'object',
])
@php
    $start_date = $object->start_date;
    $end_date = $object->end_date;

    // Memecah string berdasarkan spasi
    $start_date_parts = explode(' ', $start_date);
    $end_date_parts = explode(' ', $end_date);

    $start_day = $start_date_parts[0];
    $start_month = $start_date_parts[1];
    $start_year = $start_date_parts[2];

    // Mendapatkan jam dan menit dari elemen terakhir
    $start_time = array_pop($start_date_parts);
    $end_time = array_pop($end_date_parts);

    [$start_hour, $start_minute] = explode(':', $start_time);
    [$end_hour, $end_minute] = explode(':', $end_time);
@endphp

<div
    class="max-w-[calc(33.333%-30px)] overflow-hidden rounded-lg border bg-white"
    wire:key="{{ $object->id }}"
>
    <img src="https://picsum.photos/316/200" alt="" class="w-full" />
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
                        {{ $start_day }} {{ $start_month }} {{ $start_year }}
                    </p>
                </div>
                <div class="flex">
                    <x-icon-clock-5 class="h-[16px] w-[16px]" />
                    <p class="ms-[8px] text-sm font-medium">
                        {{ $start_hour }}.{{ $start_minute }} -
                        {{ $end_hour }}.{{ $end_minute }}
                    </p>
                </div>
            </div>
        </div>
        <div class="h-[1px] w-full bg-gray-200"></div>

        <div class="flex flex-col items-end justify-end gap-2 font-bold">
            @if ($object->price_status === 'free')
                <div>
                    <s class="text-gray-400">@currency($object->price)</s>
                    <span>Gratis</span>
                </div>
            @else
                <span>@currency($object->price)</span>
            @endif

            <a href="/available-test/{{ $object->id }}/detail" wire:navigate>
                <x-primary-button
                    type="button"
                    :disabled="false"
                    class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                >
                    Pilih
                </x-primary-button>
            </a>
        </div>
    </div>
</div>
