<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

use App\Services\MyTestForGuestService;

new #[Layout('layouts.guest')] class extends Component {
    private $testServicesForGuest;

    #[Locked]
    public string $test_id;

    #[Locked]
    public string $voucher_code;

    #[Locked]
    public string $token;

    #[Locked]
    public string $subtestId;

    public $test;
    public $subtest;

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

        $this->subtest = $this->testServicesForGuest->getSubtestByOrder(
            $this->test_id,
            1, // always get the first subtest
        );

        $this->subtestId = $this->subtest->id;
    }

    public function startTest()
    {
        $this->redirectRoute(
            'guest/my-test/{id}/subtest/{subtestId}/instructions',
            [
                $this->test_id,
                $this->subtestId,
                'token' => $this->token,
                'voucher_code' => $this->voucher_code,
            ],
            navigate: true,
        );
    }

    public function backToPreviousPage()
    {
        $this->redirectRoute(
            'guest/my-test/{id}/detail',
            [
                $this->test_id,
                'token' => $this->token,
                'voucher_code' => $this->voucher_code,
            ],
            navigate: true,
        );
    }
}; ?>

<section
    class="flex w-full flex-wrap justify-between gap-10 p-6"
    x-data="{ isCameraActive: false }"
>
    <blockquote class="w-full">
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
            <span class="text-black-ui">{{ $test->name }}</span>
        </hgroup>

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">
            Persiapan Tes
        </h2>
    </blockquote>

    <article
        class="basis-5/12 rounded-[20px] border border-pastel-outline-sky bg-pastel-background-sky px-8 py-5"
    >
        <h4 class="text-nowrap font-semibold">01 Aktifkan Kamera</h4>

        <figure
            class="mx-auto mt-6 grid aspect-[3/2] w-3/5 place-items-center overflow-clip rounded-[10px] bg-gray-800"
        >
            <video
                x-show="isCameraActive"
                id="videoPreview"
                class="h-full w-full bg-white"
                autoplay
            ></video>
            <x-icon-camera-off
                x-show="!isCameraActive"
                class="h-6 w-6 text-yellow-ui"
            />
        </figure>

        <dl class="mt-6 space-y-5 py-2.5">
            <dd class="inline-flex items-center gap-x-3">
                <x-icon-check class="min-h-4 min-w-4" />
                <span>
                    Pastikan kamera (webcam) dalam posisi aktif dan tidak
                    tertutup
                </span>
            </dd>
            <dd class="inline-flex items-center gap-x-3">
                <x-icon-check class="min-h-4 min-w-4" />
                <span>
                    Pastikan wajah berada di dalam frame webcam (tidak terpotong
                    atau berada diluar frame)
                </span>
            </dd>
            <dd class="inline-flex items-center gap-x-3">
                <x-icon-check class="min-h-4 min-w-4" />
                <span>
                    Tidak menggunakan aksesoris yang menutupi wajah seperti
                    masker, topi dan aksesoris lainnya. namun diperbolehkan
                    menggunakan kacamata
                </span>
            </dd>
            <dd class="inline-flex items-center gap-x-3">
                <x-icon-check class="min-h-4 min-w-4" />
                <span>
                    Berada di ruangan dengan pencahayaan yang baik (tidak
                    membelakangi cahaya atau mengesampingkan cahaya)
                </span>
            </dd>
            <dd class="inline-flex items-center gap-x-3">
                <x-icon-check class="min-h-4 min-w-4" />
                <span>
                    Jangan ada gambar/foto/bayangan pada layar belakang atau
                    background
                </span>
            </dd>
        </dl>

        <label
            for="camera_check"
            class="mx-auto my-9 flex w-fit cursor-pointer items-center gap-x-4 px-4 py-2"
        >
            <input
                x-model="isCameraActive"
                id="camera_check"
                type="checkbox"
                class="rounded accent-blue-ui"
            />
            <span class="select-none font-medium text-blue-ui">
                Aktifkan Kamera
            </span>
        </label>
    </article>

    <article class="basis-6/12 space-y-8 py-5" x-data="{ isAgree: false }">
        <h4 class="text-nowrap font-semibold">02 Pernyataan</h4>
        <p class="mt-8">
            Dengan ini, saya menyatakan :
            <br />
            <br />
            1. Saya mengerjakan tes secara bersungguh-sungguh dan jujur
            <br />
            2. Tidak akan bekerja sama dengan orang lain dalam hal memberi
            dan/atau menerima bantuan dalam menjawab pertanyaan tes.
            <br />
            3. Menggandakan, merekam, mengambil gambar dan/atau menyebarluaskan
            materi tes dalam bentuk apapun kepada pihak manapun
            <br />
            <br />
            Demikian pernyataan ini saya buat dengan sebenar-benarnya dalam
            keadaan sadar dan penuh tanggung jawab, tanpa adanya paksaan dari
            pihak manapun
        </p>

        <blockquote
            class="space-y-4 rounded-xl border bg-white p-5 shadow-text-input"
        >
            <p class="text-xs text-tertiary-gray">
                Saya telah membaca, memahami, dan menyetujui semua syarat dan
                kondisi yang berlaku untuk mengikuti tes ini. Saya menyadari
                bahwa ketidakpatuhan terhadap syarat dan kondisi yang telah
                ditetapkan dapat berakibat pada pembatalan hasil tes saya.
            </p>
            <label
                for="agree_check"
                class="flex w-fit cursor-pointer items-center gap-x-4 has-[*:disabled]:cursor-not-allowed has-[*:disabled]:opacity-50"
            >
                <input
                    x-model="isAgree"
                    id="agree_check"
                    type="checkbox"
                    class="cursor-pointer rounded accent-blue-ui disabled:cursor-not-allowed"
                    x-bind:disabled="!isCameraActive"
                />
                <span class="select-none font-medium text-blue-ui">Setuju</span>
            </label>
        </blockquote>

        <x-primary-button
            type="button"
            class="px-4 py-2 text-white disabled:bg-gray-200 disabled:text-gray-400"
            x-bind:disabled="!isAgree"
            wire:click="startTest"
        >
            Masuk
        </x-primary-button>
    </article>
</section>

@script
    <script>
        const videoPreview = document.getElementById('videoPreview');
        const startRecordingButton = document.getElementById('camera_check');
        let mediaRecorder;

        startRecordingButton.addEventListener('change', async () => {
            if (startRecordingButton.checked) {
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({
                        video: true,
                    });

                    videoPreview.srcObject = stream;
                    mediaRecorder = new MediaRecorder(stream);

                    mediaRecorder.start();
                } catch (error) {
                    window.alert('Error starting recording:', error);
                }
            } else {
                if (mediaRecorder && mediaRecorder.state === 'recording') {
                    mediaRecorder.stop();
                }
            }
        });
    </script>
@endscript
