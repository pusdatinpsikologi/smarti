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

            if (in_array($this->test, $existingTests)) {
                $my_test = array_merge($existingTests, $my_test);
            }
        }

        $my_test = $this->testServices->setPurchasedTest($my_test);
        Session::put('my-test', $my_test);
    }

    public function viewTest()
    {
        $this->getPurchasedTest();
        $this->redirectRoute('my-test', navigate: true);
    }
}; ?>

<section
    x-data="{ isDetailModalOpen: false }"
    class="flex w-full flex-wrap gap-x-9 gap-y-16 p-5"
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

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">Selesai</h2>

        <menu class="flex flex-row items-center justify-center gap-0">
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr
                        class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible"
                    />
                    <span
                        class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-teal-500 text-white"
                    >
                        <x-icon-check />
                    </span>
                    <hr
                        class="w-full border-teal-500 group-first:first:invisible group-last:last:invisible"
                    />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Konfirmasi</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr
                        class="w-full border-teal-500 group-first:first:invisible group-last:last:invisible"
                    />
                    <span
                        class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-teal-500 text-white"
                    >
                        <x-icon-check />
                    </span>
                    <hr
                        class="w-full border-teal-500 group-first:first:invisible group-last:last:invisible"
                    />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Pembayaran</p>
            </li>
            <li class="group w-40 text-center">
                <div class="flex w-full flex-row items-center">
                    <hr
                        class="w-full border-teal-500 group-first:first:invisible group-last:last:invisible"
                    />
                    <span
                        class="mx-2 grid min-h-7 min-w-7 place-items-center rounded-full bg-teal-500 text-white"
                    >
                        <x-icon-check />
                    </span>
                    <hr
                        class="w-full border-gray-200 group-first:first:invisible group-last:last:invisible"
                    />
                </div>
                <p class="mt-2 text-sm font-normal text-gray-800">Selesai</p>
            </li>
        </menu>

        <article class="mt-12 flex w-full flex-col items-center text-center">
            <figure class="aspect-square w-20">
                <img
                    src="/images/checklist_image.png"
                    alt=""
                    class="h-full w-full"
                />
            </figure>

            <blockquote class="mt-8 text-center">
                <h5 class="text-xl">Pembayaran Berhasil</h5>
                <h6 class="text-3xl font-semibold">
                    Rp
                    <span>
                        {{ number_format($test->price, 0, ',', '.') }}
                    </span>
                </h6>
            </blockquote>

            <span
                class="mt-6 rounded-full bg-[#C9DBE5] px-5 py-1.5 text-center"
            >
                No Transaksi: 28726CX
            </span>

            <div
                class="mt-9 w-full max-w-2xl flex-1 overflow-hidden rounded-xl border bg-white shadow-text-input"
            >
                <ul>
                    <menu
                        x-data="{ showDetail: false }"
                        class="relative -mt-px max-h-14 overflow-y-hidden border-y transition-[max-height] duration-700 ease-in-out"
                    >
                        <button
                            class="absolute left-0 top-0 z-10 flex h-full w-full"
                            x-on:click="
                                showDetail = ! showDetail
                                event.target.parentNode.style.maxHeight = showDetail
                                    ? event.target.nextElementSibling.offsetHeight +
                                      event.target.nextElementSibling.nextElementSibling.offsetHeight +
                                      'px'
                                    : event.target.nextElementSibling.offsetHeight + 'px'
                            "
                        ></button>
                        <dt
                            class="inline-flex w-full items-center text-nowrap px-5 py-4 text-base font-semibold"
                        >
                            Detail Transaksi
                            <span
                                class="relative ml-auto grid h-4 w-4 place-items-center font-normal text-blue-ui"
                            >
                                <i
                                    class="absolute h-0 w-2.5 rotate-90 rounded-full border border-blue-ui"
                                    x-bind:class="{ 'hidden': showDetail }"
                                ></i>
                                <i
                                    class="absolute h-0 w-2.5 rotate-0 rounded-full border border-blue-ui"
                                ></i>
                            </span>
                        </dt>
                        <ul
                            class="space-y-5 border-y bg-slate-50 px-5 py-8 text-left"
                        >
                            <li
                                class="flex items-center gap-x-2.5 text-base font-normal"
                            >
                                <dd class="min-w-40 text-gray-500">
                                    <p class="text-xs font-normal">
                                        Tanggal Pembayaran
                                    </p>
                                    <strong class="text-lg font-bold">
                                        29/07/2024
                                    </strong>
                                </dd>
                                <dd class="min-w-40 text-gray-500">
                                    <p class="text-xs font-normal">
                                        Waktu Transaksi
                                    </p>
                                    <strong class="text-lg font-bold">
                                        09:44:06
                                    </strong>
                                </dd>
                                <dd class="min-w-40 text-gray-500">
                                    <p class="text-xs font-normal">
                                        Channel Pembayaran
                                    </p>
                                    <strong class="text-lg font-bold">
                                        BCA
                                    </strong>
                                </dd>
                            </li>
                        </ul>
                    </menu>
                </ul>
            </div>

            <x-primary-button
                wire:click="viewTest"
                class="mt-7 px-4 py-3.5 text-white"
            >
                Lihat Tes Anda
            </x-primary-button>
        </article>
    </blockquote>
</section>
