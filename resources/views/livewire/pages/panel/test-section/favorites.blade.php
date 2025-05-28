<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\FavoriteTestService;
use App\Services\MyTestServices;
use Livewire\Attributes\On;
use App\Services\DateService;
use App\Services\DigitalPsychotestService;

new #[Layout('layouts.app')] class extends Component {
    private $favorite_test_service;
    private $myTestService;
    public $favoriteTests = [];
    public $fillColor = [];
    public $test_is_ended = false;

    public function boot()
    {
        $this->favorite_test_service = new FavoriteTestService();
        $this->digital_psychotest_service = new DigitalPsychotestService();
        $this->dateService = new DateService();
        $this->myTestService = new MyTestServices();
    }

    public function mount()
    {
        $this->favoriteTests = $this->favorite_test_service->getAllFavoriteTest();
        $this->setFillFavorite();
    }

    public function checkEndTest($end_time)
    {
        $this->test_is_ended = $this->myTestService->checkEndTest($end_time);
        return $this->test_is_ended;
    }

    public function setFillFavorite()
    {
        if (! empty($this->favoriteTests)) {
            foreach ($this->favoriteTests as $index => $test) {
                $this->fillColor[$index] = $test->is_favorite ? '#1982D2' : 'none';
            }
        }
    }

    #[On('search something')]
    function search(string $query)
    {
        $all_tests = $this->favoriteTests = $this->favorite_test_service->getAllFavoriteTest();

        $filtered_tests = array_filter($all_tests, function ($item) use ($query) {
            return strpos(strtolower($item->name), strtolower($query)) !== false;
        });

        $this->favoriteTests = $filtered_tests;
    }

    public function getScheduledDates($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    public function getScheduledTimes($start_time, $end_time)
    {
        return $this->dateService->getFormattedTimes($start_time, $end_time);
    }

    public function setFavoriteTest(bool $is_package, string $testId)
    {
        if ($is_package) {
            $isFavorite = $this->digital_psychotest_service->setFavoriteTestPackage($testId);
            $this->dispatch(
                'show-toast-success',
                title: __('Paket Tes'),
                description: __('Paket Tes berhasil dihapus dari Favorit!'),
            );
        }

        if (! $is_package) {
            $isFavorite = $this->digital_psychotest_service->setFavoriteTest($testId);
            $this->dispatch(
                'show-toast-success',
                title: __('Tes'),
                description: __('Tes berhasil dihapus dari Favorit!'),
            );
        }

        $this->favoriteTests = $this->favorite_test_service->getAllFavoriteTest();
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
};
?>

<div class="flex h-screen w-full flex-col gap-[30px] overflow-y-auto pl-8">
    <div>
        <h2 class="py-8 font-quicksand text-3xl font-bold">{{ __('Tes Favorit Anda') }}</h2>
        <div class="flex h-auto w-full">
            <livewire:components.search placeholder="{{ __('Cari Nama Tes') }}" />
        </div>
    </div>

    <x-toast-success />

    <main class="flex h-full w-full flex-1 flex-col">
        @if (empty($this->favoriteTests))
            <x-flex-empty-data-ui
                message="{{ __('Anda belum memiliki Tes Favorit') }}"
                :icon="'not-found'"
                btnMsg="{{ __('Lihat Psikotes Digital Lainnya') }}"
                :btnLink="'/digital-psychotest'"
            />
        @endif

        @if (! empty($this->favoriteTests))
            <div class="flex gap-[30px]">
                @foreach ($this->favoriteTests as $index => $test)
                    <div
                        class="flex w-[316px] flex-col overflow-hidden rounded-lg border bg-white"
                        wire:key="{{ $test->id }}"
                    >
                        <div class="h-[200px] w-full">
                            <img
                                src="{{ $test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}"
                                alt="thumbnail test"
                                class="h-full w-full object-cover"
                            />
                        </div>

                        <div class="flex flex-1 flex-col gap-y-[16px] p-[20px]">
                            <div class="flex justify-between">
                                <h1 class="text-base font-semibold">
                                    {{ $test->name }}
                                </h1>
                                <button wire:click="setFavoriteTest('{{ $test->is_package }}', '{{ $test->id }}')">
                                    <x-bookmark-svg
                                        stroke="#1982D2"
                                        fill="{{ $fillColor[$index] }}"
                                        width="20px"
                                        height="20px"
                                        cursor="default"
                                    />
                                </button>
                            </div>

                            @if ($test->is_package)
                                <p class="text-sm font-normal">
                                    Paket Psikotest untuk {{ $test->name }} ini terdiri dari
                                    {{ count($test->list_scheduled_test) }} jenis tes.
                                </p>
                                @foreach ($test?->list_scheduled_test as $item)
                                    <div
                                        class="mb-[5px] w-full overflow-hidden rounded-lg bg-[#F7FBFF] px-3 py-[5px] outline-none outline outline-[#D4E5F5]"
                                    >
                                        <p class="mb-[5px] truncate text-sm font-medium">{{ $item->name }}</p>
                                        <div class="inline-flex items-center">
                                            <x-icon-calendar-check-2 class="h-[13.3px] w-[13.3px]" />
                                            <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                                {{ $this->getScheduledDates($item->start_date) }}
                                            </p>
                                        </div>
                                        <div class="ms-[15px] inline-flex items-center">
                                            <x-icon-clock-5 class="h-[13.3px] w-[13.3px]" />
                                            <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                                {{ $this->getScheduledTimes($item->start_date, $item->end_date) }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach

                                <hr />
                            @else
                                <p class="text-sm font-normal">
                                    {{ substr($test->description, 0, 100) }}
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
                                        name="Shift {{$test->shift}}"
                                        class="border-badge-outline-blue px-3 py-1 text-xs text-badge-blue"
                                    />
                                </div>
                                <div class="h-[1px] w-full bg-gray-200"></div>
                            @endif

                            @if (! isset($test->price))
                                <a href="/my-test/{{ $test->id }}/detail" wire:navigate>
                                    <x-buttons.primary-button
                                        type="button"
                                        :disabled="false"
                                        class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                                    >
                                        Mulai Test
                                    </x-buttons.primary-button>
                                </a>
                            @else
                                <div class="flex flex-1 items-center justify-between gap-2 font-bold">
                                    <div>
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
                                                {{ __('Belum termasuk Ppn 10%') }}
                                            </i>
                                        @endif
                                    </div>

                                    <x-buttons.primary-button
                                        type="button"
                                        disabled="{{ $this->checkEndTest($test->end_time) }}"
                                        wire:click="moveToPageDetail('{{$test->is_package ? 'package' : 'regular'}}', '{{$test->is_package ? $test->id : $test->scheduled_test_parent_id}}')"
                                        class="transition-300 h-fit w-auto rounded-lg bg-blue-ui px-4 py-3.5 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                                    >
                                        {{ __('Detail Tes') }}
                                    </x-buttons.primary-button>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>
    <livewire:components.chat-drawer />
</div>
