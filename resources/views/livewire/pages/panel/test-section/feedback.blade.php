<?php

use Livewire\Volt\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use App\Services\MyTestServices;
use App\Services\DateService;
use App\Services\TestFeedbackService;
use App\DTO\Tests\CreateFeedback;

new #[Layout('layouts.app')] class extends Component {
    private $testServices;
    private $dateService;
    private $testFeedbackService;

    public $tab;
    public $test;
    public $breadcrumbs = [];
    public $isHaveTechnicalProblems = null;
    public $rating = 0;
    public $technical_problems = [];
    public $feedback;
    public $purchased_test_id;

    public array $technical_problem_lists = [];
    public $addition_technical_problems = null;

    // modal
    public $feedbackModalState = false;

    public function boot(
        MyTestServices $testServices,
        DateService $dateService,
        TestFeedbackService $testFeedbackService,
    ) {
        $this->testServices = $testServices;
        $this->dateService = $dateService;
        $this->testFeedbackService = $testFeedbackService;
    }

    public function mount($id)
    {
        $this->test = $this->testServices->getTestFeedbackById($id);
        $this->feedback = $this->testFeedbackService->get($id);
        $this->purchased_test_id = $id;

        if ($this->feedback !== null) {
            $this->getInitialValueForFeedbackComponent($this->feedback);
        }

        $this->breadcrumbs = [
            (object) [
                'name' => __('Tes Anda'),
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => __('Selesai'),
                'icon' => null,
                'is_current_page' => true,
            ],
        ];

        $this->technical_problem_lists = [
            (object) [
                'id' => 'Aplikasi crash atau keluar tiba-tiba',
                'name' => __('Aplikasi crash atau keluar tiba-tiba'),
            ],
            (object) [
                'id' => 'Layar tidak responsif (tidak bisa di-klik atau scroll',
                'name' => __('Layar tidak responsif (tidak bisa di-klik atau scroll)'),
            ],
            (object) [
                'id' => 'Waktu tes tiba-tiba berhenti atau tidak berjalan dengan baik',
                'name' => __('Waktu tes tiba-tiba berhenti atau tidak berjalan dengan baik'),
            ],
            (object) [
                'id' => 'Soal atau gambar tidak muncul dengan sempurna',
                'name' => __('Soal atau gambar tidak muncul dengan sempurna'),
            ],
            (object) [
                'id' => 'Kesulitan mengirim jawaban atau menyelesaikan tes',
                'name' => __('Kesulitan mengirim jawaban atau menyelesaikan tes'),
            ],
            (object) [
                'id' => 'Koneksi terputus atau tidak stabil',
                'name' => __('Koneksi terputus atau tidak stabil'),
            ],
            (object) [
                'id' => 'Aplikasi lambat saat membuka soa',
                'name' => __('Aplikasi lambat saat membuka soal'),
            ],
            (object) [
                'id' => 'Tombol atau navigasi tidak berfungsi',
                'name' => __('Tombol atau navigasi tidak berfungsi'),
            ],
        ];
    }

    public function getInitialValueForFeedbackComponent($feedback)
    {
        $this->rating = $feedback->test_instruction_rating ?? 0;
        $this->isHaveTechnicalProblems = $feedback->is_have_technical_problems ?? null;
        $this->technical_problems = $feedback->technical_problems ?? [];
        $this->addition_technical_problems = $feedback->addition_technical_problems ?? null;
    }

    public function modalHandler($path)
    {
        $this->$path = ! $this->$path;
    }

    public function save()
    {
        dd($this->technical_problems);
        $feedback = new CreateFeedback(
            $this->rating,
            $this->isHaveTechnicalProblems,
            $this->technical_problems,
            $this->addition_technical_problems,
        );

        $this->testFeedbackService->create($this->purchased_test_id, $feedback);
        $this->feedbackModalState = true;
    }

    public function technicalProblemCheck()
    {
        if ($this->isHaveTechnicalProblems === '0' && ! empty($this->technical_problems)) {
            $this->reset('technical_problems');
        }
    }

    public function backToListTestPage()
    {
        $this->feedbackModalState = false;
        $this->backToPreviousPage();
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('my-test', ['t' => 'done'], navigate: true);
    }
}; ?>

<div class="flex h-screen w-full flex-col overflow-y-auto pb-5 pl-8 pr-[56px] pt-8">
    <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
    <h2 class="mt-[10px] font-quicksand text-3xl font-bold">Feedback</h2>
    <div class="mt-[38px] flex w-full gap-x-[38px]">
        <div class="w-[316px]">
            <div
                class="h-[200px] w-full overflow-hidden rounded-lg bg-cover bg-center"
                style="
                    background-image: url('{{ $this->test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}');
                "
            ></div>
            <div class="w-full space-y-4 p-5">
                <h3 class="text-base font-semibold text-[#1F2937]">{{ $this->test->name }}</h3>
                <p class="text-sm text-secondary-gray">{{ substr($this->test->description, 0, 100) }}...</p>
                <x-text-line text="{{__('Jadwal Tes')}}" />
                <div class="flex h-[48px] w-full items-center justify-between">
                    <div class="">
                        <div class="mb-[8px] flex">
                            <x-icon-calendar-check-2 />
                            <p class="ms-[8px] text-sm font-medium">
                                {{ $this->dateService->getFormattedDates($this->test->start_time) }}
                            </p>
                        </div>
                        <div class="flex">
                            <x-icon-clock-5 class="h-[16px] w-[16px]" />

                            <p class="ms-[8px] text-sm font-medium">
                                {{ $this->dateService->getFormattedTimes($this->test->start_time, $this->test->end_time) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex-1 space-y-5">
            <h2 class="text-lg font-semibold text-[#1F2937]">{{ __('Anda Telah Mengikuti Tes Ini') }}</h2>
            <p class="text-sm text-secondary-gray">
                {{ __('Beritahu kami bagaimana pengalaman Anda melakukan tes psikologi di platform SMARTI') }}.
            </p>
            <x-text-line text="{{__('Instruksi Tes')}}" :classNames="['text' => 'text-base']" />
            <div class="flex w-full justify-between">
                <p class="text-sm text-secondary-gray">
                    {{ __('Instruksi tes mudah dipahami dengan jelas dan') }}
                    <br />
                    {{ __('membantu dalam pengerjaan tes') }}
                </p>
                <div class="flex gap-x-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <label for="star-{{ $i }}">
                            <input
                                type="radio"
                                name="star"
                                id="star-{{ $i }}"
                                class="peer hidden"
                                value="{{ $i }}"
                                wire:model.live="rating"
                                {{ $this->feedback && $this->feedback->test_instruction_rating === $i ? 'checked' : '' }}
                            />
                            <x-icon-star
                                class="{{ $this->rating >= $i ? 'text-blue-ui' : 'text-medium-grey' }} cursor-pointer"
                            />
                        </label>
                    @endfor
                </div>
            </div>
            <x-text-line text="{{__('Gangguan Teknis')}}" :classNames="['text' => 'text-base']" />
            <div class="flex w-full justify-between gap-x-[15px]">
                <p class="text-sm text-secondary-gray">
                    {{ __('Apakah Anda terkendala gangguan teknis') }}
                    <br />
                    {{ __('saat mengerjakan tes') }} ?
                </p>
                <div class="flex gap-2">
                    <label
                        for="status1"
                        class="flex cursor-pointer items-center gap-x-1 rounded-lg border border-soft-grey bg-white px-3 py-2 text-[15px] font-medium text-[#1F2937] has-[:checked]:bg-[#DBEAFE] has-[:checked]:text-blue-ui"
                    >
                        <input
                            type="radio"
                            name="status"
                            id="status1"
                            class="peer hidden"
                            value="0"
                            wire:change="technicalProblemCheck"
                            wire:model.live="isHaveTechnicalProblems"
                        />
                        <x-icon-smile class="peer-checked:text-blue-ui" />
                        {{ __('Tidak') }}
                    </label>
                    <label
                        for="status2"
                        class="flex cursor-pointer items-center gap-x-1 rounded-lg border border-soft-grey bg-white px-3 py-2 text-[15px] font-medium text-[#1F2937] has-[:checked]:bg-[#DBEAFE] has-[:checked]:text-blue-ui"
                    >
                        <input
                            type="radio"
                            name="status"
                            id="status2"
                            class="peer hidden"
                            value="1"
                            wire:change="technicalProblemCheck"
                            wire:model.live="isHaveTechnicalProblems"
                        />
                        <x-icon-annoyed class="peer-checked:text-blue-ui" />
                        {{ __('Ya') }}
                    </label>
                </div>
            </div>

            @if ($this->isHaveTechnicalProblems === '1' || ($this->feedback && $this->feedback->is_have_technical_problems))
                <div class="flex flex-col gap-y-[10px]">
                    @foreach ($this->technical_problem_lists as $key => $list)
                        <label
                            wire:key="{{ $key }}"
                            for="technical_problems{{ $key }}"
                            class="flex cursor-pointer items-center gap-x-[10px] rounded-lg border bg-white px-3 py-[10px]"
                        >
                            <input
                                type="checkbox"
                                name="technical_problems{{ $key }}"
                                id="technical_problems{{ $key }}"
                                class="peer hidden"
                                value="{{ $list->id }}"
                                wire:model.live="technical_problems"
                            />
                            <div
                                class="flex h-4 w-4 items-center justify-center rounded-md border peer-checked:bg-blue-ui"
                            >
                                <x-icon-check class="h-3 w-3 text-white" />
                            </div>
                            <p class="text-base font-medium">{{ $list->name }}</p>
                        </label>
                    @endforeach

                    <textarea
                        id="another-technical-problem"
                        class="h-[120px] rounded-lg border border-soft-grey"
                        placeholder="{{ __('Kendala Lainnya') }}?"
                        wire:model="addition_technical_problems"
                    ></textarea>
                </div>
            @endif

            <x-buttons.primary-button
                @class([
                    'rounded px-3 py-2 text-[15px] bg-blue-ui text-white',
                    'bg-medium-gray text-medium-grey font-bold' => $this->rating === 0 || $this->isHaveTechnicalProblems === null,
                ])
                disabled="{{ $this->rating === 0 || $this->isHaveTechnicalProblems === null ? true : false }}"
                wire:click="save"
            >
                {{ __('Kirim Feedback') }}
            </x-buttons.primary-button>
        </div>
    </div>
    @if ($this->feedbackModalState)
        <div
            class="fixed left-0 top-0 flex h-screen w-full items-center justify-center bg-black/30"
            wire:click="modalHandler('feedbackModalState')"
        >
            <div
                class="flex h-[326px] w-[450px] flex-col items-center rounded-lg bg-white p-10"
                onclick="event.stopPropagation()"
            >
                <x-icon-thumbs-up-green-bg />
                <h1 class="mt-5 text-xl font-bold text-[#1F2937]">Terima Kasih</h1>
                <p class="mt-[10px] text-center text-base font-medium text-secondary-gray">
                    {{ __('Feedback Anda sangat membantu Kami dalam menjaga kualitas serta memberikan layananTes Psikologi yang lebih baik lagi') }}.
                </p>
                <button
                    class="transition-300 mt-5 h-fit rounded-md border px-3 py-2 text-[15px] font-medium text-[#1F2937] hover:bg-gray-200"
                    wire:click="backToListTestPage"
                >
                    {{ __('Kembali') }}
                </button>
            </div>
        </div>
    @endif
</div>
