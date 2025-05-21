<?php

use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\DynamicTestService;

new #[Layout('layouts.test-base')] class extends Component {
    private $dynamicTestService;
    public $testId;
    public $test;
    public array $listOfSubtest;
    public $breadcrumbs = [];
    public $test_code = '';

    public function boot()
    {
        $this->dynamicTestService = new DynamicTestService();
    }

    public function mount($id)
    {
        $this->test_code = request()->query('test_code');
        $this->testId = $id;
        $this->test = $this->dynamicTestService->getDynamicTestResultById(
            $this->testId,
            $this->test_code !== null ? true : false,
        );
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

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/my-test', navigate: true);
    }

    public function goToFeedbackPage()
    {
        if ($this->test_code === null || $this->test_code === '') {
            $this->redirectRoute('my-test/{id}/feedback', $this->testId, navigate: true);
        } else {
            $this->redirectRoute(
                'guest/my-test/{id}/feedback',
                [$this->testId, 'test_code' => $this->test_code],
                navigate: true,
            );
        }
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

        <div class="w-[60%] max-w-[60%]">
            @foreach ($this->listOfSubtest as $item)
                <div class="grid grid-cols-[75%_35%] gap-x-2 px-4 py-3 odd:bg-white even:bg-gray-50">
                    <div class="flex gap-2">
                        <div class="my-auto rounded-full bg-teal-100 p-[5px]">
                            <x-icon-check class="h-4 w-4 text-teal-800" />
                        </div>
                        <p class="my-auto text-base font-medium text-black-ui">
                            {{ $item->name }}
                        </p>
                    </div>

                    @if (is_array($item->total_score))
                        <div class="flex flex-col gap-2">
                            <div class="flex gap-2">
                                <span class="font-semibold">Hap:</span>
                                <span class="text-xl font-semibold">{{ $item->total_score['happiness'] }}</span>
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
                            @if (! is_array($item->total_score))
                                <span>{{ $item->total_score }}</span>
                                <x-badge
                                    name="{{$item->category === '' ? 'Tidak ada kategori':$item->category}}"
                                    class="border-badge-outline-blue bg-[#DBEAFE] px-3 py-1 font-inter text-xs font-medium text-blue-ui"
                                />
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach

            <x-buttons.primary-button
                class="mt-7 bg-yellow-ui px-4 py-3 hover:bg-yellow-400"
                wire:click="goToFeedbackPage"
            >
                {{ __('Berikan Tanggapan') }}
            </x-buttons.primary-button>
        </div>
    </div>
</section>

@script
    <script>
        const jsConfetti = new JSConfetti();
        jsConfetti.addConfetti();
    </script>
@endscript
