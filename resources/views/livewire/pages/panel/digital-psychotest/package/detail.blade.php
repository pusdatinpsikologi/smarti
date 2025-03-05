<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Route;
use App\Services\DateService;
use App\Services\DigitalPsychotestService;
use App\Services\PurchasedTestServices;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    #[Locked]
    public string $testId;

    private $dateService;
    private $digitalPsychotestService;
    private $purchasedTestService;

    public $test;
    public $breadcrumbs = [];
    public $isDetailModalOpen = false;
    public $scheduled_test;

    public function boot(
        DigitalPsychotestService $digitalPsychotestService,
        DateService $dateService,
        PurchasedTestServices $purchasedTestService,
    ) {
        $this->digitalPsychotestService = $digitalPsychotestService;
        $this->dateService = $dateService;
        $this->purchasedTestService = $purchasedTestService;
    }

    public function mount($id)
    {
        if (Session::has('invoice_id')) {
            Session::forget('invoice_id');
        }

        $this->testId = $id;
        $this->test = $this->digitalPsychotestService->getTestPackageDetailById($this->testId);

        $this->breadcrumbs = [
            (object) [
                'name' => 'Psikotes Digital',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detail',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    public function showScheduleDetailModal(string $scheduled_test_id)
    {
        $this->isDetailModalOpen = true;
        $this->scheduled_test = array_values(
            array_filter($this->test->list_scheduled_test, function ($item) use ($scheduled_test_id) {
                return $item->id === $scheduled_test_id;
            }),
        )[0];

        return $this->scheduled_test;
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/digital-psychotest', navigate: true);
    }

    public function buy()
    {
        $this->redirectRoute('digital-psychotest/package/{id}/detail/confirmation', $this->testId, navigate: true);
    }

    public function getScheduledDate($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    public function getScheduledTime($start_time, $end_time)
    {
        return $this->dateService->getFormattedTimes($start_time, $end_time);
    }
};
?>

<section
    class="grid grid-cols-12 gap-10 p-5"
    x-data="{ isDetailModalOpen: $wire.entangle('isDetailModalOpen') }"
    :class="isDetailModalOpen && 'overflow-hidden max-h-screen'"
>
    <blockquote class="col-span-12">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">{{ ucfirst($this->test->name) }}</h2>
    </blockquote>

    <article class="col-span-4">
        <figure class="overflow-clip rounded-xl">
            <picture>
                <source
                    media="(width >= 0px)"
                    srcset="
                        {{ $test->thumbnail === null || $test->thumbnail === '' ? '/private/companies/company_default_thumbnail.jpg' : $test->thumbnail }}
                    "
                />
                <img
                    class="h-auto w-full object-cover"
                    src="{{ $test->thumbnail === null || $test->thumbnail === '' ? '/private/companies/company_default_thumbnail.jpg' : $test->thumbnail }}"
                    alt="Thumbnail - {{ $test->name }}"
                />
            </picture>
        </figure>

        <dl class="flex flex-col gap-y-4 p-5">
            <dt class="font-semibold">{{ __('Jenis Tes') }}</dt>

            <ul class="flex flex-col">
                @foreach ($this->test->list_scheduled_test as $key => $scheduled_test)
                    <div
                        wire:click="showScheduleDetailModal('{{ $scheduled_test->id }}')"
                        class="transition-300 mb-[10px] w-full cursor-pointer overflow-hidden rounded-lg bg-white px-3 py-[5px] outline outline-[1px] outline-[#D4E5F5] hover:bg-gray-100"
                    >
                        <p class="mb-[5px] truncate text-sm font-medium">{{ $scheduled_test->name }}</p>
                        <div class="inline-flex items-center">
                            <x-icon-calendar-check-2 class="h-[13.3px] w-[13.3px]" />
                            <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                {{ $this->dateService->getFormattedDates($scheduled_test->start_time) }}
                            </p>
                        </div>
                        <div class="ms-[15px] inline-flex items-center">
                            <x-icon-clock-5 class="h-[13.3px] w-[13.3px]" />
                            <p class="ms-[5px] text-[10px] font-medium text-light-grey">
                                {{ $this->dateService->getFormattedTimes($scheduled_test->start_time, $scheduled_test->end_time) }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </ul>

            <div>
                <dt class="font-semibold">{{ __('Total Waktu') }}</dt>
                <dd>± {{ $test->total_duration }} {{ __('Menit') }}</dd>
            </div>
        </dl>
    </article>

    <article class="col-span-8 space-y-7">
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            {{ __('Detail Paket') }}
            <hr class="w-full" />
        </h4>
        <p class="text-gray-500">{!! substr($test->description, 0, 100) !!}</p>
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            {{ __('Petunjuk Umum') }}
            <hr class="w-full" />
        </h4>
        <x-technical-implementation />

        <div class="flex flex-row items-end gap-x-7">
            <blockquote class="text-left">
                <p class="text-xl font-semibold text-blue-ui">
                    @currency($test->price)
                </p>
                <p class="text-[9px] italic text-gray-500">{{ __('Belum termasuk Ppn 10%') }}</p>
            </blockquote>
            <div>
                <x-buttons.primary-button
                    class="transition-300 bg-blue-ui px-8 py-2 text-white hover:bg-slightly-dark-blue-ui"
                    type="button"
                    wire:click="buy"
                >
                    {{ __('Beli') }}
                </x-buttons.primary-button>

                <x-buttons.primary-button
                    class="transition-300 h-fit border-none px-8 py-2 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                    wire:click="backToPreviousPage"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        </div>
    </article>

    <article
        id="detail-modal"
        class="absolute left-0 top-0 z-10 hidden max-h-fit min-h-screen w-full place-items-center bg-black/30"
        x-bind:class="{ 'hidden': ! isDetailModalOpen, 'grid': isDetailModalOpen }"
        x-show="isDetailModalOpen"
    >
        @if (! empty($this->scheduled_test))
            <div
                class="grid w-[calc(100%-48px)] max-w-screen-lg grid-cols-12 gap-x-8 rounded-[20px] bg-white px-6 py-5 drop-shadow-sm"
                x-on:click.away="isDetailModalOpen = !isDetailModalOpen"
            >
                <div class="col-span-4">
                    <figure class="overflow-clip rounded-xl">
                        <picture>
                            <source
                                media="(width >= 0px)"
                                srcset="
                                    {{ $this->scheduled_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}
                                "
                            />
                            <img
                                src="{{ $this->scheduled_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}"
                                alt="Thumbnail - {{ $this->scheduled_test->name }}"
                                width="100%"
                            />
                        </picture>
                    </figure>

                    <dl class="flex flex-col gap-y-4 p-5">
                        <dt class="font-semibold">{{ __('Subtes') }}</dt>

                        <ul class="flex flex-col">
                            @foreach ($this->scheduled_test->subtests as $key => $subtest)
                                <li
                                    class="!my-0 inline-flex items-center gap-x-2 text-wrap border-b px-4 py-2 text-sm"
                                    wire:key="{{ $subtest->id }}"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                    {{ $subtest->name }}
                                </li>
                            @endforeach
                        </ul>

                        <div class="flex flex-col gap-2">
                            <dt class="font-semibold">{{ __('Total Waktu') }}</dt>

                            <dd class="text-sm">{{ $this->scheduled_test->duration }} {{ __('Menit') }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="col-span-8">
                    <h2 class="leading mt-3 font-quicksand text-3xl font-bold text-black-ui">
                        {{ $this->scheduled_test->name }}
                    </h2>

                    <div class="flex flex-col gap-y-5">
                        <h4 class="mt-6 inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
                            {{ __('Detail Tes') }}
                            <hr class="w-full" />
                        </h4>
                        <div class="h-[100px] overflow-auto">
                            <p class="text-sm text-gray-500">
                                {{ $this->scheduled_test->description }}
                            </p>
                        </div>
                        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
                            {{ __('Jadwal Tes') }}
                            <hr class="w-full" />
                        </h4>
                        <blockquote class="inline-flex gap-x-5 text-sm">
                            <p class="inline-flex items-center">
                                <x-icon-calendar-check class="h-4 w-4" />
                                <span class="ml-2">
                                    {{ $this->getScheduledDate($this->scheduled_test->start_time) }}
                                </span>
                            </p>
                            <p class="inline-flex items-center">
                                <x-icon-clock-5 class="h-4 w-4" />
                                <span class="ml-2">
                                    {{ $this->getScheduledTime($this->scheduled_test->start_time, $this->scheduled_test->end_time) }}
                                </span>
                            </p>
                        </blockquote>

                        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
                            {{ __('Teknis Pelaksanaan') }}
                            <hr class="w-full" />
                        </h4>
                        <x-technical-implementation class="text-sm" />
                    </div>
                </div>
            </div>
        @endif
    </article>
    <livewire:components.chat-drawer />
</section>
