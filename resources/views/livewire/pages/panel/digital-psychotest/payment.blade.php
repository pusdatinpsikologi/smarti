<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\MyTestServices;
use Livewire\Attributes\Locked;

new #[Layout('layouts.app')] class extends Component {
    #[Locked]
    public string $testId;

    private $testServices;
    public $test;

    public function boot()
    {
        $this->testServices = new MyTestServices();
    }

    public function mount($id)
    {
        $this->testId = $id;
        $this->test = $this->testServices->getTestById($this->testId);
    }

    public function backToPreviousPage()
    {
        $this->redirectIntended('/digital-psychotest', navigate: true);
    }

    public function getPurchasedTest()
    {
        $my_test[] = $this->test;

        if (Session::has('my-test')) {
            $existingTests = Session::get('my-test');

            $my_test = array_merge($existingTests, $my_test);
        }

        $my_test = $this->testServices->setPurchasedTest($my_test);
        Session::put('my-test', $my_test);
    }

    public function pay()
    {
        $this->getPurchasedTest();
        $this->redirectRoute('my-test', navigate: true);
    }
}; ?>

<section class="grid grid-cols-12 gap-10 p-5">
    <blockquote class="col-span-12">
        <hgroup class="inline-flex items-center gap-x-4">
            <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
                <x-icon-clipboard />
                <span
                    class="cursor-pointer text-sm font-medium"
                    wire:click="backToPreviousPage"
                >
                    Tes Tersedia
                </span>
            </div>
            <x-icon-chevron-right />
            <span class="text-black-ui">Detil</span>
        </hgroup>

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            {{ $test->name }}
        </h2>
    </blockquote>

    <div>
        <x-primary-button
            class="px-4 py-2 text-white"
            type="button"
            wire:click="pay"
        >
            Bayar
        </x-primary-button>
    </div>
</section>
