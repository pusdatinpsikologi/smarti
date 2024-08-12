<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

use App\Services\MyTests\MyTestServices;

new #[Layout('layouts.confirmation')] class extends Component {
    private $testServices;
    public $subtest;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id)
    {
        $this->subtestId = $id;
    }
}; ?>

<section class="grid w-full grid-cols-12 gap-16 p-10">
    <blockquote class="col-span-12 mb-0.5">
        <hgroup class="inline-flex items-center gap-x-4">
            <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
                <x-icon-clipboard />
                <span
                    class="cursor-pointer text-sm font-medium"
                    wire:click="backToPreviousPage"
                >
                    Tes Anda
                </span>
            </div>
            <x-icon-chevron-right />
            <span class="font-semibold text-black-ui">
                Tes Intelegensi (IQ)
            </span>
        </hgroup>

        <h2 class="leading mt-px text-3xl font-bold text-black-ui">
            Hasil Tes
        </h2>
    </blockquote>

    <article class="col-span-3 flex flex-col items-start justify-start gap-4">
        <h4 class="text-base font-semibold">Subtest</h4>
    </article>
</section>
