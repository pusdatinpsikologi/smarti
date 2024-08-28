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
    x-data="{ isDetailModalOpen: false }"
    class="flex flex-wrap gap-x-9 gap-y-16 p-5"
    :class="isDetailModalOpen && 'overflow-hidden max-h-screen'"
>
    <blockquote class="w-full">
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
            Proses Bayar
        </h2>

        <menu class="flex flex-row items-center justify-center gap-0">
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr
                        class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible"
                    />
                    <span
                        class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-blue-ui text-white"
                    >
                        <x-icon-check />
                    </span>
                    <hr
                        class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible"
                    />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Konfirmasi</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr
                        class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible"
                    />
                    <span
                        class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-blue-ui text-white"
                    >
                        2
                    </span>
                    <hr
                        class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible"
                    />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">
                    Proses Bayar
                </p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr
                        class="w-full border-blue-ui group-first:first:invisible group-last:last:invisible"
                    />
                    <span
                        class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-gray-100 text-gray-800"
                    >
                        3
                    </span>
                    <hr
                        class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible"
                    />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Selesai</p>
            </li>
        </menu>
    </blockquote>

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
