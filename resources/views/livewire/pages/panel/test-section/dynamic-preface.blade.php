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
    private $testServices;
    public $preface = null;
    public $breadcrumbs = [];

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id, $order)
    {
        $this->testId = $id;
        $this->test = $this->testServices->getTestDetailById($this->testId);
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

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">Pendahuluan</h2>
    </blockquote>

    <div class="flex w-full flex-col gap-5">
        <div class="flex w-full flex-col items-center justify-center">
            <p class="font-semibold underline">{{ $this->preface->title }}</p>
        </div>
        <div class="flex justify-center text-justify">
            <div class="flex w-1/2 flex-col gap-2">
                <p>{!! $this->preface->description !!}</p>

                @if ($this->preface->type !== 'options')
                    <div>
                        <x-buttons.primary-button
                            type="button"
                            class="bg-blue-ui px-4 py-2 text-white hover:bg-slightly-dark-blue-ui disabled:bg-gray-200 disabled:text-gray-400"
                            wire:click="moveToAnotherPreface"
                        >
                            Lanjut
                        </x-buttons.primary-button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
