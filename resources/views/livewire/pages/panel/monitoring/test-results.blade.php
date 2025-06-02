<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Locked;
use App\Services\MyTestServices;
use App\Services\MyTestForGuestService;
use App\Services\DateService;
use App\Services\UserPermissionsService;
use Barryvdh\DomPDF\Facade\Pdf;

new #[Layout('layouts.app')] class extends Component {
    private $testServices;
    private $testGuestServices;
    private $dateService;
    private $userPermissionService;
    private $testMonitoringService;

    #[Locked]
    public string $purchasedTestId;

    #[Locked]
    public string $testId;

    public $test;
    public $subtest;
    public $content;
    public $breadcrumbs = [];

    public $attachment;
    public $isShowAttachment = false;
    public $showDownloadReport = false;
    public $showPublishModal = false;

    public $UIAdmin;

    public function boot()
    {
        $this->testServices = new MyTestServices();
        $this->dateService = new DateService();
        $this->userPermissionService = new UserPermissionsService();
        $this->testGuestServices = new MyTestForGuestService();
    }

    public function mount($id, $testId)
    {
        $this->purchasedTestId = $id;
        $this->testId = $testId;

        $this->breadcrumbs = [
            (object) [
                'name' => 'Monitoring Tes',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Detail',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->test = $this->testServices->getTestResultDetailById($this->testId);
        $this->subtest = $this->test->subtests;

        if (
            str_contains($this->test->category_name, 'IQ') ||
            str_contains($this->test->category_name, 'Intelligence') ||
            str_contains($this->test->category_name, 'Intelegensi')
        ) {
            $this->content = $this->test->interpretation_details;
        }

        $this->UIAdmin = $this->userPermissionService->checkUserRole(['Super Admin', 'Admin', 'Staff']);
        $this->showDownloadReport = $this->test->status === 'done' ? true : false;
    }

    public function redirectToResults($testId)
    {
        $this->redirectRoute(
            'monitoring/{id}/detail/{testId}/results',
            [$this->purchasedTestId, $testId],
            navigate: true,
        );
    }

    public function cancel()
    {
        $this->redirectRoute('monitoring/{id}/detail', [$this->purchasedTestId], navigate: true);
    }

    public function goToFeedbackPage()
    {
        $this->redirectRoute(
            'monitoring/{id}/test/{testId}/feedback-readonly',
            [$this->purchasedTestId, $this->testId],
            navigate: true,
        );
    }

    public function updateInterpretation()
    {
        $this->testServices->updateIntelligenceTestInterpretation($this->testId, $this->content);
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/monitoring', navigate: true);
    }

    public function publishTestResult()
    {
        $this->showPublishModal = true;
    }

    #[On('confirm')]
    public function confirm(bool|string $close)
    {
        if ($close === 'close') {
            $this->showPublishModal = false;
            return;
        }

        if ($close === true) {
            if (! $this->test->is_guest) {
                $this->testServices->publishTestResult($this->testId);
                $this->dispatch(
                    'show-toast-success',
                    title: 'Hasil tes',
                    description: 'Hasil tes berhasil dipublikasikan',
                );
            }

            if ($this->test->is_guest) {
                $this->testGuestServices->publishTestResult($this->testId);
                $this->dispatch('show-toast-success', title: 'Hasil tes', description: 'Hasil tes berhasil dikirimkan');
            }
        }

        $this->showPublishModal = false;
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

        $actual_date_object = new DateTime($this->test->actual_start_time);
        $iq_reports_data = [
            (object) [
                'participant_name' => $this->test->user_name,
                'participant_birthdate' => $this->test->user_birthdate,
                'actual_date' => $actual_date_object->format('d/m/Y'),
                'participant_age' => $this->test->user_age,
                'participant_gender' => $this->test->user_gender,
                'participant_education' => $this->test->user_education,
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
                'participant_name' => $this->test->user_name,
                'participant_age' => $this->test->user_age,
                'participant_gender' => $this->test->user_gender,
                'participant_education' => $this->test->user_education,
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

    public function generateGeneralReport()
    {
        $actual_date_object = new DateTime($this->test->actual_start_time);
        $general_reports_data = [
            (object) [
                'participant_name' => $this->test->user_name,
                'participant_birthdate' => $this->test->user_birthdate,
                'actual_date' => $actual_date_object->format('d/m/Y'),
                'participant_age' => $this->test->user_age,
                'participant_gender' => $this->test->user_gender,
                'participant_education' => $this->test->user_education,
                'test_name' => $this->test->name,
                'subtests' => $this->test->subtests,
            ],
        ];

        $pdf = Pdf::loadView('general-report', ['general_reports_data' => $general_reports_data]);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->stream();
        }, 'General-Reports.pdf');
    }

    public function downloadReport()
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

        return $this->generateGeneralReport();
    }
};
?>

<div class="flex flex-col gap-4 px-8 py-8">
    <x-toast-success />
    <section class="grid grid-cols-12 gap-10">
        <blockquote class="col-span-12 space-y-2">
            <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

            <div>
                <div class="flex w-full gap-4">
                    <h2 class="leading text-3xl font-bold text-black-ui">{{ ucfirst($test->user_name) }}</h2>
                    <div class="flex items-center">
                        <x-badge
                            name="{{ ucfirst($test->user_gender) }} - {{$test->user_age}} Tahun"
                            class="border-none bg-soft-blue px-2 py-[6px] text-xs text-badge-blue"
                        />
                    </div>
                </div>
                <menu class="mt-6 flex items-start gap-x-16">
                    <li class="flex-1 space-y-4">
                        <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                            {{ __('Detail Informasi') }}
                            <hr class="ml-4 w-full" />
                        </h6>

                        <div class="flex items-center justify-between">
                            <ul class="space-y-2">
                                <li class="flex items-center gap-x-2 text-sm">
                                    <x-icon-file-check-2 />
                                    {{ __('Kode Tes') }} : {{ $test->code }}
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="flex-1 space-y-4">
                        <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                            {{ __('Jadwal Tes') }}
                            <hr class="ml-4 w-full" />
                        </h6>

                        <div class="flex items-center justify-between">
                            <ul class="space-y-2 text-sm">
                                <li class="flex items-center gap-x-2">
                                    <x-icon-calendar-check-2 />
                                    {{ $this->dateService->getFormattedDates($test->start_date) }}
                                </li>
                                <li class="flex items-center gap-x-2">
                                    <x-icon-clock-5 />
                                    {{ __('Mulai Tes') }}:
                                    {{ $this->dateService->getFormattedSingleTimes($test->actual_start_time) }}
                                </li>
                                <li class="flex items-center gap-x-2">
                                    <x-icon-clock-5 />
                                    {{ __('Selesai Tes') }}:
                                    {{ $this->dateService->getFormattedSingleTimes($test->actual_end_time) }}
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="flex-1 space-y-4">
                        <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-800">
                            {{ __('Status') }}
                            <hr class="ml-4 w-full" />
                        </h6>

                        <div class="flex flex-col gap-2">
                            <div class="flex items-center gap-x-2 border-b border-gray-200 pb-2 text-sm">
                                @if ($this->test->status == 'done')
                                    <x-icon-done-badge />
                                    {{ __('Telah Mengerjakan') }}
                                @else
                                    <x-icon-not-done-badge />
                                    {{ __('Tidak Mengerjakan') }}
                                @endif
                            </div>
                            <div
                                @class([
                                    'flex gap-2',
                                    'flex-wrap' => $this->UIAdmin,
                                ])
                            >
                                <div class="w-full">
                                    <x-buttons.primary-button
                                        type="button"
                                        :disabled="$test->feedback_id === null"
                                        class="flex w-full items-center justify-center rounded-lg border-none bg-soft-yellow px-2 py-2 text-sm font-semibold text-medium-chocolate"
                                        wire:click="goToFeedbackPage"
                                    >
                                        <x-icon-subtitles class="h-5 w-5" />
                                        {{ $test->feedback_id === null ? __('Belum Ada Tanggapan') : __('Lihat Tanggapan') }}
                                    </x-buttons.primary-button>
                                </div>

                                <div class="w-full">
                                    <x-buttons.primary-button
                                        type="button"
                                        wire:show="showDownloadReport"
                                        class="flex w-full items-center justify-center rounded-lg border-none bg-pastel-outline-sky px-2 py-2 text-sm font-semibold text-dark-blue-ui"
                                        wire:click="downloadReport"
                                    >
                                        {{ __('Lihat Laporan') }}
                                    </x-buttons.primary-button>
                                </div>
                            </div>
                        </div>
                    </li>

                    @if ($this->UIAdmin)
                        <li class="flex-1 space-y-4">
                            <x-buttons.primary-button
                                type="button"
                                wire:click="publishTestResult"
                                class="transition-300 flex items-center justify-center rounded-lg border-none bg-smooth-green px-4 py-[14px] text-sm font-semibold text-tertiary-green hover:bg-[#C7F5EB]"
                            >
                                <x-icon-send-test class="h-4 w-4" />
                                {{ __('Publikasikan') }}
                            </x-buttons.primary-button>
                            <p class="text-sm text-secondary-gray">
                                Hasil laporan akan dipublikasikan kepada akun peserta yang bersangkutan.
                            </p>
                        </li>
                    @endif
                </menu>
            </div>
        </blockquote>
        <hr class="col-span-12" />
    </section>
    <div class="flex w-full flex-1 gap-4">
        <div class="flex flex-col gap-y-4">
            <p class="text-base font-semibold">{{ __('Subtes') }}</p>
            <div class="px-2">
                <ul class="space-y-2">
                    @foreach ($this->test->list_of_subtest as $item)
                        <li class="flex w-[200px] items-center gap-2 border-b px-4 py-2 text-xs font-medium">
                            <p class="h-2 w-2 rounded-full bg-gray-400"></p>
                            {{ $item->name }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <p class="text-sm">
                {{ __('Jumlah Soal') }}:
                <span class="font-semibold">{{ $this->test->total_question }} {{ __('Soal') }}</span>
            </p>
            <p class="text-sm">
                {{ __('Total Waktu') }}:
                <span class="font-semibold">{{ $this->test->duration }} {{ __('Menit') }}</span>
            </p>
        </div>

        @if (str_contains($this->test->category_name, 'IQ') || str_contains($this->test->category_name, 'Intelligence') || str_contains($this->test->category_name, 'Intelegensi'))
            @if ($this->test->total_valid_subtest === 0)
                <div
                    class="flex w-full flex-col items-center justify-center gap-y-4 rounded-[20px] border border-soft-grey bg-white text-black-ui"
                >
                    <p class="text-2xl">{{ __('Nilai Tes tidak tersedia') }}</p>
                    <p class="w-[371px] max-w-[371px] text-center text-secondary-gray">
                        {{ __('Maaf, usia peserta tidak masuk pada kriteria tes sehingga tes tidak dapat dikalkulasikan penilaiannya') }}
                    </p>
                </div>
            @endif

            @if ($this->test->total_valid_subtest > 0)
                <div class="flex w-full flex-col gap-y-4">
                    <div class="rounded-xl border border-soft-grey bg-white">
                        <ul class="space-y-2 rounded-xl">
                            @foreach ($this->subtest as $item)
                                <li
                                    class="flex justify-between px-4 py-2 text-sm font-medium last:rounded-bl-xl last:rounded-br-xl even:bg-medium-gray"
                                >
                                    <div class="flex gap-2">
                                        <div class="my-auto rounded-full bg-teal-100 p-[5px]">
                                            <x-icon-check class="h-4 w-4 text-teal-800" />
                                        </div>
                                        <div class="my-auto">
                                            <span>{{ $item->name }}</span>
                                        </div>
                                    </div>
                                    <div class="my-auto">
                                        <span class="text-xl font-semibold">{{ $item->total_score }}</span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        @endif

        @if (str_contains($this->test->category_name, 'Minat') || str_contains($this->test->category_name, 'Karir') || str_contains($this->test->category_name, 'Bakat'))
            <div class="w-[60%] flex-1">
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
                                    <p class="w-full items-center text-sm font-medium text-black-ui">
                                        {{ $item->name }}
                                    </p>
                                </div>
                                <p class="pl-9 text-justify text-sm tracking-tight text-secondary-gray">
                                    {{ $item->description }}
                                </p>
                            </div>
                            <div class="my-auto mr-5 h-16 border-r"></div>
                            <div
                                class="col-span-2 my-auto h-3 w-full overflow-hidden rounded-full border border-[#C9E0F2] bg-[#E2F2FF]"
                            >
                                <div
                                    class="h-full w-[50%] rounded-full bg-blue-ui"
                                    style="width: {{ $item->score == 0 ? 0 . 'px' : $item->score . '%' }}"
                                ></div>
                            </div>
                            <p class="m-auto text-lg font-semibold">
                                {{ $item->score }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="flex w-full flex-col gap-y-4">
            <div class="rounded-xl border border-soft-grey bg-white">
                @foreach ($this->subtest as $item)
                    <div
                        class="grid grid-cols-[75%_35%] gap-x-2 px-4 py-3 text-sm font-medium last:rounded-bl-xl last:rounded-br-xl even:bg-medium-gray"
                    >
                        <div class="flex gap-2">
                            <div class="my-auto rounded-full bg-teal-100 p-[5px]">
                                <x-icon-check class="h-4 w-4 text-teal-800" />
                            </div>
                            <p class="my-auto text-base font-medium text-black-ui">
                                {{ $item->name }}
                            </p>
                        </div>

                        @if (is_array($item->total_score))
                            <div class="flex flex-col">
                                <div class="flex gap-2">
                                    <span class="font-semibold">Hap:</span>
                                    <span class="text-xl font-semibold">
                                        {{ $item->total_score['happiness'] }}
                                    </span>
                                    <x-badge
                                        name="{{$item->category['happiness']=== ''? 'Tidak ada kategori':$item->category['happiness']}}"
                                        class="border-badge-outline-blue bg-[#DBEAFE] px-3 py-1 font-inter text-xs font-medium text-blue-ui"
                                    />
                                </div>
                                <div class="flex gap-2">
                                    <span class="font-semibold">Lon:</span>
                                    <span class="text-xl font-semibold">
                                        {{ $item->total_score['loneliness'] }}
                                    </span>
                                    <x-badge
                                        name="{{$item->category['loneliness'] === '' ? 'Tidak ada kategori' : $item->category['loneliness']}}"
                                        class="border-badge-outline-blue bg-[#DBEAFE] px-3 py-1 font-inter text-xs font-medium text-blue-ui"
                                    />
                                </div>
                            </div>
                        @else
                            <div class="flex gap-3 text-xl font-semibold">
                                <span>{{ $item->total_score }}</span>
                                <x-badge
                                    name="{{$item->category === '' ? 'Tidak ada kategori':$item->category}}"
                                    class="border-badge-outline-blue bg-[#DBEAFE] px-3 py-1 font-inter text-xs font-medium text-blue-ui"
                                />
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if (str_contains($this->test->category_name, 'IQ') || str_contains($this->test->category_name, 'Intelligence') || str_contains($this->test->category_name, 'Intelegensi'))
        @if ($this->test->total_valid_subtest == $this->test->total_component)
            <div class="my-7 flex items-center gap-x-4">
                <h4 class="text-nowrap text-lg font-medium">Hasil Tes</h4>
                <hr class="w-full" />
            </div>

            <fieldset class="rounded-xl border bg-white p-5 text-center shadow-text-input">
                <h6 class="text-[50px] font-semibold leading-none text-blue-600">{{ $test->total_score }}</h6>
                <p class="text-lg font-normal">{{ $test->interpretation }}</p>
            </fieldset>
        @endif

        @if ($this->UIAdmin)
            <div class="my-3 flex items-center gap-x-4">
                <h4 class="text-nowrap text-lg font-medium">{{ __('Definisikan Laporan Tes') }}</h4>
                <hr class="w-full" />
            </div>

            <div class="flex flex-col gap-y-2">
                <p class="text-sm text-black-ui">
                    {{ __('Laporan tes dari hasil analisa dapat dituliskan pada kolom dibawah ini') }}
                </p>
                <x-tiptap-editor wire:model="content"></x-tiptap-editor>
            </div>

            <div class="flex gap-1">
                <x-buttons.primary-button
                    type="button"
                    wire:click="updateInterpretation"
                    class="transition-300 mr-[10px] w-fit rounded-lg bg-blue-ui px-3 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('Ubah Hasil Tes') }}
                </x-buttons.primary-button>
                <x-buttons.primary-button
                    type="button"
                    :disabled="false"
                    wire:click="cancel"
                    class="transition-300 h-fit border-none px-4 py-3 text-[15px] font-semibold text-secondary-gray hover:rounded-lg hover:bg-gray-200"
                >
                    {{ __('Batal') }}
                </x-buttons.primary-button>
            </div>
        @endif
    @endif

    @if ($this->showPublishModal)
        <livewire:components.confirmation-modal
            :message="'Apakah anda yakin untuk mempublikasikan hasil tes ini?'"
            :positive_confirm_text="'Ya'"
            :negative_confirm_text="'Tidak'"
        />
    @endif

    <livewire:components.chat-drawer />
</div>
