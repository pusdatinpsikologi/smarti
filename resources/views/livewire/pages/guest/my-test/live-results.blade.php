<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\MyTestForGuestService;
use Barryvdh\DomPDF\Facade\Pdf;

new #[Layout('layouts.guest')] class extends Component {
    private $testServices;
    public $testId;
    public $test;
    public array $listOfSubtest;
    public $breadcrumbs = [];

    public function boot()
    {
        $this->testServices = new MyTestForGuestService();
    }

    public function mount($id)
    {
        $this->testId = $id;
        $this->test = $this->testServices->getTestResultById($this->testId);
        $this->listOfSubtest = $this->test->subtests;

        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes Anda',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => $this->test->category_name,
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    public function goToFeedbackPage()
    {
        $this->redirectRoute('my-test/{id}/feedback', $this->testId, navigate: true);
    }

    public function generateIQReports()
    {
        $highest_subtest = array_reduce($this->test->subtests, function ($carry, $item) {
            return $carry === null || $item->total_score > $carry->total_score ? $item : $carry;
        });

        $lowest_subtest = array_reduce($this->test->subtests, function ($carry, $item) {
            return $carry === null || $item->total_score < $carry->total_score ? $item : $carry;
        });

        $reading_comprehension = array_values(
            array_filter($this->test->subtests, function ($item) {
                return $item->name === 'Reading Comprehension';
            }),
        );

        $working_memory = array_values(
            array_filter($this->test->subtests, function ($item) {
                return $item->name === 'Working Memory';
            }),
        );

        $quantitative = array_values(
            array_filter($this->test->subtests, function ($item) {
                return $item->name === 'Quantitative';
            }),
        );

        $induction = array_values(
            array_filter($this->test->subtests, function ($item) {
                return $item->name === 'Induction';
            }),
        );

        $visualization = array_values(
            array_filter($this->test->subtests, function ($item) {
                return $item->name === 'Visualization';
            }),
        );

        $perceptual_speed = array_values(
            array_filter($this->test->subtests, function ($item) {
                return $item->name === 'Perceptual Speed';
            }),
        );

        $iq_reports_data = [
            (object) [
                'participant_name' => $this->test->participant_name,
                'participant_birthdate' => $this->test->participant_birthdate,
                'actual_date' => $this->test->actual_date,
                'participant_age' => $this->test->participant_age,
                'participant_gender' => $this->test->participant_gender,
                'participant_education' => $this->test->participant_education,
                'total_score' => $this->test->total_score,
                'interpretation' => $this->test->interpretation,
                'reading_comprehension' => $reading_comprehension,
                'working_memory' => $working_memory,
                'quantitative' => $quantitative,
                'induction' => $induction,
                'visualization' => $visualization,
                'perceptual_speed' => $perceptual_speed,
                'highest_subtest' => $highest_subtest,
                'lowest_subtest' => $lowest_subtest,
            ],
        ];

        $pdf = Pdf::loadView('iq-reports', ['iq_reports_data' => $iq_reports_data]);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'IQ-Reports.pdf');
    }
};
?>

<section class="flex w-full flex-col gap-8 p-10">
    <blockquote class="col-span-12 mb-0.5">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-px text-3xl font-bold text-black-ui">Hasil Tes</h2>
    </blockquote>

    <div class="flex gap-20">
        <article class="flex w-[25%] max-w-[25%] flex-col gap-4 pt-8">
            <h4 class="text-base font-semibold">Subtest</h4>

            <ul class="w-full">
                @foreach ($this->listOfSubtest as $item)
                    <li class="w-full items-center border-b px-4 py-2 text-sm font-medium">
                        <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                        {{ $item->name }}
                    </li>
                @endforeach
            </ul>

            <p>
                Jumlah Soal :
                <strong class="font-semibold">{{ $test->total_question }} Soal</strong>
            </p>
            <p>
                Total Waktu :
                <strong class="font-semibold">{{ $test->duration }} menit</strong>
            </p>
        </article>

        @if (str_contains($this->test->category_name, 'IQ') || str_contains($this->test->category_name, 'Intelligence') || str_contains($this->test->category_name, 'Intelegensi'))
            @if ($this->test->total_valid_subtest === 0)
                <div
                    class="flex w-full flex-col items-center justify-center gap-y-4 rounded-[20px] border border-soft-grey bg-white text-black-ui"
                >
                    <p class="text-2xl">Nilai Tes tidak tersedia</p>
                    <p class="w-[371px] max-w-[371px] text-center text-secondary-gray">
                        Maaf, usia peserta tidak masuk pada kriteria tes sehingga tes tidak dapat dikalkulasikan
                        penilaiannya.
                    </p>
                </div>
            @endif

            @if ($this->test->total_valid_subtest > 0)
                <div class="w-[50%] max-w-[50%]">
                    <ul class="overflow-hidden rounded-xl border">
                        @foreach ($this->listOfSubtest as $item)
                            <li class="flex items-center justify-start gap-x-2 px-4 py-3 odd:bg-white even:bg-gray-50">
                                <span class="grid place-items-center rounded-full bg-teal-100 p-[5px]">
                                    <x-icon-check class="h-4 w-4 text-teal-800" />
                                </span>
                                <p class="inline-flex w-full items-center text-base font-medium text-black-ui">
                                    {{ $item->name }}
                                    <span class="ml-auto text-xl font-semibold">
                                        {{ $item->total_score }}
                                    </span>
                                </p>
                            </li>
                        @endforeach
                    </ul>

                    <div class="my-7 flex items-center gap-x-16">
                        <h4 class="text-nowrap text-lg font-medium">Hasil Tes Anda</h4>
                        <hr class="w-full" />
                    </div>

                    <fieldset class="rounded-xl border bg-white p-5 text-center shadow-text-input">
                        <h6 class="text-[50px] font-semibold leading-none text-blue-600">{{ $test->total_score }}</h6>
                        <p class="text-lg font-normal">{{ $test->interpretation }}</p>
                    </fieldset>

                    <div class="flex gap-[10px]">
                        <x-buttons.primary-button
                            wire:click="generateIQReports"
                            class="transition-300 mt-7 bg-blue-ui px-4 py-3 text-white hover:bg-slightly-dark-blue-ui"
                        >
                            {{ __('Lihat Laporan') }}
                        </x-buttons.primary-button>

                        <x-buttons.primary-button
                            class="mt-7 bg-yellow-ui px-4 py-3 hover:bg-yellow-400"
                            wire:click="goToFeedbackPage"
                        >
                            {{ __('Berikan Tanggapan') }}
                        </x-buttons.primary-button>
                    </div>
                </div>
            @endif
        @endif

        @if (str_contains($this->test->category_name, 'Minat') || str_contains($this->test->category_name, 'Karir') || str_contains($this->test->category_name, 'Bakat'))
            <div class="w-[60%] max-w-[60%]">
                <div class="rounded-xl border border-soft-grey">
                    @foreach ($this->test->dimension_profile as $item)
                        <div
                            class="grid grid-cols-12 gap-x-4 px-4 py-3 first:rounded-tl-xl first:rounded-tr-xl last:rounded-bl-xl last:rounded-br-xl odd:bg-white even:bg-gray-50"
                        >
                            <div class="col-span-8">
                                <div class="flex gap-2">
                                    <div class="rounded-full bg-teal-100 p-[5px]">
                                        <x-icon-check class="h-4 w-4 text-teal-800" />
                                    </div>
                                    <p class="w-full items-center text-lg font-medium text-black-ui">
                                        {{ $item->name }}
                                    </p>
                                </div>
                                <p class="pl-9 text-justify text-sm tracking-tight text-secondary-gray">
                                    {{ $item->description }}
                                </p>
                            </div>
                            <div class="my-auto mr-5 h-16 border-r"></div>
                            <div
                                class="col-span-2 my-auto h-4 w-full overflow-hidden rounded-full border border-[#C9E0F2] bg-[#E2F2FF]"
                            >
                                <div
                                    class="h-full w-[50%] rounded-full bg-blue-ui"
                                    style="width: {{ $item->score == 0 ? 0 . 'px' : $item->score . '%' }}"
                                ></div>
                            </div>
                            <p class="m-auto text-xl font-semibold">
                                {{ $item->score }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="my-7 flex items-center gap-x-8">
                    <h4 class="text-nowrap text-lg font-medium">Hasil Tes Anda</h4>
                    <hr class="w-full" />
                </div>

                <fieldset class="rounded-xl border bg-white p-5 shadow-text-input">
                    <p class="font-normal text-secondary-gray">
                        Hasil diatas menginformasikan minat pada jenis pekerjaan yang lebih Anda minati, detail hasil
                        dapat dilihat pada laporan (jika laporan tersedia).
                    </p>
                </fieldset>

                <div class="flex gap-[10px]">
                    <x-buttons.primary-button
                        class="transition-300 mt-7 bg-blue-ui px-4 py-3 text-white hover:bg-slightly-dark-blue-ui"
                    >
                        {{ __('Lihat Laporan') }}
                    </x-buttons.primary-button>

                    <x-buttons.primary-button class="mt-7 bg-yellow-ui px-4 py-3" wire:click="goToFeedbackPage">
                        {{ __('Berikan Tanggapan') }}
                    </x-buttons.primary-button>
                </div>
            </div>
        @endif
    </div>
</section>

@script
    <script>
        const jsConfetti = new JSConfetti();
        jsConfetti.addConfetti();
    </script>
@endscript
