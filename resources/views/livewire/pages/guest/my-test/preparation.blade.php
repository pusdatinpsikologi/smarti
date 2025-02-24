<?php

use Livewire\Attributes\On;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\MyTestForGuestService;

new #[Layout('layouts.test-base')] class extends Component {
    private $testServicesForGuest;

    #[Locked]
    public string $test_id;

    #[Locked]
    public string $test_code;

    #[Locked]
    public string $subtestId;

    public $test;
    public $fullName;
    public $subtest;
    public $breadcrumbs = [];
    public $is_use_camera;
    public $isAgree = false;
    public $isCannotStartTest = true;
    public $isCameraActive = false;

    public function boot()
    {
        $this->testServicesForGuest = new MyTestForGuestService();
    }

    public function mount($id)
    {
        $this->test_id = $id;
        $this->test_code = request()->query('test_code');
        $this->test = $this->testServicesForGuest->getTestDetailById($this->test_id);

        $this->fullName = $this->test->participant_name;
        $this->subtest = $this->test->subtests[0];
        $this->is_use_camera = $this->test->is_use_camera;

        $this->subtestId = $this->subtest->id;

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

    public function checkAgreement()
    {
        $this->isCannotStartTest = true;

        if ($this->isAgree) {
            $this->isCannotStartTest = false;
        }
    }

    #[On('camera-active')]
    public function setCameraSettings()
    {
        if (! Session::has('is_camera_active')) {
            Session::put('is_camera_active', true);
        }
    }

    public function startTest()
    {
        if ($this->is_use_camera && $this->isCameraActive === false) {
            $this->dispatch(
                'show-toast-error',
                title: 'Pengaturan Kamera',
                description: 'Tes ini wajib menggunakan kamera, silahkan aktifkan kamera anda',
            );
            return;
        }

        $this->redirectRoute(
            'guest/my-test/{id}/subtest/{subtestId}/instructions',
            [$this->test_id, $this->subtestId, 'test_code' => $this->test_code],
            navigate: true,
        );
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectRoute(
            'guest/my-test/{id}/detail',
            [$this->test_id, 'test_code' => $this->test_code],
            navigate: true,
        );
    }
}; ?>

<section
    class="flex w-full flex-wrap justify-between gap-10 p-6"
    x-data="{ isCameraActive: $wire.entangle('isCameraActive') }"
>
    <blockquote class="w-full">
        <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />

        <h2 class="leading mt-3 text-3xl font-bold text-black-ui">Persiapan Tes</h2>
    </blockquote>

    <x-toast-error />

    <article class="basis-5/12 rounded-[20px] border border-pastel-outline-sky bg-pastel-background-sky px-8 py-5">
        <h4 class="text-nowrap font-semibold">01 Aktifkan Kamera</h4>

        <figure
            class="mx-auto mt-6 grid aspect-video w-3/5 place-items-center overflow-clip rounded-[10px] bg-gray-800"
        >
            <video x-show="isCameraActive" id="videoPreview" class="h-full w-full bg-white" autoplay></video>
            <x-icon-camera-off x-show="!isCameraActive" class="h-6 w-6 text-yellow-ui" />
        </figure>

        <dl class="mt-6 space-y-5 py-2.5">
            <dd class="inline-flex items-center gap-x-3">
                <x-icon-check class="min-h-4 min-w-4" />
                <span>Pastikan kamera (webcam) dalam posisi aktif dan tidak tertutup</span>
            </dd>
            <dd class="inline-flex items-center gap-x-3">
                <x-icon-check class="min-h-4 min-w-4" />
                <span>Pastikan wajah berada di dalam frame webcam (tidak terpotong atau berada diluar frame)</span>
            </dd>
            <dd class="inline-flex items-center gap-x-3">
                <x-icon-check class="min-h-4 min-w-4" />
                <span>
                    Tidak menggunakan aksesoris yang menutupi wajah seperti masker, topi dan aksesoris lainnya. namun
                    diperbolehkan menggunakan kacamata
                </span>
            </dd>
            <dd class="inline-flex items-center gap-x-3">
                <x-icon-check class="min-h-4 min-w-4" />
                <span>
                    Berada di ruangan dengan pencahayaan yang baik (tidak membelakangi cahaya atau mengesampingkan
                    cahaya)
                </span>
            </dd>
            <dd class="inline-flex items-center gap-x-3">
                <x-icon-check class="min-h-4 min-w-4" />
                <span>Jangan ada gambar/foto/bayangan pada layar belakang atau background</span>
            </dd>
        </dl>

        <label for="camera_check" class="mx-auto my-9 flex w-fit cursor-pointer items-center gap-x-4 px-4 py-2">
            <input x-model="isCameraActive" id="camera_check" type="checkbox" class="rounded accent-blue-ui" />
            <span class="select-none font-medium text-blue-ui">Aktifkan Kamera</span>
        </label>
    </article>

    <article class="basis-6/12 space-y-8 py-5">
        <h4 class="text-nowrap font-semibold">02 Pernyataan</h4>
        <p class="mt-8">
            Dengan ini, saya {{ $fullName }} menyatakan :
            <br />
            <br />
            1. Saya mengerjakan tes secara bersungguh-sungguh dan jujur
            <br />
            2. Tidak akan bekerja sama dengan orang lain dalam hal memberi dan/atau menerima bantuan dalam menjawab
            pertanyaan tes.
            <br />
            3. Menggandakan, merekam, mengambil gambar dan/atau menyebarluaskan materi tes dalam bentuk apapun kepada
            pihak manapun
            <br />
            <br />
            Demikian pernyataan ini saya buat dengan sebenar-benarnya dalam keadaan sadar dan penuh tanggung jawab,
            tanpa adanya paksaan dari pihak manapun
        </p>

        <blockquote class="space-y-4 rounded-xl border bg-white p-5 shadow-text-input">
            <p class="text-xs text-secondary-gray">
                Saya telah membaca, memahami, dan menyetujui semua syarat dan kondisi yang berlaku untuk mengikuti tes
                ini. Saya menyadari bahwa ketidakpatuhan terhadap syarat dan kondisi yang telah ditetapkan dapat
                berakibat pada pembatalan hasil tes saya.
            </p>
            <label
                for="agree_check"
                class="flex w-fit cursor-pointer items-center gap-x-4 has-[*:disabled]:cursor-not-allowed has-[*:disabled]:opacity-50"
            >
                <input
                    wire:model="isAgree"
                    id="agree_check"
                    type="checkbox"
                    wire:change="checkAgreement"
                    class="cursor-pointer rounded accent-blue-ui disabled:cursor-not-allowed"
                />
                <span class="select-none font-medium text-blue-ui">Setuju</span>
            </label>
        </blockquote>

        <x-buttons.primary-button
            type="button"
            class="transition-300 bg-blue-ui px-4 py-3.5 text-white hover:bg-slightly-dark-blue-ui disabled:bg-gray-200 disabled:text-gray-400"
            :disabled="$this->isCannotStartTest"
            wire:click="startTest"
        >
            Masuk
        </x-buttons.primary-button>
    </article>
</section>

@script
    <script>
        const videoPreview = document.getElementById('videoPreview');
        const startRecordingButton = document.getElementById('camera_check');

        let stream;

        startRecordingButton.addEventListener('change', async () => {
            if (startRecordingButton.checked) {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: true,
                    });

                    videoPreview.srcObject = stream;
                    $wire.dispatch('camera-active');
                } catch (error) {
                    window.alert('Error starting recording:', error);
                }
            } else {
                if (stream) {
                    const tracks = stream.getTracks();
                    tracks.forEach((track) => track.stop());
                }
            }
        });
    </script>
@endscript
