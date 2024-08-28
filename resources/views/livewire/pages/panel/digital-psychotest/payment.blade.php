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

<section
    class="flex flex-wrap gap-x-9 gap-y-16 p-5"
    x-data="{ isDetailModalOpen: false }"
>
    <div class="ml-auto mt-7 flex w-fit items-center gap-x-2">
        <button
            x-on:click="history.back()"
            class="block rounded-lg px-6 py-3.5 font-semibold text-gray-500 hover:bg-gray-200"
        >
            Batal
        </button>
        <x-primary-button
            class="block px-6 py-3.5 text-white"
            type="button"
            wire:click="pay"
        >
            Bayar
        </x-primary-button>
    </div>
</section>
