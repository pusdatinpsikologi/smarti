<?php

use Livewire\Attributes\On;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

use App\Services\MyTestServices;

new #[Layout('layouts.test-base')] class extends Component {
    #[Locked]
    public string $testId;

    public $test;
    public $subtest;
    private $testServices;
    public $preface = null;
    public $breadcrumbs = [];
    public $preface_order = '';

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $order)
    {
        $this->testId = $id;
        $this->preface_order = $order;
        $this->test = $this->testServices->getTestDetailById($this->testId);
        $this->subtest = $this->test->subtests[0];
        $this->preface = array_find($this->test->preface, function ($item) use ($order) {
            return $item->order === (int) $order;
        });

        $this->breadcrumbs = [
            (object) [
                'name' => 'Tes Anda',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => $this->test->name,
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    public function moveToAnotherPreface()
    {
        if (count($this->test->preface) === (int) $this->preface_order) {
            $this->redirectRoute(
                'my-test/{id}/subtest/{subtestId}/instructions',
                [$this->testId, $this->subtest->id],
                navigate: true,
            );
            return;
        }

        $this->redirectRoute(
            'my-test/{id}/preface/{order}',
            [$this->testId, $this->preface->order + 1],
            navigate: true,
        );
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute('my-test/{id}/preparation', $this->testId, navigate: true);
    }
}; ?>

<section class="flex w-full flex-col gap-10 p-6">
    <blockquote class="w-full">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">Persiapan Tes</h2>
    </blockquote>

    <div class="flex w-full flex-col gap-5">
        <div class="flex w-full flex-col items-center justify-center">
            <p class="font-semibold underline">{{ $this->preface->title }}</p>
        </div>
        <div class="flex justify-center text-justify">
            <div class="flex w-1/2 flex-col gap-2">
                {!! $this->preface->description !!}

                @if ($this->preface->type !== 'options')
                    <div>
                        <x-buttons.primary-button
                            type="button"
                            class="transition-300 bg-blue-ui px-4 py-2 text-white hover:bg-slightly-dark-blue-ui"
                            wire:click="moveToAnotherPreface"
                        >
                            Lanjut
                        </x-buttons.primary-button>
                    </div>
                @endif

                @if ($this->preface->type === 'options')
                    <div class="flex gap-2">
                        <x-buttons.primary-button
                            type="button"
                            class="transition-300 bg-blue-ui px-4 py-2 text-white hover:bg-slightly-dark-blue-ui"
                            wire:click="moveToAnotherPreface"
                        >
                            Ya
                        </x-buttons.primary-button>
                        <x-buttons.primary-button
                            type="button"
                            class="transition-300 bg-transparent px-4 py-2 shadow-text-input hover:bg-gray-200"
                            wire:click="backToPreviousPage"
                        >
                            Tidak
                        </x-buttons.primary-button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
