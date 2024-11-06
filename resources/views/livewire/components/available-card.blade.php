<div class="flex h-auto w-full flex-wrap gap-x-[30px] gap-y-6 font-inter">
    @foreach ($availableTests as $test)
        <div class="flex w-[316px] flex-col overflow-hidden rounded-lg border bg-white" wire:key="{{ $test->id }}">
            <div class="h-[200px] w-full">
                <img src="{{ $test->thumbnail }}" alt="thumbnail test" class="h-full w-full object-cover" />
            </div>

            <div class="flex flex-1 flex-col gap-y-[16px] p-[20px]">
                <div class="flex justify-between">
                    <h1 class="text-base font-semibold">
                        {{ $test->name }}
                    </h1>
                    <button
                        {{-- {{ $this->disableFavourite ? 'disabled' : '' }} --}}
                        wire:click="setFavoriteTest('{{ $test->id }}')"
                    >
                        <x-bookmark-svg
                            stroke="#1982D2"
                            {{-- fill="{{ $test->is_favorite ? '#1982D2' : 'none' }}" --}}
                            fill="none"
                            width="20px"
                            height="20px"
                            cursor="default"
                        />
                    </button>
                </div>

                @if (isset($test?->package_test_id) && count($test?->package_test_id) > 0)
                    <p class="text-sm font-normal">
                        Paket Psikotest untuk {{ $test->name }} ini terdiri dari {{ count($test->package_test_id) }}
                        jenis tes.
                    </p>
                    @foreach ($test?->package_test_id as $item)
                        <div
                            class="mb-[5px] w-full overflow-hidden rounded-lg bg-[#F7FBFF] px-3 py-[5px] outline-none outline outline-[#D4E5F5]"
                        >
                            <p class="mb-[5px] truncate text-sm font-medium">{{ $item->title }}</p>
                            <div class="inline-flex items-center">
                                <x-icon-calendar-check-2 class="h-[13.3px] w-[13.3px]" />
                                <p class="ms-[5px] text-[10px] font-medium text-[#9CA3AF]">
                                    {{ $this->getScheduledDates($test->start_time) }}
                                </p>
                            </div>
                            <div class="ms-[15px] inline-flex items-center">
                                <x-icon-clock-5 class="h-[13.3px] w-[13.3px]" />
                                <p class="ms-[5px] text-[10px] font-medium text-[#9CA3AF]">
                                    {{ $this->getScheduledTimes($test->start_time, $test->end_time) }}
                                </p>
                            </div>
                        </div>
                    @endforeach

                    <hr />
                @else
                    <p class="text-justify text-sm font-normal">
                        {{ $test->description }}
                    </p>
                    <div class="flex items-center">
                        <p class="text-xs font-medium">Jadwal Tes</p>
                        <div class="ml-[16px] h-[1px] flex-1 bg-slate-400"></div>
                    </div>
                    {{-- mytestcard --}}
                    <div class="flex h-[48px] w-full items-center justify-between">
                        <div class="">
                            <div class="mb-[8px] flex">
                                <x-icon-calendar-check-2 />
                                <p class="ms-[8px] text-sm font-medium">
                                    {{ $this->getScheduledDates($test->start_time) }}
                                </p>
                            </div>
                            <div class="flex">
                                <x-icon-clock-5 class="h-[16px] w-[16px]" />
                                <p class="ms-[8px] text-sm font-medium">
                                    {{ $this->getScheduledTimes($test->start_time, $test->end_time) }}
                                </p>
                            </div>
                        </div>

                        <x-badge name="Shift {{$test->shift}}" class="px-3 py-1 text-xs" />
                    </div>
                    <div class="h-[1px] w-full bg-gray-200"></div>
                @endif

                @if (! isset($test->price))
                    <a href="/my-test/{{ $test->id }}/detail" wire:navigate>
                        <x-buttons.primary-button
                            type="button"
                            :disabled="false"
                            class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                        >
                            Mulai Test
                        </x-buttons.primary-button>
                    </a>
                @else
                    <div class="flex flex-1 items-end justify-between gap-2 font-bold">
                        <div class="{{ $test->price_category === 'free' ? 'flex h-2/3 w-full items-center' : '' }}">
                            @if ($test->price_category === 'free')
                                <div>
                                    <s class="text-gray-400">
                                        @currency($test->price)
                                    </s>
                                    <span>Gratis</span>
                                </div>
                            @else
                                <span class="text-[20px] text-blue-ui">
                                    @currency($test->price)
                                </span>
                                <i class="block text-[9px] text-[#6B7280]">Belum termasuk Ppn 10%</i>
                            @endif
                        </div>
                        @php
                            $normalDetail = '/digital-psychotest/' . $test->id . '/detail';
                            $packageDetail = '/digital-psychotest/package/' . $test->id . '/detail';
                            $redirectRoute;
                            if (isset($test?->package_test_id) && count($test?->package_test_id) > 0) {
                                $redirectRoute = $packageDetail;
                            } else {
                                $redirectRoute = $normalDetail;
                            }
                        @endphp

                        <a href="{{ $redirectRoute }}" wire:navigate>
                            <x-buttons.primary-button
                                type="button"
                                :disabled="false"
                                class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                            >
                                Detail Tes
                            </x-buttons.primary-button>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endforeach

    @if ($this->inFavourite)
        <div
            class="flex h-[543px] w-[316px] flex-col items-center justify-between overflow-hidden rounded-xl border bg-radial-gradient-sky p-7"
        >
            <x-icon-header-ui class="h-[38px] w-[118px] self-start text-[#1982D2]" />
            <x-icon-hero-profile class="h-[213px] w-[213px]" />
            <a href="/digital-psychotest" wire:navigate>
                <x-buttons.primary-button
                    type="button"
                    :disabled="false"
                    class="block min-h-10 w-[246px] py-3 text-[14px] text-white"
                >
                    Lihat Psikotes Digital Lainnya
                </x-buttons.primary-button>
            </a>
        </div>
    @endif
</div>
