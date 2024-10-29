<?php

use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Services\UserService;

new #[Layout('layouts.app')] class extends Component {
    public $isAvailable;
    private $userService;
    public $username;
    public $isAdmin = true;

    public $transactionLabel = ['paid', 'pending'];
    public $transactionData = [60850000, 11250000];

    public $usersLabel = ['B2B User', 'B2C User', 'Praktisi'];
    public $usersData = [65, 35, 85];

    public array $feedbackPercentage = [];

    public function boot()
    {
        $this->userService = new UserService();
    }

    public function mount()
    {
        $this->username = $this->userService->getUsername();
        $this->isAvailable = true;

        $this->feedbackPercentage = [
            (object) [
                'title' => 'Aplikasi crash atau keluar tiba-tiba',
                'percentage' => 0,
            ],
            (object) [
                'title' => 'Layar tidak responsif (tidak bisa di-klik atau scroll)',
                'percentage' => 0,
            ],
            (object) [
                'title' => 'Waktu tes tiba-tiba berhenti atau tidak berjalan dengan baik',
                'percentage' => 0,
            ],
            (object) [
                'title' => 'Soal atau gambar tidak muncul dengan sempurna',
                'percentage' => 30,
            ],
            (object) [
                'title' => 'Kesulitan mengirim jawaban atau menyelesaikan tes',
                'percentage' => 10,
            ],
            (object) [
                'title' => 'Koneksi terputus atau tidak stabil',
                'percentage' => 80,
            ],
            (object) [
                'title' => 'Aplikasi lambat saat membuka soal',
                'percentage' => 20,
            ],
            (object) [
                'title' => 'Tombol atau navigasi tidak berfungsi',
                'percentage' => 0,
            ],
        ];
    }
}; ?>

<div class="ml-[30px] mt-5" x-data="{ transactionsDetailModal: false }">
    <div class="inline-flex items-center gap-x-2.5 text-blue-ui">
        <x-icon-clipboard />
        <span class="cursor-pointer text-sm font-medium">Beranda</span>
    </div>

    <h1 class="font-quicksand text-[30px] font-[600] text-[#1F2937]">Hi {{ $username }},</h1>
    <p class="text-sm text-[#6B7280]">Ini adalah aktifitas terakhir akun Anda.</p>
    @if ($this->isAdmin)
        <div class="space-y-5 pb-[100px] pr-[50px]">
            <div class="mt-10 flex w-full gap-x-10">
                <div class="w-[316px]">
                    <div class="flex w-full items-end justify-between">
                        <div class="flex">
                            <x-icon-briefcase class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                            <p class="text-sm text-[#1F2937]">Proyek Terbaru</p>
                        </div>
                        <a href="/dashboard" class="text-[9px] text-blue-ui underline">Lihat Semua Proyek</a>
                    </div>
                    <div class="mt-5 flex w-[316px] flex-col overflow-hidden rounded-xl">
                        <div class="h-[200px] w-full overflow-hidden rounded-xl">
                            <img
                                src="/private/thumbnails/career-interest-test.jpg"
                                alt="thumbnail test"
                                class="h-full w-full object-cover"
                            />
                        </div>

                        <div class="flex flex-1 flex-col gap-y-[16px] overflow-hidden">
                            <div class="mt-5">
                                <h1 class="text-base font-semibold">
                                    {{-- {{ $test->name }} --}}
                                    Tes Minat Karir
                                </h1>
                                <p class="mt-[10px] text-xs font-normal text-[#6B7280]">Kode Tes: 987654</p>
                                <p class="text-xs font-normal text-[#6B7280]">Pt. Unilever Indonesia</p>
                            </div>
                            <p class="text-sm font-normal text-[#6B7280]">
                                {{-- {{ $test->description }} --}}
                                Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang
                                mencakup kemampuan verbal, numerik, dan spasial.
                            </p>
                            <div class="h-[1px] w-full bg-gray-200"></div>

                            {{-- btootm --}}
                            <div class="flex flex-1 items-end justify-between gap-2 font-bold">
                                <a href="/my-test/gs68ga9qmmkxmzllltu32lv4/detail">
                                    <x-buttons.primary-button
                                        type="button"
                                        :disabled="false"
                                        class="whitespace-nowrap rounded-md border-none bg-sky-100 px-4 py-3 text-[15px] font-semibold text-blue-ui"
                                    >
                                        Detil Proyek
                                    </x-buttons.primary-button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex-1">
                    <div class="flex w-full items-end justify-between">
                        <div class="flex">
                            <x-icon-bar-chart-3 class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                            <p class="text-sm text-[#1F2937]">Statistik</p>
                        </div>
                    </div>
                    <div class="mt-5 flex h-[250px] w-full gap-x-[30px]">
                        <div class="flex-1 rounded-lg border border-[#E4F2FF] bg-[#F2F8FD] py-[30px]">
                            <div class="flex w-full gap-x-[30px] px-[22px]">
                                <div
                                    class="h-[100px] w-[100px]"
                                    x-data="{ chart: null }"
                                    x-init="
                                        chart = new Chart(document.getElementById('myChart').getContext('2d'), {
                                            type: 'doughnut',
                                            data: {
                                                datasets: [
                                                    {
                                                        data: $wire.transactionData,
                                                        backgroundColor: ['#14B8A6', '#6B7280'],
                                                        borderWidth: 0,
                                                    },
                                                ],
                                            },
                                            options: {
                                                plugins: {
                                                    tooltip: {
                                                        enabled: false,
                                                    },
                                                },
                                            },
                                        })
                                    "
                                >
                                    <canvas id="myChart" width="100" height="100"></canvas>
                                </div>
                                <div class="flex flex-col">
                                    <div class="">
                                        <p class="text-xs text-[#6B7280]">Tagihan Lunas</p>
                                        <p class="text-lg font-semibold text-[#14B8A6]">
                                            @currency($this->transactionData[0])
                                        </p>
                                    </div>
                                    <div class="mt-5">
                                        <p class="text-xs text-[#6B7280]">Tagihan Belum Lunas</p>
                                        <p class="text-lg font-semibold">@currency($this->transactionData[1])</p>
                                    </div>
                                </div>
                            </div>
                            <hr class="mx-[30px] my-5" />
                            <div class="flex w-full flex-col items-center">
                                <p class="text-xs text-[#6B7280]">Total Transaksi</p>
                                <p class="text-2xl font-semibold text-blue-ui">
                                    @currency($this->transactionData[0] + $this->transactionData[1])
                                </p>
                            </div>
                        </div>
                        <div class="flex-1 rounded-lg border border-[#E4F2FF] bg-[#F2F8FD] py-5 pl-[10px]">
                            <div
                                class="thin-scrollbar h-full w-full overflow-hidden"
                                x-data="{ chart: null }"
                                x-init="
                                    chart = new Chart(document.getElementById('barChart').getContext('2d'), {
                                        type: 'bar',
                                        data: {
                                            labels: $wire.usersLabel,
                                            datasets: [
                                                {
                                                    data: $wire.usersData,
                                                    backgroundColor: ['#F3D400', '#6B7280', '#1982D2'],
                                                    borderWidth: 0,
                                                    barThickness: 30,
                                                    categoryPercentage: 0.1,
                                                },
                                            ],
                                        },
                                        options: {
                                            responsive: true,
                                            maintainAspectRatio: false,
                                            scales: {
                                                y: {
                                                    beginAtZero: true,
                                                    ticks: {
                                                        stepSize: 20,
                                                        padding: 15,
                                                    },
                                                    border: {
                                                        display: false, // Menghilangkan garis dekat angka di sumbu Y
                                                    },
                                                },
                                                x: {
                                                    offset: true,
                                                    grid: {
                                                        display: false,
                                                        offset: true,
                                                    },
                                                },
                                            },
                                            plugins: {
                                                legend: {
                                                    display: false,
                                                },
                                            },
                                        },
                                    })
                                "
                            >
                                <canvas id="barChart" class="h-full w-full"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="mt-[50px] flex h-[100px] w-full">
                        <div class="flex grow flex-col items-center justify-center">
                            <h1 class="text-[90px] font-semibold leading-none tracking-tight text-blue-ui">10</h1>
                            <p class="text-sm font-medium tracking-wider">Total Proyek</p>
                        </div>
                        <div class="flex grow flex-col items-center justify-center">
                            <h1 class="text-[90px] font-semibold leading-none tracking-tight text-blue-ui">32</h1>
                            <p class="text-sm font-medium tracking-wider">Total Tes</p>
                        </div>
                        <div class="flex grow flex-col items-center justify-center">
                            <h1 class="text-[90px] font-semibold leading-none tracking-tight text-blue-ui">173</h1>
                            <p class="text-sm font-medium tracking-wider">Total Klien</p>
                        </div>
                    </div>
                </div>
            </div>
            <hr />
            {{-- tes favorit --}}
            <div class="mt-[10px] flex w-full items-end justify-between">
                <div class="flex items-center">
                    <x-icon-bar-chart-3 class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                    <p class="text-sm text-[#1F2937]">Tes Favorit</p>
                </div>
                <a href="/dashboard" class="text-[9px] text-blue-ui underline">Lihat Semua Tes</a>
            </div>
            <div class="flex w-full gap-x-[30px]">
                {{-- card --}}
                @for ($i = 0; $i < 3; $i++)
                    <div class="mt-5 flex grow flex-col overflow-hidden rounded-xl border bg-white">
                        <div class="h-[225px] w-full">
                            <img
                                src="/private/thumbnails/career-interest-test.jpg"
                                alt="thumbnail test"
                                class="h-full w-full object-cover"
                            />
                        </div>

                        <div class="flex flex-1 flex-col gap-y-[16px] overflow-hidden p-5">
                            <h1 class="text-base font-semibold">
                                {{-- {{ $test->name }} --}}
                                Tes Minat Karir
                            </h1>

                            <p class="text-sm font-normal text-[#6B7280]">
                                {{-- {{ $test->description }} --}}
                                Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang
                                mencakup kemampuan verbal, numerik, dan spasial.
                            </p>
                            <div class="h-[1px] w-full bg-gray-200"></div>

                            {{-- btootm --}}
                            <div class="flex flex-1 items-end justify-between gap-2 font-bold">
                                <a href="/my-test/gs68ga9qmmkxmzllltu32lv4/detail">
                                    <x-buttons.primary-button
                                        type="button"
                                        :disabled="false"
                                        class="whitespace-nowrap rounded-md border-none bg-sky-100 px-4 py-3 text-[15px] font-semibold text-blue-ui"
                                    >
                                        Detil Proyek
                                    </x-buttons.primary-button>
                                </a>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>

            {{-- feedback --}}
            <hr />
            <div class="mt-[10px] flex w-full items-end justify-between">
                <div class="flex items-center">
                    <x-icon-messages-square class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                    <p class="text-sm text-[#1F2937]">Feedback</p>
                </div>
                <a href="/dashboard" class="text-[9px] text-blue-ui underline">Lihat Semua Tes</a>
            </div>

            <div class="flex h-[100px] w-full justify-center gap-x-[60px]">
                <div class="flex flex-col items-center justify-center">
                    <h1 class="text-[90px] font-semibold leading-none tracking-tight text-blue-ui">210</h1>
                    <p class="text-sm font-medium tracking-wider">Total Responden</p>
                </div>
                <div class="flex flex-col items-center justify-center">
                    <h1 class="text-[90px] font-semibold leading-none tracking-tight text-blue-ui">578</h1>
                    <p class="text-sm font-medium tracking-wider">Total Peserta</p>
                </div>
            </div>
            @foreach ($this->feedbackPercentage as $item)
                {{-- percentage --}}
                <div class="w-full">
                    <div class="flex w-full justify-between">
                        <p class="text-sm text-[#1F2937]">{{ $item->title }}</p>
                        <p class="text-sm font-medium text-[#1F2937]">{{ $item->percentage }}%</p>
                    </div>
                    <div class="mt-[10px] h-[10px] w-full overflow-hidden rounded-full bg-[#F3F4F6]">
                        <div
                            class="h-full rounded-full bg-blue-ui"
                            style="width: {{ $item->percentage == 0 ? 10 . 'px' : $item->percentage . '%' }}"
                        ></div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="mt-10 flex w-full gap-x-10 pr-5">
            {{-- left --}}
            <div class="">
                <div class="mb-5 flex">
                    <x-icon-list-todo-white class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                    <p class="text-sm text-[#1F2937]">Test Anda</p>
                </div>
                @if ($this->isAvailable)
                    <div class="flex h-[543px] w-[316px] flex-col overflow-hidden border">
                        <div class="h-[200px] w-full">
                            <img
                                src="/private/thumbnails/career-interest-test.jpg"
                                alt="thumbnail test"
                                class="h-full w-full object-cover"
                            />
                        </div>

                        <div class="flex flex-1 flex-col gap-y-[16px] overflow-hidden p-[20px]">
                            <div class="">
                                <h1 class="text-base font-semibold">
                                    {{-- {{ $test->name }} --}}
                                    Tes Minat Karir
                                </h1>
                                <p class="text-xs font-normal text-[#6B7280]">Kode Tes: 987654</p>
                            </div>
                            <p class="text-sm font-normal">
                                {{-- {{ $test->description }} --}}
                                Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang
                                mencakup kemampuan verbal, numerik, dan spasial.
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
                                            {{-- {{ $this->getScheduledDate() }} --}}
                                            19 Agustus 2024
                                        </p>
                                    </div>
                                    <div class="flex">
                                        <x-icon-clock-5 class="h-[16px] w-[16px]" />

                                        <p class="ms-[8px] text-sm font-medium">
                                            {{-- {{ $this->getScheduledTime() }} --}}
                                            09.00 - 10.00 WIB
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="h-[1px] w-full bg-gray-200"></div>

                            {{-- btootm --}}
                            <div class="flex flex-1 items-end justify-between gap-2 font-bold">
                                <a href="/my-test/gs68ga9qmmkxmzllltu32lv4/detail">
                                    <x-buttons.primary-button
                                        type="button"
                                        :disabled="false"
                                        class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
                                    >
                                        Detail Tes
                                    </x-buttons.primary-button>
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div
                        class="flex h-[543px] w-[316px] flex-col items-center justify-between overflow-hidden rounded-xl border bg-radial-gradient-sky p-7"
                    >
                        <x-icon-header-ui class="h-[38px] w-[118px] self-start text-[#1982D2]" />
                        <x-icon-hero-profile class="h-[213px] w-[213px]" />
                        <a href="/digital-psychotest" wire:navigate>
                            <x-buttons.primary-button
                                type="button"
                                :disabled="false"
                                class="block min-h-10 w-[246px] py-3 text-[14px] text-white"
                            >
                                Lihat Psikotes Digital Lainnya
                            </x-buttons.primary-button>
                        </a>
                    </div>
                @endif
            </div>
            {{-- right --}}
            <div class="flex w-full flex-col gap-y-[33px]">
                <div class="w-full shrink-0">
                    <div class="mb-5 flex w-full items-end justify-between">
                        <div class="flex">
                            <x-icon-ticket-white class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                            <p class="text-sm text-[#1F2937]">Transaksi</p>
                        </div>
                        @if ($this->isAvailable)
                            <a
                                href="#"
                                class="text-[9px] text-blue-ui underline decoration-blue-ui decoration-1 underline-offset-4"
                            >
                                Lihat Semua Transaksi
                            </a>
                        @endif
                    </div>
                    @if ($this->isAvailable)
                        <div class="flex w-full flex-col gap-y-5 border-t pt-5">
                            <h1 class="text-lg font-semibold text-[#1F2937]">Tes Asesmen Kelompok</h1>
                            <div class="flex w-full gap-x-[60px]">
                                <div class="shrink-0">
                                    <h3 class="text-xs font-normal text-[#6B7280]">Kode Tes</h3>
                                    <p class="font-mediumt- text-sm text-[#1F2937]">12346758699</p>
                                </div>
                                <div class="shrink-0">
                                    <h3 class="text-xs font-normal text-[#6B7280]">Perusahaan</h3>
                                    <p class="text-sm font-medium text-[#1F2937]">PT. Monsterdata Asia</p>
                                </div>
                                <div class="shrink-0">
                                    <h3 class="text-xs font-normal text-[#6B7280]">Nomor Transaksi</h3>
                                    <p class="text-sm font-medium text-[#1F2937]">123456789</p>
                                </div>
                                <div class="shrink-0">
                                    <h3 class="text-xs font-normal text-[#6B7280]">Batas Waktu Pembayaran</h3>
                                    <p class="text-xs font-bold text-tertiary-red" id="timer">03:02:23</p>
                                    <input type="hidden" value="{{ 7200 }}" />
                                </div>
                            </div>
                            <div class="text-xs font-normal text-[#6B7280]">
                                <h3>Total Bayar</h3>
                                <div class="flex gap-x-5">
                                    <p class="text-lg font-bold text-blue-ui">Rp 1.250.000</p>
                                    <span
                                        class="flex items-center justify-center rounded-3xl bg-[#FEF9C3] pl-[6px] pr-[15px] text-[#854D0E]"
                                    >
                                        <x-icon-hourglass class="mr-[5px]" />
                                        Menunggu Pembayaran
                                    </span>
                                </div>
                            </div>
                            <button
                                x-on:click="transactionsDetailModal = true"
                                class="w-fit rounded-lg border border-blue-ui px-3 py-3 text-[15px] font-semibold text-blue-ui"
                            >
                                Detail Transaksi
                            </button>
                        </div>
                    @else
                        <div
                            class="flex w-full flex-col items-center justify-center rounded-xl border border-[#E4F2FF] bg-[#F2F8FD] py-[27px]"
                        >
                            <x-icon-wallet />
                            <p class="mt-5 text-center text-xs text-[#9CA3AF]">
                                Anda belum memiliki
                                <br />
                                Transaksi Pembelian/Pembayaran
                            </p>
                        </div>
                    @endif
                </div>

                <div class="w-full shrink-0">
                    <div class="mb-5 flex w-full items-end justify-between">
                        <div class="flex">
                            <x-icon-ticket-white class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                            <p class="text-sm text-[#1F2937]">Voucher</p>
                        </div>
                        @if ($this->isAvailable)
                            <a
                                href="#"
                                class="text-[9px] text-blue-ui underline decoration-blue-ui decoration-1 underline-offset-4"
                            >
                                Lihat Semua Voucher
                            </a>
                        @endif
                    </div>
                    @if ($this->isAvailable)
                        <div class="w-full border-t pt-[32px]">
                            <div class="flex w-full items-start justify-between">
                                <div class="flex">
                                    <div class="mr-[40px] flex w-[130px] flex-col items-center">
                                        <div class="flex h-[92px] text-blue-ui">
                                            <p
                                                {{-- -top-[35px] --}}
                                                class="relative -top-[14px] self-start text-[94px] font-semibold"
                                            >
                                                1
                                            </p>
                                            <span
                                                {{-- absolute left-[115px] top-[85px] --}}
                                                class="self-end text-sm font-light"
                                            >
                                                /30
                                            </span>
                                        </div>
                                        <p
                                            {{-- absolute left-[25px] top-[80px] --}}
                                            class="mt-2 text-[10px] font-light text-[#6B7280]"
                                        >
                                            Voucher Tersedia
                                        </p>
                                    </div>
                                    <div class="mr-[80px] mt-2">
                                        <h3 class="text-lg font-semibold text-[#1F2937]">Tes Intelegensi (IQ)</h3>
                                        <div class="mt-[14px] flex gap-x-10">
                                            <span class="shrink-0">
                                                <h3 class="text-xs font-normal text-[#6B7280]">Kode Tes</h3>
                                                <p class="text-sm font-medium text-[#1F2937]">12346758699</p>
                                            </span>
                                            <span class="shrink-0">
                                                <h3 class="text-xs font-normal text-[#6B7280]">Kode Tes</h3>
                                                <p class="text-sm font-medium text-[#1F2937]">12346758699</p>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <button
                                    class="mt-[17px] w-fit rounded-lg border border-blue-ui px-3 py-3 text-[15px] font-semibold text-blue-ui"
                                >
                                    Distribusikan
                                </button>
                            </div>
                        </div>
                    @else
                        <div
                            class="flex w-full flex-col items-center justify-center rounded-xl border border-[#E4F2FF] bg-[#F2F8FD] py-[27px]"
                        >
                            <x-icon-broken-card />
                            <p class="mt-5 text-center text-xs text-[#9CA3AF]">
                                Anda belum memiliki
                                <br />
                                Voucher untuk didistribusikan
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        {{-- modal --}}
        <div
            class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/30 backdrop-blur-md"
            x-bind:class="{
                'hidden': ! transactionsDetailModal,
                'grid': transactionsDetailModal,
            }"
            x-show="transactionsDetailModal"
        >
            <fieldset
                class="flex h-auto w-[1024px] gap-x-5 rounded-[20px] bg-white p-5 shadow"
                x-on:click.away="transactionsDetailModal = false"
            >
                <div class="flex h-[543px] w-[350px] flex-col overflow-hidden">
                    <div class="h-[200px] w-full overflow-hidden rounded-lg">
                        <img
                            src="/private/thumbnails/career-interest-test.jpg"
                            alt="thumbnail test"
                            class="h-full w-full object-cover"
                        />
                    </div>

                    <div class="flex flex-1 flex-col gap-y-[16px] p-[20px]">
                        <div class="">
                            <h1 class="text-base font-semibold">
                                {{-- {{ $test->name }} --}}
                                Tes Minat Karir
                            </h1>
                            <p class="text-xs font-normal text-[#6B7280]">Kode Tes: 987654</p>
                        </div>
                        <p class="text-sm font-normal text-[#6B7280]">
                            {{-- {{ $test->description }} --}}
                            Tes Intelegensi digunakan untuk penilaian tingkat kemampuan kognitif seseorang, yang
                            mencakup kemampuan verbal, numerik, dan spasial.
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
                                        {{-- {{ $this->getScheduledDate() }} --}}
                                        19 Agustus 2024
                                    </p>
                                </div>
                                <div class="flex">
                                    <x-icon-clock-5 class="h-[16px] w-[16px]" />

                                    <p class="ms-[8px] text-sm font-medium">
                                        {{-- {{ $this->getScheduledTime() }} --}}
                                        09.00 - 10.00 WIB
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="h-[1px] w-full bg-gray-200"></div>

                        {{-- btootm --}}
                        <div class="flex flex-1 items-end justify-between gap-2 font-bold">
                            <a href="/my-test/gs68ga9qmmkxmzllltu32lv4/detail">
                                <x-buttons.primary-button
                                    type="button"
                                    :disabled="false"
                                    class="h-[46px] w-[102px] rounded-md border-blue-ui bg-transparent text-[15px] font-semibold text-blue-ui"
                                >
                                    Detail Tes
                                </x-buttons.primary-button>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="flex w-full flex-col">
                    <div class="flex w-full justify-between">
                        <h1 class="text-2xl font-semibold text-[#1F2937]">Detail Transaksi</h1>
                        <span
                            class="flex items-center justify-center rounded-3xl bg-[#FEF9C3] pl-[6px] pr-[15px] text-[#854D0E]"
                        >
                            <x-icon-hourglass class="mr-[5px]" />
                            Menunggu Pembayaran
                        </span>
                    </div>
                    <div class="mt-5 grid w-full grid-cols-3 gap-3">
                        <div class="">
                            <h3 class="text-xs font-normal text-[#6B7280]">Nama</h3>
                            <p class="text-sm font-medium text-[#1F2937]">Dewi Ariyani</p>
                        </div>
                        <div class="col-span-2">
                            <h3 class="text-xs font-normal text-[#6B7280]">Perusahaan</h3>
                            <p class="text-sm font-medium text-[#1F2937]">PT. Monsterdata Asia</p>
                        </div>
                        <div class="">
                            <h3 class="text-xs font-normal text-[#6B7280]">Nomor Transaksi</h3>
                            <p class="text-sm font-medium text-[#1F2937]">12346758699</p>
                        </div>
                        <div class="">
                            <h3 class="text-xs font-normal text-[#6B7280]">Tanggal Transaksi</h3>
                            <p class="font-mediumt- text-sm text-[#1F2937]">12/08/2024</p>
                        </div>
                        <div class="">
                            <h3 class="text-xs font-normal text-[#6B7280]">No Tagihan</h3>
                            <p class="font-mediumt- text-sm text-[#1F2937]">1234/TES/199827</p>
                        </div>
                        <div class="">
                            <h3 class="text-xs font-normal text-[#6B7280]">Channel Pembayaran</h3>
                            <p class="font-mediumt- text-sm text-[#1F2937]">Bank BCA</p>
                        </div>
                        <div class="">
                            <h3 class="text-xs font-normal text-[#6B7280]">Akun Virtual</h3>
                            <p class="text-sm font-medium text-[#1F2937]">1234552678882</p>
                        </div>
                        <div class="">
                            <h3 class="text-xs font-normal text-[#6B7280]">Batas Waktu Pembayaran</h3>
                            <p class="text-sm font-bold text-tertiary-red" id="timer-modal">03:01:28</p>
                        </div>
                    </div>
                    <hr class="mb-[29px] mt-4" />
                    <div class="flex h-full w-full flex-col items-end">
                        <div class="w-full flex-1 rounded-2xl border">
                            <div class="flex w-full justify-between px-4 py-3 text-base font-medium text-[#1F2937]">
                                <p>Jumlah</p>
                                <p>1</p>
                            </div>
                            <div
                                class="flex w-full justify-between border-t px-4 py-3 text-base font-medium text-[#1F2937]"
                            >
                                <p>Harga</p>
                                <p>Rp 250.000</p>
                            </div>
                            <div
                                class="flex w-full justify-between border-t px-4 py-3 text-base font-medium text-[#1F2937]"
                            >
                                <p>Ppn 10%</p>
                                <p>Rp 25.000</p>
                            </div>
                            <div
                                class="flex w-full justify-between border-t px-4 py-3 text-base font-medium text-[#1F2937]"
                            >
                                <p>Discount</p>
                                <p>Rp 0</p>
                            </div>
                            <div class="flex w-full justify-between border-t bg-[#E5E7EB] px-4 py-3 font-bold">
                                <p class="text-base text-[#1F2937]">Total Bayar</p>
                                <p class="text-xl text-blue-ui">Rp 275.000</p>
                            </div>
                        </div>
                        <button class="mt-7 rounded-xl bg-blue-ui px-3 py-3 text-white">Cek Status Pembayaran</button>
                    </div>
                </div>
            </fieldset>
        </div>
    @endif
</div>

@script
    <script>
        const HOUR = 3600;
        const MINUTE = 60;
        const SECOND = 1;
        const EXAMINATION_TIME = Number(document.querySelector('#timer+input[type="hidden"]').value);
        const Second = (initial) => initial * 1000;

        let remainingTime = EXAMINATION_TIME;

        const timer = document.getElementById('timer');
        const timerModal = document.getElementById('timer-modal');

        const showTimer = (time, type) => {
            const _timer = (x, y) => new Date(Second(time)).toISOString().substr(x, y);
            return time < HOUR ? _timer(14, 5) : _timer(11, 8);
        };
        const stopTimer = (timerInterval) => {
            remainingTime <= 0 && clearInterval(timerInterval);
        };
        const timeLeftDisplay = (currentTime) => {
            timer.innerText = showTimer(currentTime);
            timerModal.innerText = showTimer(currentTime);
        };

        // ? SILAHKAN AKTIFKAN FITUR PEWAKTU MUNDUR BILA DIPERLUKAN
        const timerDisplayInterval = setInterval(() => {
            remainingTime--;
            timeLeftDisplay(remainingTime);
            stopTimer(timerDisplayInterval);
        }, Second(1));
    </script>
@endscript
