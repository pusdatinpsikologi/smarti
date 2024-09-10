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

    public function checkPayment()
    {
        $this->getPurchasedTest();
        $this->redirectRoute(
            'digital-psychotest/{id}/detail/status',
            $this->testId,
            navigate: true,
        );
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

    <article class="w-fit">
        <div
            class="flex w-80 flex-col overflow-hidden rounded-lg border bg-white"
            wire:key="{{ $test->id }}"
        >
            <div class="h-[200px] w-full">
                <img
                    src="{{ $test->thumbnail }}"
                    alt="thumbnail test"
                    class="h-full w-full object-cover"
                />
            </div>

            <div class="flex flex-1 flex-col gap-y-[16px] p-[20px]">
                <div class="flex justify-between">
                    <h1 class="text-base font-semibold">
                        {{ $test->name }}
                    </h1>
                    <div
                        class=""
                        wire:click="setFavoriteTest('{{ $test->id }}')"
                    >
                        <x-bookmark-svg
                            stroke="#1982D2"
                            fill="{{ $test->is_favorite ? '#1982D2' : 'none' }}"
                            width="20px"
                            height="20px"
                        />
                    </div>
                </div>
                <p class="text-sm font-normal">
                    {{ $test->description }}
                </p>
                <div class="flex items-center">
                    <p class="text-xs font-medium">Jadwal Tes</p>
                    <div class="ml-[16px] h-[1px] flex-1 bg-slate-400"></div>
                </div>
                <div class="flex h-[48px] w-full items-center justify-between">
                    <div class="">
                        <div class="mb-[8px] flex">
                            <x-icon-calendar-check-2 />
                            <p class="ms-[8px] text-sm font-medium">
                                19 Agustus 2024
                            </p>
                        </div>
                        <div class="flex">
                            <x-icon-clock-5 class="h-[16px] w-[16px]" />

                            <p class="ms-[8px] text-sm font-medium">
                                09.00 - 10.00 WIB
                            </p>
                        </div>
                    </div>
                </div>
                <div class="h-[1px] w-full bg-gray-200"></div>

                <div
                    class="flex flex-1 items-end justify-between gap-2 font-bold"
                >
                    <button
                        x-on:click="isDetailModalOpen = !isDetailModalOpen"
                        class="h-[46px] w-[102px] rounded-md border border-blue-ui bg-transparent text-[15px] font-semibold text-blue-ui"
                    >
                        Detil Tes
                    </button>
                </div>
            </div>
        </div>
    </article>

    <article
        id="detail-modal"
        class="absolute left-0 top-0 z-10 hidden h-screen w-full place-items-center bg-black/30 backdrop-blur-md"
        x-bind:class="{ 'hidden': ! isDetailModalOpen, 'grid': isDetailModalOpen }"
        x-show="isDetailModalOpen"
    >
        <div
            class="grid w-[calc(100%-48px)] max-w-screen-lg grid-cols-12 gap-x-8 rounded-[20px] bg-white px-6 py-5 drop-shadow-sm"
            x-on:click.away="isDetailModalOpen = !isDetailModalOpen"
        >
            <div class="col-span-4">
                <figure class="overflow-clip rounded-xl">
                    <picture>
                        <source
                            media="(width >= 0px)"
                            srcset="{{ $this->test->thumbnail }}"
                        />
                        <img
                            src="{{ $this->test->thumbnail }}"
                            alt="Thumbnail - Test Intelegensi (IQ)"
                        />
                    </picture>
                </figure>

                <dl class="flex flex-col gap-y-4 p-5">
                    <dt class="font-semibold">Subtest</dt>

                    <ul class="flex flex-col">
                        @foreach ($this->test->subtests as $key => $subtest)
                            <li
                                class="!my-0 inline-flex items-center gap-x-2 text-nowrap border-b px-4 py-2"
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full bg-gray-400"
                                ></span>
                                {{ $subtest->measuring_instrument }}
                            </li>
                        @endforeach
                    </ul>

                    <dt class="font-semibold">Total Waktu</dt>

                    <dd>± 50 menit - 1 jam</dd>
                </dl>
            </div>

            <div class="col-span-8">
                <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
                    {{ $test->name }}
                </h2>

                <div class="flex flex-col gap-y-5">
                    <h4
                        class="mt-6 inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium"
                    >
                        Detil Tes
                        <hr class="w-full" />
                    </h4>
                    <p class="text-gray-500">
                        Tes psikologi adalah prosedur yang digunakan untuk
                        mengukur dan mengevaluasi berbagai aspek psikologi
                        seseorang, seperti kognisi, emosi, kepribadian, sikap,
                        perilaku, dan fungsi mental lainnya. Tujuan dari tes ini
                        adalah untuk mendapatkan informasi yang tidak bias
                        tentang karakteristik dan potensi psikologis seseorang
                        sehingga mereka dapat lebih memahami diri mereka lebih
                        baik.
                    </p>
                    <h4
                        class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium"
                    >
                        Jadwal Tes
                        <hr class="w-full" />
                    </h4>
                    <blockquote class="inline-flex gap-x-5">
                        <p class="inline-flex items-center">
                            <x-icon-calendar-check class="h-4 w-4" />
                            <span class="ml-2">
                                {{ $this->test->start_date }}
                            </span>
                        </p>
                        <p class="inline-flex items-center">
                            <x-icon-clock-5 class="h-4 w-4" />
                            <span class="ml-2">09.00 - 10.00 WIB</span>
                        </p>
                    </blockquote>

                    <h4
                        class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium"
                    >
                        Teknis Pelaksanaan
                        <hr class="w-full" />
                    </h4>

                    <ol class="ml-5 list-decimal text-tertiary-gray">
                        <li>
                            Mohon gunakan browser Mozilla Firefox atau Google
                            Chrome versi terbaru.
                        </li>
                        <li>
                            Spesifikasi minimum Laptop/PC
                            <ul class="ml-4 list-disc">
                                <li>Prosessor Core i3/setara</li>
                                <li>RAM 4GB</li>
                            </ul>
                        </li>
                        <li>Mohon tutup tab lain pada browser yang aktif.</li>
                        <li>
                            Mohon tutup aplikasi lain, seperti Microsoft Office,
                            Adobe, zoom.
                        </li>
                        <li>
                            Pastikan koneksi internet dan jaringan dalam kondisi
                            stabil.
                        </li>
                        <li>
                            Tiap Subtes memiliki batasan waktu. Jawaban akan
                            auto submit dan berlanjut pada subtes berikutnya,
                            jika waktu pengerjaan Subtes melewati batas waktu
                            yang ditentukan.
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </article>

    <article
        class="h-fit flex-1 overflow-hidden rounded-xl border bg-white shadow-text-input"
    >
        <p class="w-full text-center text-2xl font-medium">
            <br />
            Mohon Lakukan Pembayaran Sebelum:
            <br />
            <time class="text-3xl font-bold text-blue-ui" datetime="">
                03:02:01
            </time>
        </p>

        <dl class="mt-5 select-none">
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
                    class="flex w-full items-center text-nowrap px-5 py-4 text-base font-semibold"
                    x-on:click="
                        showDetail = ! showDetail
                        event.target.parentNode.style.maxHeight = showDetail
                            ? 'calc(56px + ' + event.target.nextElementSibling.offsetHeight + 'px)'
                            : event.target.offsetHeight + 'px'
                    "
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
                <ul class="-mt-[2px] space-y-5 border-t bg-slate-50 px-5 py-8">
                    <li
                        class="flex items-center gap-x-2.5 text-base font-normal"
                    >
                        <dd class="min-w-40 text-gray-500">
                            <p class="text-xs font-normal">Total Harga</p>
                            <strong class="text-lg font-bold">
                                Rp
                                <span>
                                    {{ number_format($test->price + $test->price / 10, 0, ',', '.') }}
                                </span>
                            </strong>
                        </dd>
                        <dd class="min-w-40 text-gray-500">
                            <p class="text-xs font-normal">Nomor Transaksi</p>
                            <strong class="text-lg font-bold">28726CX</strong>
                        </dd>
                    </li>
                    <li
                        class="flex items-center gap-x-2.5 text-base font-normal"
                    >
                        <dd class="min-w-40 text-gray-500">
                            <p class="text-xs font-normal">
                                Channel Pembayaran
                            </p>
                            <strong class="text-lg font-bold">BCA</strong>
                        </dd>
                        <dd class="min-w-40 text-gray-500">
                            <p class="text-xs font-normal">Akun Virtual</p>
                            <strong class="text-lg font-bold">
                                1109928777
                            </strong>
                        </dd>
                    </li>
                </ul>
            </menu>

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
                    class="flex w-full items-center text-nowrap px-5 py-4 text-base font-semibold"
                >
                    <p>Cara Bayar</p>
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
                <div class="-mt-[2px] space-y-5 border-t bg-slate-50 px-5 py-8">
                    <nav
                        class="mx-auto flex w-full max-w-md flex-row justify-center gap-x-2.5 border-b-2"
                    >
                        <a
                            href=""
                            class="-mb-0.5 basis-full text-nowrap border-b-2 border-blue-ui px-4 py-2 text-center text-sm font-medium text-blue-ui"
                        >
                            ATM
                        </a>
                        <a
                            href=""
                            class="-mb-0.5 basis-full text-nowrap border-b-2 border-transparent px-4 py-2 text-center text-sm font-medium text-gray-800"
                        >
                            Mobile
                        </a>
                        <a
                            href=""
                            class="-mb-0.5 basis-full text-nowrap border-b-2 border-transparent px-4 py-2 text-center text-sm font-medium text-gray-800"
                        >
                            KlikBCA
                        </a>
                        <a
                            href=""
                            class="-mb-0.5 basis-full text-nowrap border-b-2 border-transparent px-4 py-2 text-center text-sm font-medium text-gray-800"
                        >
                            Setor Tunai
                        </a>
                    </nav>

                    <ul class="text-sm text-gray-800">
                        <br />
                        <p class="text-gray-500">
                            Pembayaran BCA Virtual Account dengan ATM BCA
                        </p>
                        <br />

                        <li class="ml-4 list-outside list-decimal">
                            <span>
                                Pilih menu Transaksi Lainnya > Transfer > ke
                                Rekening BCA Virtual Account.
                            </span>
                            <br />
                            <i class="text-gray-500">
                                Select the Other Transactions > Transfer > to
                                BCA Virtual Account menu.
                            </i>
                        </li>
                        <br />
                        <li class="ml-4 list-outside list-decimal">
                            <span>Masukkan nomor BCA Virtual Account</span>
                            <br />
                            <i class="text-gray-500">
                                Enter the BCA Virtual Account number
                            </i>
                        </li>
                        <br />
                        <li class="ml-4 list-outside list-decimal">
                            <span>
                                Di halaman konfirmasi, pastikan detail
                                pembayaran sudah sesuai seperti No VA, Nama,
                                Perus/Produk dan Total Tagihan.
                            </span>
                            <br />
                            <i class="text-gray-500">
                                On the confirmation page, make sure the payment
                                details are correct such as VA Number, Name,
                                Company/Product and Total Bill.
                            </i>
                        </li>
                        <br />
                        <li class="ml-4 list-outside list-decimal">
                            <span>
                                Pastikan nama kamu dan Total Tagihannya benar.
                            </span>
                            <br />
                            <i class="text-gray-500">
                                Make sure your name and Billing Total are
                                correct.
                            </i>
                        </li>
                        <br />
                        <li class="ml-4 list-outside list-decimal">
                            <span>Jika sudah benar, klik Ya.</span>
                            <br />
                            <i class="text-gray-500">If correct, click Yes.</i>
                            <br />
                        </li>
                        <br />
                        <li class="ml-4 list-outside list-decimal">
                            <span>
                                Simpan struk transaksi sebagai bukti pembayaran.
                            </span>
                            <br />
                            <i class="text-gray-500">
                                Save the transaction receipt as proof of
                                payment.
                            </i>
                        </li>
                        <br />
                    </ul>
                </div>
            </menu>
        </dl>

        <div class="p-5">
            <x-primary-button
                wire:click="checkPayment"
                class="px-4 py-3.5 text-white"
            >
                Cek Status Pembayaran
            </x-primary-button>
        </div>
    </article>
</section>
