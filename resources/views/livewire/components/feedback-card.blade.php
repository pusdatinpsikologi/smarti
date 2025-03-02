<div>
    @foreach ($myTests->tests as $test)
        <div class="flex w-[316px] flex-col overflow-hidden rounded-lg border bg-white">
            <div class="h-[200px] w-full">
                <img src="{{ $test->thumbnail }}" alt="thumbnail test" class="h-full w-full object-cover" />
            </div>

            <div class="flex flex-1 flex-col gap-y-[16px] p-[20px]">
                <div class="flex justify-between">
                    <h1 class="text-base font-semibold">{{ $test->name }}</h1>
                    <button>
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
                <p class="text-justify text-sm font-normal tracking-tighter">
                    {{ $test->description }}
                </p>
                <div class="flex items-center">
                    <p class="text-xs font-medium">{{ __('Jadwal Tes') }}</p>
                    <div class="ml-[16px] h-[1px] flex-1 bg-slate-400"></div>
                </div>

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

                    <x-badge
                        name="Shift {{ $test->shift }}"
                        class="border-badge-outline-blue px-3 py-1 text-xs text-badge-blue"
                    />
                </div>
                <div class="h-[1px] w-full bg-gray-200"></div>

                @if (true)
                    <x-buttons.primary-button
                        type="button"
                        :disabled="false"
                        wire:click="goToFeedbackPage('{{ $test->id }}')"
                        class="h-[46px] w-full rounded-lg bg-[#F3D400] text-[15px] font-semibold hover:bg-[#F3D400]"
                    >
                        Berikan Feedback
                    </x-buttons.primary-button>
                @else
                    <div class="flex h-[46px] w-full items-center justify-center gap-x-[10px] *:text-medium-grey">
                        <x-icon-check />
                        <p>Berikan Feedback</p>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>
