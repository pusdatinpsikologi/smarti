<?php
use App\Services\MyTestServices;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use App\Services\DateService;
use App\Services\InvoiceService;
use Livewire\Volt\Component;

new #[Layout('layouts.app')] class extends Component {
    public $myTests;
    private $testService;
    private $dateService;
    public $tab;

    public $allTestAvailable;
    public $allTestDone;
    public $searchFailed = false;

    public $isUserProfileComplete;
    public $toggleModal;
    public $openInvoiceModal;
    public $profile_messages = '';

    #[Url(as: 't')]
    public $tabSelected = 'available on condition';

    public function boot()
    {
        $this->testService = new MyTestServices();
        $this->dateService = new DateService();
        $this->invoiceService = new InvoiceService();
    }

    public function mount()
    {
        $this->myTests = $this->testService->getMyTest($this->tabSelected);
        $this->allTestAvailable = $this->testService->getMyTest('available on condition');
        $this->allTestDone = $this->testService->getMyTest('done');

        $this->tab = [
            (object) [
                'key' => 'available on condition',
                'label' => __('Tersedia'),
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'total_data' => count($this->allTestAvailable),
            ],
            (object) [
                'key' => 'done',
                'label' => __('Selesai'),
                'icon' => 'check-square',
                'counter' => true,
                'counterColor' => '#CCFBF1',
                'textCounterColor' => '#115E59',
                'total_data' => count($this->allTestDone),
            ],
        ];

        $this->removeCameraSettings();
    }

    public function removeCameraSettings()
    {
        if (Session::has('is_camera_active')) {
            Session::forget('is_camera_active');
        }
    }

    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;

        if ($this->tabSelected === 'available on condition') {
            $this->myTests = $this->testService->getMyTest('available on condition');
        }
        if ($this->tabSelected === 'done') {
            $this->myTests = $this->testService->getMyTest('done');
        }
    }

    #[On('search something')]
    function search(string $query)
    {
        if ($this->tabSelected === 'available on condition') {
            $this->myTests = $this->testService->getMyTest('available on condition', $query);
            $this->tab[0]->total_data = count($this->myTests);
        }
        if ($this->tabSelected === 'done') {
            $this->myTests = $this->testService->getMyTest('done', $query);
            $this->tab[1]->total_data = count($this->myTests);
        }
    }

    public function goToTestDetail(string $id, $start_time)
    {
        $this->isUserProfileComplete = $this->testService->getGenderAndBirthDateStatus();
        $invoice_status = $this->invoiceService->checkPurchasedTestUserPaymentStatus($id);
        $test_has_not_started = $this->testService->checkStartTest($start_time);

        if ($this->isUserProfileComplete === 'gender is null') {
            $this->toggleModal = true;
            $this->profile_messages = 'Silahkan isi Jenis Kelamin, sebelum mulai Tes';
            return;
        }

        if ($this->isUserProfileComplete === 'birth date is null') {
            $this->toggleModal = true;
            $this->profile_messages = 'Silahkan isi Tanggal Lahir, sebelum mulai Tes';
            return;
        }

        if (
            $this->isUserProfileComplete === 'age is greater than 20' ||
            $this->isUserProfileComplete === 'age is less than 15'
        ) {
            $this->toggleModal = true;
            $this->profile_messages =
                'Usia anda tidak sesuai, Usia peserta Tes ada di rentang 15 sampai 20 tahun. Silahkan ubah melalui Menu Profil';
            return;
        }

        if ($invoice_status === 'provisioned') {
            $this->openInvoiceModal = true;
            return;
        }

        if ($test_has_not_started) {
            // $this->dispatch('show-toast-error', title: __('Tes'), description: __('Belum dapat mengakses tes'));
            // return;
        }

        $this->testService->redeemTest($id);

        $this->redirectRoute('my-test/{id}/detail', $id, navigate: true);
    }

    public function goToFeedbackPage($testId)
    {
        $this->redirectRoute('my-test/{id}/feedback', $testId, navigate: true);
    }

    public function goToProfilePage()
    {
        $this->redirectRoute('profile', navigate: true);
    }

    public function goToPaymentPage()
    {
        $this->redirectRoute('payments', navigate: true);
    }
}; ?>

<div class="w-full">
    <h2 class="p-8 font-quicksand text-3xl font-bold">{{ __('Tes Anda') }}</h2>

    <x-toast-error />

    <div class="px-8">
        <div class="flex flex-col gap-[30px]">
            <div class="flex gap-40 font-inter">
                <livewire:components.search placeholder="{{ __('Cari Nama Tes') }}" />
                <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
            </div>

            <div class="flex h-auto w-full flex-wrap gap-y-6 font-inter">
                @if (empty($this->myTests))
                    <div class="flex h-full w-full flex-col items-center gap-y-[50px] py-[10px]">
                        <p class="font-normal text-secondary-gray">{{ __('Anda belum memiliki Tes') }}</p>
                        <x-icon-not-found />
                        <a href="/digital-psychotest" wire:navigate>
                            <x-buttons.primary-button
                                type="button"
                                :disabled="false"
                                class="transition-300 w-[246px] bg-blue-ui py-[10px] text-[14px] text-white hover:bg-slightly-dark-blue-ui"
                            >
                                {{ __('Lihat Tes Lainnya') }}
                            </x-buttons.primary-button>
                        </a>
                    </div>
                @endif

                @if (! empty($this->myTests))
                    <div class="flex h-auto w-full flex-wrap gap-x-[30px] gap-y-6 font-inter">
                        @foreach ($myTests as $test)
                            <div
                                class="flex w-[320px] flex-col overflow-hidden rounded-lg border bg-white"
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
                                        <button disabled>
                                            <x-bookmark-svg
                                                stroke="#1982D2"
                                                fill="{{$test->is_favorite ? '#1982D2' : 'none'}}"
                                                width="20px"
                                                height="20px"
                                                cursor="default"
                                            />
                                        </button>
                                    </div>

                                    <hr />
                                    <p class="text-justify text-sm font-normal">
                                        {{ substr($test->description, 0, 100) }}...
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
                                                    {{ $this->dateService->getFormattedDates($test->start_time) }}
                                                </p>
                                            </div>
                                            <div class="flex">
                                                <x-icon-clock-5 class="h-[16px] w-[16px]" />
                                                <p class="ms-[8px] text-sm font-medium">
                                                    {{ $this->dateService->getFormattedTimes($test->start_time, $test->end_time) }}
                                                </p>
                                            </div>
                                        </div>

                                        <x-badge
                                            name="Shift {{$test->shift}}"
                                            class="border-badge-outline-blue px-3 py-1 text-xs text-badge-blue"
                                        />
                                    </div>

                                    <div class="h-[1px] w-full bg-gray-200"></div>

                                    @if ($test->status === 'available' || $test->status === 'available on condition')
                                        <x-buttons.primary-button
                                            type="button"
                                            :disabled="false"
                                            wire:click="goToTestDetail('{{ $test->id }}', '{{ $test->start_time }}')"
                                            class="transition-300 h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                                        >
                                            {{ __('Mulai Tes') }}
                                        </x-buttons.primary-button>
                                    @endif

                                    <div class="flex gap-[10px]">
                                        @if ($test->status == 'expired' || $test->status == 'done')
                                            <x-buttons.primary-button
                                                type="button"
                                                :disabled="false"
                                                wire:click="goToTestDetail('{{ $test->id }}', '{{ $test->start_time }}')"
                                                class="h-[46px] w-[40%] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                                            >
                                                {{ __('Detail Tes') }}
                                            </x-buttons.primary-button>
                                        @endif

                                        @if ($test->status === 'done' && $test->status !== 'expired')
                                            <x-buttons.primary-button
                                                type="button"
                                                disabled="{{$test->feedback_status == 'reviewed'}}"
                                                wire:click="goToFeedbackPage('{{ $test->id }}')"
                                                @class([
                                                    'h-[46px] w-[60%] rounded-lg text-[15px] font-semibold',
                                                    'bg-[#F3D400] hover:bg-[#F3D400] gap-2' => $test->feedback_status == 'unreviewed',
                                                    'bg-white text-medium-grey' => $test->feedback_status == 'reviewed',
                                                ])
                                            >
                                                {{ __('Berikan Tanggapan') }}
                                            </x-buttons.primary-button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if ($this->toggleModal)
        <div
            class="absolute bottom-0 left-0 right-0 top-0 flex h-screen w-full items-center justify-center bg-black/40"
        >
            <div
                class="rouded-xl flex flex-col items-center justify-center gap-5 rounded-xl bg-white px-[50px] py-10"
                onclick="event.stopPropagation()"
            >
                <p class="font-quicksand text-lg font-bold">
                    {{ $this->profile_messages }}
                </p>
                <x-buttons.primary-button
                    type="button"
                    :disabled="false"
                    wire:click="goToProfilePage"
                    class="transition-300 h-[46px] w-20 rounded-md bg-blue-ui text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('OK') }}
                </x-buttons.primary-button>
            </div>
        </div>
    @endif

    @if ($this->openInvoiceModal)
        <div
            class="absolute bottom-0 left-0 right-0 top-0 flex h-screen w-full items-center justify-center bg-black/40"
        >
            <div
                class="rouded-xl flex flex-col items-center justify-center gap-5 rounded-xl bg-white px-[50px] py-10"
                onclick="event.stopPropagation()"
            >
                <p class="font-quicksand text-lg font-bold">
                    {{ __('Silahkan lakukan pembayaran terlebih dahulu agar bisa melakukan Tes') }}
                </p>
                <x-buttons.primary-button
                    type="button"
                    :disabled="false"
                    wire:click="goToPaymentPage"
                    class="transition-300 h-[46px] w-20 rounded-md bg-blue-ui text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                >
                    {{ __('OK') }}
                </x-buttons.primary-button>
            </div>
        </div>
    @endif

    <livewire:components.chat-drawer />
</div>
