<div class="">
    <div class="flex h-auto w-full flex-wrap gap-x-[30px] gap-y-6 font-inter">
        @foreach ($availableTests as $test)
            <div
                class="flex w-[316px] flex-col overflow-hidden rounded-lg border bg-white"
                wire:key="{{ $test->id }}"
            >
                <div class="h-[200px] w-full">
                    <img
                        src="{{ $test->thumbnail }}"
                        alt="thumbnail test"
                        class="h-full w-full object-cover"
                    />
                </div>

                <div class="flex flex-1 flex-col gap-y-[16px] p-[20px]">
                    <div class="flex justify-between">
                        <h1 class="text-base font-semibold">
                            {{ $test->name }}
                        </h1>
                        <button
                            {{ $this->disableFavourite ? 'disabled' : '' }}
                            wire:click="setFavoriteTest('{{ $test->id }}')"
                        >
                            <x-bookmark-svg
                                stroke="#1982D2"
                                fill="{{ $test->is_favorite ? '#1982D2' : 'none' }}"
                                width="20px"
                                height="20px"
                                cursor="default"
                            />
                        </button>
                    </div>
                    <p class="text-sm font-normal">
                        {{ $test->description }}
                    </p>
                    <div class="flex items-center">
                        <p class="text-xs font-medium">Jadwal Tes</p>
                        <div
                            class="ml-[16px] h-[1px] flex-1 bg-slate-400"
                        ></div>
                    </div>

                    @if (! isset($test->price))
                        {{-- mytestcard --}}
                        <div
                            class="flex h-[48px] w-full items-center justify-between"
                        >
                            {{-- date & time --}}
                            <div class="">
                                <div class="mb-[8px] flex">
                                    <x-icon-calendar-check-2 />
                                    <p class="ms-[8px] text-sm font-medium">
                                        {{ $this->getScheduledDate() }}
                                    </p>
                                </div>
                                <div class="flex">
                                    <x-icon-clock-5 class="h-[16px] w-[16px]" />
                                    <p class="ms-[8px] text-sm font-medium">
                                        {{ $this->getScheduledTime() }}
                                    </p>
                                </div>
                            </div>

                            <x-badge
                                name="{{$test->shift}}"
                                class="px-3 py-1 text-xs"
                            />
                        </div>
                        <div class="h-[1px] w-full bg-gray-200"></div>

                        <a
                            href="/my-test/{{ $test->id }}/detail"
                            wire:navigate
                        >
                            <x-primary-button
                                type="button"
                                :disabled="false"
                                class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                            >
                                Mulai Test
                            </x-primary-button>
                        </a>
                    @else
                        {{-- available card --}}
                        <div
                            class="flex h-[48px] w-full items-center justify-between"
                        >
                            <div class="">
                                <div class="mb-[8px] flex">
                                    <x-icon-calendar-check-2 />
                                    <p class="ms-[8px] text-sm font-medium">
                                        {{ $this->getScheduledDate() }}
                                    </p>
                                </div>
                                <div class="flex">
                                    <x-icon-clock-5 class="h-[16px] w-[16px]" />

                                    <p class="ms-[8px] text-sm font-medium">
                                        {{ $this->getScheduledTime() }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="h-[1px] w-full bg-gray-200"></div>

                        {{-- btootm --}}
                        <div
                            class="flex flex-1 items-end justify-between gap-2 font-bold"
                        >
                            <div
                                class="{{ $test->price_status === 'free' ? 'flex h-2/3 w-full items-center' : '' }}"
                            >
                                @if ($test->price_status === 'free')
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
                                    <i class="block text-[9px] text-[#6B7280]">
                                        Belum termasuk Ppn 10%
                                    </i>
                                @endif
                            </div>

                            <a
                                href="/digital-psychotest/{{ $test->id }}/detail"
                                wire:navigate
                            >
                                <x-primary-button
                                    type="button"
                                    :disabled="false"
                                    class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                                >
                                    Detail Tes
                                </x-primary-button>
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
                <x-icon-header-ui
                    class="h-[38px] w-[118px] self-start text-[#1982D2]"
                />
                <x-icon-hero-profile class="h-[213px] w-[213px]" />
                <a href="/digital-psychotest" wire:navigate>
                    <x-primary-button
                        type="button"
                        :disabled="false"
                        class="block min-h-10 w-[246px] py-3 text-[14px] text-white"
                    >
                        Lihat Psikotes Digital Lainnya
                    </x-primary-button>
                </a>
            </div>
        @endif
    </div>
</div>
