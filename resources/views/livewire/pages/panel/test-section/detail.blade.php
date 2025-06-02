<?php

use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\DateService;
use App\Services\MyTestServices;
use Barryvdh\DomPDF\Facade\Pdf;

new #[Layout('layouts.app')] class extends Component {
    #[Locked]
    public string $testId;

    private $testServices;
    private $dateService;

    public $test;
    public $test_status;
    public array $listOfSubtest;
    public array $breadcrumbs = [];

    public function boot()
    {
        $this->testServices = new MyTestServices();
        $this->dateService = new DateService();
    }

    public function mount($id)
    {
        $this->testId = $id;
        $this->test = $this->testServices->getTestDetailById($this->testId);
        $this->test_status = $this->test->status;

        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes Anda',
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

    public function next()
    {
        $this->redirectRoute('my-test/{id}/preparation', $this->testId, navigate: true);
    }

    public function generateIQReports()
    {
        $highest_subtest = array_reduce($this->test->subtests, function ($carry, $item) {
            return $carry === null || $item->total_score > $carry->total_score ? $item : $carry;
        });

        $lowest_subtest = array_reduce($this->test->subtests, function ($carry, $item) {
            return $carry === null || $item->total_score < $carry->total_score ? $item : $carry;
        });

        $reading_comprehension = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Reading Comprehension';
        });

        $working_memory = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Working Memory';
        });

        $quantitative = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Quantitative';
        });

        $induction = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Induction';
        });

        $visualization = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Visualization';
        });

        $perceptual_speed = array_find($this->test->subtests, function ($item) {
            return $item->name === 'Perceptual Speed';
        });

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

    public function getArrayOfValidityAnswer($string)
    {
        $parts = explode('. Hasil: ', $string);
        preg_match_all('/Item (\w+) yang dipilih: (\d+)/', $parts[0], $matches, PREG_SET_ORDER);

        $result = [];
        foreach ($matches as $match) {
            $result[$match[1]] = (int) $match[2];
        }

        if (isset($parts[1])) {
            $result['Hasil'] = $parts[1];
        }
        return $result;
    }

    public function getArrayOfConsistencyAnswer($string)
    {
        $parts = explode(', Hasil: ', $string);
        preg_match_all('/(.+): (\d+)/', $parts[0], $matches, PREG_SET_ORDER);

        $result = [];
        foreach ($matches as $match) {
            $key = trim($match[1]);
            $value = (int) $match[2];
            $result[$key] = $value;
        }

        if (isset($parts[1])) {
            $result['Hasil'] = $parts[1];
        }

        return $result;
    }

    public function getArrayOfIpsativeProfile($array)
    {
        $mapped_ipsative_profile = array_map(function ($item) {
            $percentage = 0;
            if ($item === 0) {
                $percentage = 0;
            } elseif ($item === 1 || $item === -1) {
                $percentage = 10;
            } elseif ($item === 2 || $item === -2) {
                $percentage = 20;
            } elseif ($item === 3 || $item === -3) {
                $percentage = 30;
            } elseif ($item === 4 || $item === -4) {
                $percentage = 40;
            } elseif ($item === 5 || $item === -5) {
                $percentage = 50;
            } elseif ($item === 6 || $item === -6) {
                $percentage = 60;
            } elseif ($item === 7 || $item === -7) {
                $percentage = 70;
            } elseif ($item === 8 || $item === -8) {
                $percentage = 80;
            } elseif ($item === 9 || $item === -9) {
                $percentage = 90;
            } else {
                $percentage = 100;
            }

            return (object) [
                'score' => $item,
                'percentage' => $percentage,
            ];
        }, $array);

        return $mapped_ipsative_profile;
    }

    public function getArrayNormativeProfile($array)
    {
        $mapped_normative_profile = [];
        foreach ($array as $object) {
            $mapped_normative_profile[$object->code] = (object) [
                'activity_score' => $object->activity_score,
                'deviation_score' => $object->deviation_score,
                'perceived_score' => $object->perceived_score,
                'occupation_score' => $object->occupation_score,
                'gender_norms_score' => $object->gender_norms_score,
                'general_norms_score' => $object->general_norms_score,
            ];
        }

        return $mapped_normative_profile;
    }

    public function generateCareerInterestReports()
    {
        $career_interest_reports_data = [
            (object) [
                'participant_name' => $this->test->participant_name,
                'participant_age' => $this->test->participant_age,
                'participant_gender' => $this->test->participant_gender,
                'participant_education' => $this->test->participant_education,
                'normative_profile' => $this->getArrayNormativeProfile($this->test->normative_profile),
                'ipsative_profile' => $this->getArrayOfIpsativeProfile($this->test->ipsative_profile),
                'dimension_profile' => $this->test->dimension_profile,
                'validity_of_answer' => $this->getArrayOfValidityAnswer($this->test->validity_of_answer),
                'answer_consistency' => $this->getArrayOfConsistencyAnswer($this->test->answer_consistency),
            ],
        ];

        $pdf = Pdf::loadView('career-interest-reports', [
            'career_interest_reports_data' => $career_interest_reports_data,
        ]);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'Career-Interest-Reports.pdf');
    }

    public function goToTestResultPage()
    {
        if (
            str_contains($this->test->category_name, 'IQ') ||
            str_contains($this->test->category_name, 'Intelligence') ||
            str_contains($this->test->category_name, 'Intelegensi')
        ) {
            return $this->generateIQReports();
        }

        if (
            str_contains($this->test->category_name, 'Karir') ||
            str_contains($this->test->category_name, 'Minat') ||
            str_contains($this->test->category_name, 'Bakat')
        ) {
            return $this->generateCareerInterestReports();
        }
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        if ($this->test->status === 'done' || $this->test->status === 'expired') {
            $this->redirectRoute('my-test', ['t' => 'done'], navigate: true);
        } else {
            $this->redirectIntended('/my-test', navigate: true);
        }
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
                <source
                    media="(width >= 0px)"
                    srcset="{{ $test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}"
                />
                <img
                    src="{{ $test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}"
                    alt="Thumbnail - {{ $test->name }}"
                    class="h-full w-full object-cover"
                />
            </picture>
        </figure>

        <dl class="flex flex-col gap-y-4 p-5">
            <dt class="font-semibold">{{ __('Subtes') }}</dt>

            <ul class="flex flex-col">
                @foreach ($this->test->subtests as $subtest)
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
                <dt class="font-semibold">{{ __('Total Waktu') }}</dt>
                <dd>{{ $test->duration }} {{ __('Menit') }}</dd>
            </div>
        </dl>
    </article>

    <article class="col-span-8 space-y-5">
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            {{ __('Detail Tes') }}
            <hr class="w-full" />
        </h4>
        <p>
            {{ $test->description }}
        </p>
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            {{ __('Jadwal Tes') }}
            <hr class="w-full" />
        </h4>
        <blockquote class="inline-flex gap-x-5">
            <p class="inline-flex items-center">
                <x-icon-calendar-check class="h-4 w-4" />
                <span class="ml-2">{{ $this->dateService->getFormattedDates($test->start_time) }}</span>
            </p>
            <p class="inline-flex items-center">
                <x-icon-clock-5 class="h-4 w-4" />
                <span class="ml-2">
                    {{ $this->dateService->getFormattedTimes($test->start_time, $test->end_time) }}
                </span>
            </p>
            <x-badge
                name="Shift {{$test->shift}}"
                class="border-badge-outline-blue px-2 py-1 text-sm text-badge-blue"
            />

            @if ($this->test->status === 'done')
                <x-badge
                    name="{{__('Tes sudah dilakukan')}}"
                    class="border-none bg-smooth-green py-1 pl-2 pr-3 text-sm text-tertiary-green"
                    isUseIcon
                >
                    <x-icon-test-checklist class="m-auto" />
                </x-badge>
            @endif

            @if ($this->test->status === 'expired')
                <x-badge
                    name="{{__('Tes tidak dikerjakan')}}"
                    class="border-none bg-soft-red py-1 pl-2 pr-3 text-sm text-medium-red"
                    isUseIcon
                >
                    <x-icon-cross-red class="m-auto" />
                </x-badge>
            @endif
        </blockquote>
        <h4 class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium">
            {{ __('Petunjuk Umum') }}
            <hr class="w-full" />
        </h4>

        <x-technical-implementation class="text-justify" />

        @if ($this->test->status === 'available' || $this->test->status === 'available on condition')
            <div>
                <span class="text-secondary-gray">Selamat Mengerjakan!</span>
            </div>
        @endif

        <div class="flex gap-2">
            @if ($this->test->status === 'expired' || $this->test->status === 'done')
                <x-buttons.primary-button
                    type="button"
                    wire:click="backToPreviousPage"
                    class="h-[46px] bg-blue-ui px-4 py-2 text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Kembali') }}
                </x-buttons.primary-button>
            @endif

            @if ($this->test->status !== 'expired')
                @if ($this->test->test_result_status === 'published')
                    <x-buttons.primary-button
                        wire:click="goToTestResultPage"
                        class="h-[46px] bg-blue-ui px-4 py-2 text-white hover:bg-slightly-dark-blue-ui"
                    >
                        {{ __('Lihat Laporan') }}
                    </x-buttons.primary-button>
                @endif

                @if ($this->test->status !== 'done')
                    <x-buttons.primary-button
                        wire:click="next"
                        class="h-[46px] bg-blue-ui px-4 py-2 text-white hover:bg-slightly-dark-blue-ui"
                    >
                        {{ __('Lanjut') }}
                    </x-buttons.primary-button>
                @endif
            @endif
        </div>
    </article>

    <livewire:components.chat-drawer />
</section>

@script
    <script>
        if (localStorage.getItem('remainingTime') !== undefined) {
            remainingTimeAfterRefresh = JSON.parse(localStorage.getItem('remainingTime'));
            if (
                remainingTimeAfterRefresh !== null &&
                $wire.get('testId') === remainingTimeAfterRefresh.testId &&
                $wire.get('test_status') === 'done'
            ) {
                localStorage.removeItem('remainingTime');
            }
        }
    </script>
@endscript
