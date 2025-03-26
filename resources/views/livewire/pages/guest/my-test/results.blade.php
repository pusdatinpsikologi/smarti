<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\MyTestForGuestService;

new #[Layout('layouts.guest')] class extends Component {
    #[Locked]
    public string $test_code;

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
        $this->test_code = request()->query('test_code');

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

        $this->dispatch('subtests is done');
    }

    public function goToFeedbackPage()
    {
        $this->redirectRoute(
            'guest/my-test/{id}/feedback',
            [$this->testId, 'test_code' => $this->test_code],
            navigate: true,
        );
    }
};
?>

<section class="grid w-full grid-cols-12 gap-16 p-10">
    <blockquote class="col-span-12">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-px text-3xl font-bold text-black-ui">Hasil Tes</h2>
    </blockquote>

    <article class="col-span-3 flex flex-col items-start justify-start gap-4">
        <h4 class="text-base font-semibold">Subtest</h4>

        <ul class="w-full">
            @foreach ($this->listOfSubtest as $item)
                <li class="inline-flex w-full items-center border-b px-4 py-2 text-xs font-medium">
                    <span class="mr-2 h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                    {{ $item->name }}
                </li>
            @endforeach
        </ul>

        <p>
            Jumlah Tes :
            <strong class="font-semibold">{{ $test->total_question }} Soal</strong>
        </p>
        <p>
            Total Waktu :
            <strong class="font-semibold">{{ $test->duration }} menit</strong>
        </p>
    </article>

    <br class="col-span-1" />

    <article class="col-span-6">
        <div class="mb-4 flex items-center gap-x-4">
            <h4 class="text-nowrap text-lg font-medium text-black-ui">Hasil Tes Anda</h4>
            <hr class="w-full" />
        </div>

        <div class="flex flex-col gap-7">
            <p class="font-quicksand text-4xl font-bold">Selamat, Anda telah menyelesaikan {{ $this->test->name }}</p>
            <p class="text-justify">
                Hasil tes akan diinformasikan sesuai ketentuan yang berlaku dari perusahaan yang menyelenggarakan tes
                melalui platform SMARTI.
            </p>
            <p>
                Anda dapat memberikan tanggapan atau masukan terkait pengalaman Anda dalam menyelesaikan
                {{ $this->test->name }} ini.
            </p>
        </div>
        <x-buttons.primary-button class="mt-7 bg-yellow-ui px-4 py-3 hover:bg-yellow-400" wire:click="goToFeedbackPage">
            {{ __('Berikan Tanggapan') }}
        </x-buttons.primary-button>
    </article>

    <br class="col-span-1" />
</section>

@script
    <script>
        const jsConfetti = new JSConfetti();
        jsConfetti.addConfetti();

        history.pushState(null, null, location.href);
        window.onpopstate = function () {
            history.pushState(null, null, location.href);
            alert('Back button is disabled on this page.');
            window.location.href = '/my-test?t=done';
        };
    </script>
@endscript
