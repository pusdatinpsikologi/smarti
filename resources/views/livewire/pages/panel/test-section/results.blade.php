<?php

use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Support\Facades\Session;
use App\Services\MyTestServices;

new #[Layout('layouts.test-base')] class extends Component {
    private $testServices;
    public $testId;
    public $test;
    public array $listOfSubtest;
    public $breadcrumbs = [];

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id)
    {
        $this->testId = $id;
        $this->test = $this->testServices->getTestById($this->testId);
        $this->listOfSubtest = $this->testServices->getTestById($this->testId)->subtests;

        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes Anda',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Tes Intelegensi (IQ)',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/my-test', navigate: true);
    }
}; ?>

<section class="grid w-full grid-cols-12 gap-16 p-10">
    <blockquote class="col-span-12 mb-0.5">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-px text-3xl font-bold text-black-ui">Hasil Tes</h2>
    </blockquote>

    <article class="col-span-3 flex flex-col items-start justify-start gap-4">
        <h4 class="text-base font-semibold">Subtest</h4>

        <ul class="w-full">
            @foreach ($this->listOfSubtest as $item)
                <li class="inline-flex w-full items-center border-b px-4 py-2 text-xs font-medium">
                    <span class="mr-2 h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                    {{ $item->measuring_instrument }}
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

    <br class="col-span-1" />

    <div class="col-span-6">
        <ul class="overflow-hidden rounded-xl border">
            @foreach ($this->listOfSubtest as $item)
                <li class="relative flex items-center justify-start gap-x-2 px-4 py-3 odd:bg-white even:bg-gray-50">
                    <span class="grid place-items-center rounded-full bg-teal-100 p-[5px]">
                        <x-icon-check class="h-4 w-4 text-teal-800" />
                    </span>
                    <p class="inline-flex w-full items-center pr-24 text-base font-medium text-black-ui">
                        {{ $item->measuring_instrument }}
                        <span class="ml-auto text-xl font-semibold">
                            {{ $item->totalScore }}
                        </span>
                    </p>
                    <span
                        class="absolute right-4 top-1/2 ml-auto -translate-y-1/2 text-nowrap rounded-full bg-blue-100 px-[5.5px] text-[10px] font-medium text-blue-800"
                    >
                        Diatas Rata-rata
                    </span>
                </li>
            @endforeach
        </ul>

        <div class="my-7 flex items-center gap-x-16">
            <h4 class="text-nowrap text-lg font-medium">Hasil Tes Anda</h4>
            <hr class="w-full" />
        </div>

        <fieldset class="rounded-xl border bg-white p-5 text-center shadow-text-input">
            <h6 class="text-[50px] font-semibold leading-none text-blue-600">{{ $test->total_score }}</h6>
            <p class="text-lg font-normal">Diatas rata-rata</p>
        </fieldset>

        <div class="flex gap-[10px]">
            <x-buttons.primary-button class="mt-7 px-4 py-3 text-white">
                {{ __('Lihat Laporan') }}
            </x-buttons.primary-button>
            <x-buttons.primary-button class="mt-7 bg-yellow-ui px-4 py-3">
                {{ __('Berikan Tanggapan') }}
            </x-buttons.primary-button>
        </div>
    </div>

    <br class="col-span-1" />
</section>

@script
    <script>
        const jsConfetti = new JSConfetti();
        jsConfetti.addConfetti();
    </script>
@endscript
