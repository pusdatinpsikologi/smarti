<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Illuminate\Http\Request;

use App\Services\MyTestForGuestService;

new #[Layout('layouts.guest')] class extends Component {
    private $testServicesForGuest;

    #[Locked]
    public string $test_id;

    #[Locked]
    public string $voucher_code;

    #[Locked]
    public string $token;

    public $test;
    public array $listOfSubtest;

    public function boot()
    {
        $this->testServicesForGuest = new MyTestForGuestService();
    }

    public function mount($id)
    {
        $this->test_id = $id;
        $this->test = $this->testServicesForGuest->getTestById($this->test_id);
        $this->voucher_code = request()->query('voucher_code');
        $this->token = request()->query('token');

        $this->listOfSubtest = $this->testServicesForGuest->getAllSubtestbyTestId(
            $this->test_id,
        );
    }

    public function next()
    {
        $this->redirectRoute(
            'guest/my-test/{id}/preparation',
            [
                $this->test_id,
                'token' => $this->token,
                'voucher_code' => $this->voucher_code,
            ],
            navigate: true,
        );
    }
}; ?>

<section class="grid grid-cols-12 gap-10 p-5">
    <blockquote class="col-span-12">
        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            {{ $test->name }}
        </h2>
    </blockquote>

    <article class="col-span-4">
        <figure class="overflow-clip rounded-xl">
            <picture>
                <source
                    media="(width >= 0px)"
                    srcset="/images/test-thumbnail-test_intelegensi_(IQ).jpg"
                />
                <img
                    src="/images/test-thumbnail-test_intelegensi_(IQ).jpg"
                    alt="Thumbnail - Test Intelegensi (IQ)"
                />
            </picture>
        </figure>

        <dl class="flex flex-col gap-y-4 p-5">
            <dt class="font-semibold">Subtest</dt>

            <ul class="flex flex-col">
                @foreach ($this->listOfSubtest as $item)
                    <li
                        class="!my-0 inline-flex items-center gap-x-2 text-nowrap border-b px-4 py-2"
                    >
                        <span
                            class="h-1.5 w-1.5 rounded-full bg-gray-400"
                        ></span>
                        {{ $item->measuring_instrument }}
                    </li>
                @endforeach
            </ul>

            <dt class="font-semibold">Total Waktu</dt>

            <dd>± 50 menit - 1 jam</dd>
        </dl>
    </article>

    <article class="col-span-8 space-y-7">
        <h4
            class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium"
        >
            Detil Tes
            <hr class="w-full" />
        </h4>
        <p>
            Tes psikologi adalah prosedur yang digunakan untuk mengukur dan
            mengevaluasi berbagai aspek psikologi seseorang, seperti kognisi,
            emosi, kepribadian, sikap, perilaku, dan fungsi mental lainnya.
            Tujuan dari tes ini adalah untuk mendapatkan informasi yang tidak
            bias tentang karakteristik dan potensi psikologis seseorang sehingga
            mereka dapat lebih memahami diri mereka lebih baik.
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
                <span class="ml-2">19 Agustus 2024</span>
            </p>
            <p class="inline-flex items-center">
                <x-icon-clock-5 class="h-4 w-4" />
                <span class="ml-2">09.00 - 10.00 WIB</span>
            </p>
            <span
                class="rounded-full border border-badge-outline-blue px-4 py-2 text-badge-blue"
            >
                Shift 1
            </span>
        </blockquote>
        <h4
            class="inline-flex w-full items-center gap-x-2.5 text-nowrap text-lg font-medium"
        >
            Teknis Pelaksanaan
            <hr class="w-full" />
        </h4>
        <ol class="ml-5 list-decimal text-tertiary-gray">
            <li>
                Mohon gunakan browser Mozilla Firefox atau Google Chrome versi
                terbaru.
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
                Mohon tutup aplikasi lain, seperti Microsoft Office, Adobe,
                zoom.
            </li>
            <li>
                Pastikan koneksi internet dan jaringan dalam kondisi stabil.
            </li>
            <li>
                Tiap Subtes memiliki batasan waktu. Jawaban akan auto submit dan
                berlanjut pada subtes berikutnya, jika waktu pengerjaan Subtes
                melewati batas waktu yang ditentukan.
            </li>
        </ol>

        <x-primary-button wire:click="next" class="px-4 py-2 text-white">
            Lanjut
        </x-primary-button>
    </article>
</section>
