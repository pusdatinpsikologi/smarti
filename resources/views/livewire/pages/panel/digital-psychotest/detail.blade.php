<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use App\Services\DigitalPsychotestService;
use App\Services\PurchasedTestServices;
use App\Services\DateService;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    #[Locked]
    public string $testId;

    private $dateService;
    private $digitalPsychotestService;
    private $purchasedTestService;

    public $test;
    public $breadcrumbs = [];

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
        $this->test = $this->digitalPsychotestService->getTestDetailById($this->testId);

        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes Tersedia',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detil',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/digital-psychotest', navigate: true);
    }

    public function buy()
    {
        if ($this->test->price_category === 'free') {
            $this->purchasedTestService->createPurchasedTestForFree($this->testId, 1, $this->test->name);
            return $this->redirectRoute('digital-psychotest/{id}/detail/status', $this->testId, navigate: true);
        }

        if ($this->test->price_category === 'paid') {
            return $this->redirectRoute('digital-psychotest/{id}/detail/confirmation', $this->testId, navigate: true);
        }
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

<section class="grid grid-cols-12 gap-10 p-5">
    <blockquote class="col-span-12">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            {{ $test->name }}
        </h2>
    </blockquote>

    <article class="col-span-4">
        <figure class="overflow-clip rounded-xl">
            <picture>
                <source
                    media="(width >= 0px)"
                    srcset="{{ $test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}"
                />
                <img
                    src="{{ $this->test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}"
                    alt="Thumbnail - {{ $test->name }}"
                    class="h-full w-full object-cover"
                />
            </picture>
        </figure>

        <dl class="mw flex flex-col gap-y-4 p-5">
            <dt class="font-semibold">Subtest</dt>

            <ul class="flex flex-col">
                @foreach ($test->subtests as $key => $subtest)
                    <li
                        class="!my-0 inline-flex items-center gap-x-2 text-wrap border-b px-4 py-2 text-sm"
                        wire:key="{{ $subtest->id }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                        {{ $subtest->name }}
                    </li>
                @endforeach
            </ul>

            <div>
                <dt class="font-semibold">Total Waktu</dt>
                <dd>{{ $test->duration }} menit</dd>
            </div>
        </dl>
    </article>

    <article class="col-span-8 space-y-5">
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            Detil Tes
            <hr class="w-full" />
        </h4>
        <p class="text-gray-500">
            {{ $test->description }}
        </p>
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            Jadwal Tes
            <hr class="w-full" />
        </h4>
        <blockquote class="inline-flex gap-x-5">
            <p class="inline-flex items-center">
                <x-icon-calendar-check class="h-4 w-4" />
                <span class="ml-2">{{ $this->getScheduledDate($test->start_time) }}</span>
            </p>
            <p class="inline-flex items-center">
                <x-icon-clock-5 class="h-4 w-4" />
                <span class="ml-2">{{ $this->getScheduledTime($test->start_time, $test->end_time) }}</span>
            </p>

            <x-badge
                name="Shift {{ $test->shift }}"
                class="text-nowrap border-badge-outline-blue px-2.5 py-1.5 text-xs text-badge-blue"
            />
        </blockquote>
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            Teknis Pelaksanaan
            <hr class="w-full" />
        </h4>
        <x-technical-implementation />

        <div class="flex flex-row items-end gap-x-7">
            <blockquote class="text-left">
                <p class="text-xl font-semibold text-blue-ui">
                    @currency($test->price)
                </p>
                <p class="text-[9px] italic text-gray-500">Belum termasuk Ppn 10%</p>
            </blockquote>
            <div>
                <x-buttons.primary-button
                    class="bg-blue-ui px-8 py-2 text-white hover:bg-slightly-dark-blue-ui"
                    type="button"
                    wire:click="buy"
                >
                    Beli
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
</section>
