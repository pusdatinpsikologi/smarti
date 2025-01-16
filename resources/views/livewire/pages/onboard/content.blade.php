<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.test')] class extends Component {
    public array $flipBookData;
    public function mount()
    {
        $this->flipBookData = [
            (object) [
                'title' => 'Peningkatan
Efektivitas Organisasi',
                'desc' =>
                    'Menyediakan data yang berguna untuk membuat keputusan strategis mengenai pengembangan organisasi, perbaikan proses, dan inisiatif perubahan.',
            ],
            (object) [
                'title' => 'Peningkatan
<br/>Kinerja Tim',
                'desc' =>
                    'Mengidentifikasi bagaimana berbagai anggota tim dapat berkolaborasi lebih efektif berdasarkan gaya kerja dan kepribadian mereka',
            ],
            (object) [
                'title' => 'Pemahaman Diri Deteksi Dini',
                'desc' =>
                    'Membantu individu untuk memahami kekuatan, kelemahan, minat, dan preferensi pribadi mereka. Ini bisa meningkatkan kesadaran diri dan membantu dalam pengembangan pribadi',
            ],
        ];
    }
};

?>

<div>
    <div id="flipbook" class="relative flex h-screen w-full items-center justify-end overflow-hidden px-5">
        @for ($i = 1; $i <= 4; $i++)
            <div data-index="{{ $i }}" class="page group flex h-screen w-screen items-center justify-center">
                <div
                    class="back prev rotate-y-180 right-shadow group absolute left-0 top-0 h-full w-full transform overflow-hidden rounded-l-3xl bg-blue-ui px-10 py-[30px] transition-transform duration-500"
                >
                    <span class="fony-bold rounded-full bg-white px-3 py-1 text-sm text-blue-ui">PSIKOTES</span>
                    <x-icon-header-ui class="absolute top-[105px] mx-auto h-[140px] w-[90%] text-white" />
                    <x-icon-isolation-mode-left class="absolute bottom-10 right-0" />
                </div>
                <div
                    class="front left-shadow group absolute left-0 top-0 flex h-full w-full rounded-r-3xl border-l border-[#2E6894] bg-blue-ui"
                >
                    @if ($i !== 4)
                        <x-icon-isolation-mode-right class="absolute bottom-10 left-0" />
                        <div class="absolute right-[68px] top-0 z-10">
                            <x-icon-fpsi-yellow-horizon class="h-[126px]" />
                        </div>
                        <div class="absolute left-[86px] top-[105px]">
                            <div class="flex gap-x-[10px]">
                                @if ($i !== 4)
                                    <span
                                        class="{{ $i == 3 ? 'bg-white' : 'bg-[#48A1E5]' }} h-[10px] w-[10px] rounded-full"
                                    ></span>
                                    <span
                                        class="{{ $i == 2 ? 'bg-white' : 'bg-[#48A1E5]' }} h-[10px] w-[10px] rounded-full"
                                    ></span>
                                    <span
                                        class="{{ $i == 1 ? 'bg-white' : 'bg-[#48A1E5]' }} h-[10px] w-[10px] rounded-full"
                                    ></span>
                                @endif
                            </div>
                            <h1 class="my-[30px] max-w-[380px] font-quicksand text-4xl font-bold text-white">
                                {!! $this->flipBookData[$i - 1]->title !!}
                            </h1>
                            <p class="max-w-[351px] font-normal text-white">
                                {{ $this->flipBookData[$i - 1]->desc }}
                            </p>

                            <a href="{{ $i === 1 ? '/profile-filling' : '#' }}">
                                <button
                                    class="slide transition-300 mt-[30px] flex cursor-pointer items-center gap-x-[10px] rounded-full bg-white px-5 py-4 text-[15px] font-semibold text-blue-ui hover:bg-pastel-background-sky"
                                >
                                    {{ $i === 1 ? __('Lengkapi Profile anda') : __('Lanjut') }}
                                    <x-icon-chevron-right />
                                </button>
                            </a>
                        </div>
                        <a
                            href="/profile-filling"
                            wire:navigate
                            class="absolute bottom-10 right-10 text-lg font-bold text-white hover:font-extrabold"
                        >
                            Lewati
                        </a>
                    @endif
                </div>
            </div>
        @endfor
    </div>

    <script>
        let pages = document.querySelectorAll('.page');
        let nexts = document.querySelectorAll('.slide');
        let prevs = document.querySelectorAll('.prev');
        let leftZ = 0;
        let rightZ = 5;
        let cooldown = false;

        function handlePage(target) {
            const thisPage = target;
            console.log(thisPage);
            const index = thisPage.getAttribute('data-index');
            if (index == 1 || index == 4) {
                return;
            }
            if (!cooldown) {
                cooldown = true;
                setTimeout(() => {
                    cooldown = false;
                }, 1000);
                if (!thisPage.classList.contains('animationOpen') && !thisPage.classList.contains('animationClose')) {
                    rightZ += -1;
                    leftZ += 1;
                    thisPage.classList.add('animationOpen');
                    thisPage.style.zIndex = leftZ;
                } else if (thisPage.classList.contains('animationOpen')) {
                    thisPage.classList.remove('animationOpen');
                    thisPage.classList.add('animationClose');
                    leftZ += -1;
                    rightZ += 1;
                    thisPage.style.zIndex = rightZ;
                } else {
                    thisPage.classList.remove('animationClose');
                    thisPage.classList.add('animationOpen');
                    rightZ += -1;
                    leftZ += 1;
                    thisPage.classList.add('animationOpen');
                    thisPage.style.zIndex = leftZ;
                }
            }
        }
        console.log(pages[pages.length - 2]);
        nexts.forEach((slide, index) => {
            slide.addEventListener('click', (event) => handlePage(pages[index]));
        });
        prevs.forEach((prev, index) => {
            prev.addEventListener('click', (event) => handlePage(pages[index]));
        });
        pages.forEach((page, index) => {
            if (index === 3) {
                rightZ += -1;
                leftZ += 1;
                page.classList.add('animationOpen'); // Halaman pertama lebih depan
            }
        });
    </script>
</div>
