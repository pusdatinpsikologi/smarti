<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\DigitalPsychotestService;
use App\Services\DateService;
use Livewire\Attributes\Locked;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat\NumberFormatter;

new #[Layout('layouts.app')] class extends Component {
    #[Locked]
    public string $testId;

    private $dateService;
    private $digitalPsychotestService;
    public $test;
    public $breadcrumbs = [];

    public function boot(DigitalPsychotestService $digitalPsychotestService, DateService $dateService)
    {
        $this->digitalPsychotestService = $digitalPsychotestService;
        $this->dateService = $dateService;
    }

    public function mount($id)
    {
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
        $this->redirectRoute('digital-psychotest/{id}/detail/confirmation', $this->testId, navigate: true);
    }

    public function getScheduledDate($date)
    {
        return $this->dateService->getFormattedDates($date);
    }

    public function getScheduledTime($start_time, $end_time)
    {
        return $this->dateService->getFormattedTimes($start_time, $end_time);
    }
}; ?>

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
                <source media="(width >= 0px)" srcset="{{ $test->thumbnail }}" />
                <img src="{{ $this->test->thumbnail }}" alt="Thumbnail - {{ $test->name }}" />
            </picture>
        </figure>

        <dl class="flex flex-col gap-y-4 p-5">
            <dt class="font-semibold">Subtest</dt>

            <ul class="flex flex-col">
                @foreach ($test->subtests as $key => $subtest)
                    <li
                        class="!my-0 inline-flex items-center gap-x-2 text-nowrap border-b px-4 py-2"
                        wire:key="{{ $subtest->id }}"
                    >
                        <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                        {{ $subtest->name }}
                    </li>
                @endforeach
            </ul>

            <dt class="font-semibold">Total Waktu</dt>

            <dd>{{ $test->duration }} menit</dd>
        </dl>
    </article>

    <article class="col-span-8 space-y-7">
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

            <x-badge name="Shift 1" class="px-3 py-1" />
        </blockquote>
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            Teknis Pelaksanaan
            <hr class="w-full" />
        </h4>
        <ol class="ml-5 list-decimal text-tertiary-gray">
            <li>Mohon gunakan browser Mozilla Firefox atau Google Chrome versi terbaru.</li>
            <li>
                Spesifikasi minimum Laptop/PC
                <ul class="ml-4 list-disc">
                    <li>Prosessor Core i3/setara</li>
                    <li>RAM 4GB</li>
                </ul>
            </li>
            <li>Mohon tutup tab lain pada browser yang aktif.</li>
            <li>Mohon tutup aplikasi lain, seperti Microsoft Office, Adobe, zoom.</li>
            <li>Pastikan koneksi internet dan jaringan dalam kondisi stabil.</li>
            <li>
                Tiap Subtes memiliki batasan waktu. Jawaban akan auto submit dan berlanjut pada subtes berikutnya, jika
                waktu pengerjaan Subtes melewati batas waktu yang ditentukan.
            </li>
        </ol>

        <div class="flex flex-row items-end gap-x-7">
            <blockquote class="text-left">
                <p class="text-xl font-semibold text-blue-ui">
                    @currency($test->price)
                </p>
                <p class="text-[9px] italic text-gray-500">Belum termasuk Ppn 10%</p>
            </blockquote>
            <x-buttons.primary-button class="px-8 py-2 text-white" type="button" wire:click="buy">
                Beli
            </x-buttons.primary-button>
        </div>
    </article>
</section>
