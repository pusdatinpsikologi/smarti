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
            <span class="text-black-ui">Pembayaran</span>
        </hgroup>

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            Konfirmasi
        </h2>

        <menu class="flex flex-row items-center justify-center gap-0">
            <li class="group w-40 text-center">
                <div class="w-full flex flex-row items-center">
                    <hr class="w-full group-first:first:invisible group-last:last:invisible border-gray-200" />
                    <span
                        class="grid min-h-7 min-w-7 mx-2 place-items-center rounded-full bg-blue-ui text-white"
                    >
                        1
                    </span>
                    <hr class="w-full group-first:first:invisible group-last:last:invisible border-blue-ui" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Konfirmasi</p>
            </li>
            <li class="group w-40 text-center">
                <div class="w-full flex flex-row items-center">
                    <hr class="w-full group-first:first:invisible group-last:last:invisible border-blue-ui" />
                    <span
                        class="grid min-h-7 min-w-7 mx-2 place-items-center rounded-full bg-gray-100 text-gray-800"
                    >
                        2
                    </span>
                    <hr class="w-full group-first:first:invisible group-last:last:invisible border-gray-200" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Pembayaran</p>
            </li>
            <li class="group w-40 text-center">
                <div class="w-full flex flex-row items-center">
                    <hr class="w-full group-first:first:invisible group-last:last:invisible border-gray-200" />
                    <span
                        class="grid min-h-7 min-w-7 mx-2 place-items-center rounded-full bg-gray-100 text-gray-800"
                    >
                        3
                    </span>
                    <hr class="w-full group-first:first:invisible group-last:last:invisible border-gray-200" />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Selesai</p>
            </li>
        </menu>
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
