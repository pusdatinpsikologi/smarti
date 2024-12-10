<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\MyTestServices;
use App\Services\DigitalPsychotestService;
use App\Services\FavoriteTestService;
use App\Services\DateService;

new #[Layout('layouts.app')] class extends Component {
    private $digitalPsychotestService;

    public $searchInput;
    public $availableTests = [];
    public $fillColor = [];

    public function boot(DigitalPsychotestService $digitalPsychotestService)
    {
        $this->favorite_test_service = new FavoriteTestService();
        $this->digitalPsychotestService = $digitalPsychotestService;
        $this->dateService = new DateService();
    }

    public function mount()
    {
        $this->availableTests = $this->digitalPsychotestService->getAllDigitalPsychotest();
        $this->setFillFavorite();
    }

    public function setFillFavorite()
    {
        if (! empty($this->availableTests->tests)) {
            foreach ($this->availableTests->tests as $index => $test) {
                $this->fillColor[$index] = $test->is_favorite ? '#1982D2' : 'none';
            }
        }
    }

    #[On('search something')]
    public function search(string $query)
    {
        $this->availableTests = $this->digitalPsychotestService->getAllDigitalPsychotest($query);
        $this->setFillFavorite();
    }

    public function getScheduledDates($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    public function getScheduledTimes($start_time, $end_time)
    {
        return $this->dateService->getFormattedTimes($start_time, $end_time);
    }

    public function setFavoriteTest(string $testId)
    {
        $isFavorite = $this->digitalPsychotestService->setFavoriteTest($testId);
        $this->availableTests = $this->digitalPsychotestService->getAllDigitalPsychotest();
        $this->setFillFavorite();
    }

    public function moveToPageDetail(string $testType, string $testId)
    {
        if ($testType === 'package') {
            $this->redirectRoute('digital-psychotest/package/{id}/detail', [$testId], navigate: true);
        }
        if ($testType === 'regular') {
            $this->redirectRoute('digital-psychotest/{id}/detail', [$testId], navigate: true);
        }
    }
}; ?>

<div class="flex h-screen w-full flex-col gap-[30px] overflow-y-auto pl-8">
    <div>
        <h2 class="py-8 font-quicksand text-3xl font-bold">
            {{ __('Psikotes Digital') }}
        </h2>
        <div class="flex h-auto w-full">
            <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
        </div>
    </div>

    <div class="flex h-full w-full flex-1 flex-col">
        @if ($this->availableTests->total_tests === 0)
            <div class="flex flex-1 flex-col items-center gap-y-[50px] py-[10px]">
                <p class="text-xl font-normal text-secondary-gray">Anda belum memiliki Tes Psikologi</p>
                <x-icon-clipboard-colorfull />
            </div>
        @endif

        @if ($this->availableTests->total_tests > 0)
            <div class="flex gap-[30px]">
                <div class="flex gap-[30px]">
                    @foreach ($this->availableTests->tests as $index => $test)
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
                                    <button wire:click="setFavoriteTest('{{ $test->id }}')">
                                        <x-bookmark-svg
                                            stroke="#1982D2"
                                            fill="{{ $fillColor[$index] }}"
                                            width="20px"
                                            height="20px"
                                            cursor="default"
                                        />
                                    </button>
                                </div>

                                @if (isset($test?->package_test_id) && count($test?->package_test_id) > 0)
                                    <p class="text-sm font-normal">
                                        Paket Psikotest untuk {{ $test->name }} ini terdiri dari
                                        {{ count($test->package_test_id) }} jenis tes.
                                    </p>
                                    @foreach ($test?->package_test_id as $item)
                                        <div
                                            class="mb-[5px] w-full overflow-hidden rounded-lg bg-[#F7FBFF] px-3 py-[5px] outline-none outline outline-[#D4E5F5]"
                                        >
                                            <p class="mb-[5px] truncate text-sm font-medium">{{ $item->title }}</p>
                                            <div class="inline-flex items-center">
                                                <x-icon-calendar-check-2 class="h-[13.3px] w-[13.3px]" />
                                                <p class="text-light-grey ms-[5px] text-[10px] font-medium">
                                                    {{ $this->getScheduledDates($test->start_time) }}
                                                </p>
                                            </div>
                                            <div class="ms-[15px] inline-flex items-center">
                                                <x-icon-clock-5 class="h-[13.3px] w-[13.3px]" />
                                                <p class="text-light-grey ms-[5px] text-[10px] font-medium">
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
                                            class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white hover:bg-blue-600"
                                        >
                                            Mulai Test
                                        </x-buttons.primary-button>
                                    </a>
                                @else
                                    <div class="flex flex-1 items-end justify-between gap-2 font-bold">
                                        <div
                                            class="{{ $test->price_category === 'free' ? 'flex h-2/3 w-full items-center' : '' }}"
                                        >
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
                                                <i class="block text-[9px] text-secondary-gray">
                                                    Belum termasuk Ppn 10%
                                                </i>
                                            @endif
                                        </div>

                                        <x-buttons.primary-button
                                            type="button"
                                            :disabled="false"
                                            wire:click="moveToPageDetail('{{$test->package_test_id !== null ? 'package' : 'regular'}}', '{{$test->scheduled_parent_test_id}}')"
                                            class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white hover:bg-blue-600"
                                        >
                                            Detail Tes
                                        </x-buttons.primary-button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
