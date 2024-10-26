<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public $tab;
    public $tabSelected;

    // modal
    public $detailModalState = false;
    public $modalData;
    public $modalType = 'test_detail';

    // reference
    public $fakeData;
    public $paidData;
    public $pendingData;
    public $homePageData;
    public function divedArrayByStatus($status)
    {
        return array_filter($this->fakeData, function ($item) use ($status) {
            return $item->status === $status;
        });
    }
    public function mount()
    {
        $this->fakeData = [
            (object) [
                'title' => 'Tes Minat Karir',
                'description' =>
                    'Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatum quo asperiores sint quisquam et eveniet repudiandae voluptate corrupti labore earum!',
                'test_code' => '1020301',
                'isBooked' => false,
                'price' => '100000',
                'bill_number' => '31233131',
                'transaction_number' => '123321123',
                'transaction_channel' => 'Bank BCA',
                'transaction_data' => '12/08/2024',
                'test_date' => '09.00 - 10.00 WIB',
                'status' => 'paid',
            ],
            (object) [
                'title' => 'Tes Kecerdasan Emosional',
                'description' =>
                    'Lorem ipsum dolor sit amet consectetur adipisicing elit. Praesentium veritatis sequi quibusdam reiciendis.',
                'test_code' => '1020302',
                'isBooked' => false,
                'price' => '150000',
                'bill_number' => '31233132',
                'transaction_number' => '123321124',
                'transaction_channel' => 'Bank BRI',
                'transaction_data' => '15/08/2024',
                'test_date' => '10.00 - 11.00 WIB',
                'status' => 'process',
            ],
            (object) [
                'title' => 'Tes Kepribadian',
                'description' => 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Maxime, commodi!',
                'test_code' => '1020303',
                'isBooked' => true,
                'price' => '120000',
                'bill_number' => '31233133',
                'transaction_number' => '123321125',
                'transaction_channel' => 'Bank Mandiri',
                'transaction_data' => '20/08/2024',
                'test_date' => '11.00 - 12.00 WIB',
                'status' => 'process',
            ],
            (object) [
                'title' => 'Tes Bakat dan Minat',
                'description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit, rem.',
                'test_code' => '1020304',
                'isBooked' => false,
                'price' => '130000',
                'bill_number' => '31233134',
                'transaction_number' => '123321126',
                'transaction_channel' => 'Bank BNI',
                'transaction_data' => '25/08/2024',
                'test_date' => '13.00 - 14.00 WIB',
                'status' => 'paid',
            ],
        ];
        $this->paidData = $this->divedArrayByStatus('paid');
        $this->pendingData = $this->divedArrayByStatus('process');
        $this->homePageData = $this->fakeData;
        $this->modalData = $this->fakeData[0];
        $this->tab = [
            (object) [
                'key' => 'all',
                'label' => 'Semua Tes',
                'icon' => 'list-todo-white',
                'counter' => false,
            ],
            (object) [
                'key' => 'payment_process',
                'label' => 'Proses Bayar',
                'icon' => 'clipboard-signature',
                'counter' => true,
                'counterColor' => '#DBEAFE',
                'textCounterColor' => '#1E40AF',
                'arrayToCount' => $this->pendingData,
            ],
            (object) [
                'key' => 'settled',
                'label' => 'Lunas',
                'icon' => 'check-square',
                'counter' => true,
                'counterColor' => '#CCFBF1',
                'textCounterColor' => '#115E59',
                'arrayToCount' => $this->paidData,
            ],
        ];
        $this->tabSelected = $this->tab[0]->key;
    }
    #[On('changeTab')]
    function changeTab($tab)
    {
        $this->tabSelected = $tab;
        if ($tab == 'payment_process') {
            $this->homePageData = $this->pendingData;
        } elseif ($tab == 'settled') {
            $this->homePageData = $this->paidData;
        } else {
            $this->homePageData = $this->fakeData;
        }
    }
    #[On('search something')]
    function search($query)
    {
        $filteredQuery = strtoupper(str_replace(' ', '', $query));
        $matchingData = array_filter($this->fakeData, function ($query) use ($filteredQuery) {
            $filteredData = strtoupper(str_replace(' ', '', $query->title));
            return strpos($filteredData, $filteredQuery) !== false;
        });
        $this->homePageData = $matchingData;
    }
    public function modalHandler($type = null, $test_code = null)
    {
        $this->detailModalState = ! $this->detailModalState;
        $this->modalType = $type;
        if (is_null($type)) {
            $this->modalType = $type;
            return;
        }

        array_filter($this->fakeData, function ($item) use ($test_code) {
            if ($item->test_code === $test_code) {
                $this->modalData = $item;
            }
        });
    }
}; ?>

<div class="flex h-screen w-full flex-col overflow-y-auto pl-9 pr-[56px]">
    <h2 class="mb-6 pt-9 font-quicksand text-3xl font-bold">Transaksi</h2>
    <div class="flex h-auto w-full">
        {{-- search --}}
        <livewire:components.search placeholder="{{ __('Cari Tes') }}" />

        {{-- tab container --}}
        <livewire:components.tab :tab="$tab" :tabSelected="$tabSelected" />
    </div>
    <div class="mt-10 flex w-full flex-1 flex-wrap gap-[30px] pb-5">
        @foreach ($this->homePageData as $item)
            <div class="max-h-fit min-h-[500px] w-[316px] shrink-0 overflow-hidden rounded-lg border bg-white">
                {{-- img --}}
                <div
                    class="relative h-[200px] w-full bg-cover bg-center"
                    style="background-image: url(/private/thumbnails/career-interest-test.jpg)"
                >
                    <x-badge-icon
                        text="{{ $item->status == 'paid' ? 'Lunas' : 'Menunggu Pembayaran' }}"
                        icon="{{ $item->status == 'paid' ? 'check' : 'hourglass' }}"
                        :classNames="[
                            'icon' => 'w-[14px] h-[14px] ' . ($item->status == 'paid' ? 'text-tertiary-green' : 'text-[#854D0E]'),
                            'container' => 'absolute right-3 top-3 ' . ($item->status == 'paid' ? 'bg-[#CCFBF1] text-tertiary-green' : 'bg-[#FEF9C3] text-[#854D0E]')
                        ]"
                    />
                </div>
                {{-- card body container --}}
                <div class="flex w-full flex-col gap-y-4 p-5">
                    <div class="flex w-full items-center justify-between">
                        <p class="text-base font-semibold">{{ $item->title }}</p>
                        <x-bookmark-svg
                            width="20px"
                            height="20px"
                            fill="{{ $item->isBooked ? '#1982D2' : '#FFFF' }}"
                            cursor="cursor-default"
                            stroke="#1982D2"
                        />
                    </div>
                    {{-- border --}}
                    <div class="item flex w-full items-center gap-x-4">
                        <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Detil Transaksi</p>
                        <div class="h-[1px] w-full bg-slate-200"></div>
                    </div>
                    {{-- test info --}}
                    <div class="grid w-full grid-cols-2 gap-y-10 py-[10px]">
                        <div class="">
                            <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Jadwal Test</p>
                            <p class="text-sm font-medium">9 Agustus 2024</p>
                        </div>
                        <div class="">
                            <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Waktu Pengerjaan</p>
                            <p class="text-sm font-medium">{{ $item->test_date }}</p>
                        </div>
                        <div class="">
                            <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Nomor Transaksi</p>
                            <p class="text-sm font-medium">{{ $item->transaction_number }}</p>
                        </div>
                        <div class="">
                            <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Tanggal Transaksi</p>
                            <p class="text-sm font-medium">{{ $item->transaction_data }}</p>
                        </div>
                    </div>
                    {{-- border --}}
                    <div class="h-[1px] w-full bg-[#E5E7EB]"></div>

                    <div class="flex w-full items-center justify-between">
                        <div class="">
                            <p class="text-xl font-semibold text-blue-ui">@currency($item->price)</p>
                            <p class="text-[9px] italic text-[#6B7280]">Termasuk Ppn 10%</p>
                        </div>
                        <button
                            class="rounded-lg border border-blue-ui bg-transparent px-3 py-2 text-[14px] font-medium text-blue-ui"
                            wire:click="modalHandler('test_detail' , '{{ $item->test_code }}')"
                        >
                            Detil Tes
                        </button>
                    </div>
                    <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                    <p
                        class="w-full cursor-pointer text-center text-[12px] font-medium underline"
                        wire:click="modalHandler('transaction_detail' , '{{ $item->test_code }}')"
                    >
                        Detail Transaksi
                    </p>
                </div>
            </div>
        @endforeach
    </div>

    @if ($this->detailModalState)
        <div
            class="absolute left-0 flex h-screen w-full items-center justify-center bg-black/30 backdrop-blur-md"
            wire:click="modalHandler()"
        >
            <div
                class="thin-scrollbar flex h-[90%] w-[90%] gap-x-5 overflow-y-auto rounded-lg bg-white p-5"
                onclick="event.stopPropagation()"
            >
                {{-- left --}}
                <div class="flex h-full w-[330px] flex-col overflow-hidden rounded-lg">
                    <div
                        class="relative h-[200px] w-full bg-cover bg-center"
                        style="background-image: url(/private/thumbnails/career-interest-img.jpg)"
                    ></div>
                    <div class="flex flex-1 flex-col gap-y-4 p-5">
                        @if ($this->modalType == 'transaction_detail')
                            <div class="">
                                <h1 class="text-base font-semibold">{{ $this->modalData->title }}</h1>
                                <p class="text-sm font-normal text-[#6B7280]">
                                    Kode Tes : {{ $this->modalData->test_code }}
                                </p>
                            </div>
                            <p class="thin-scrollbar max-h-[80px] overflow-y-auto text-sm font-normal text-[#6B7280]">
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Delectus necessitatibus quae
                                atque ipsum illo. Quia aliquid iste consectetur cupiditate? Rem dolores, quod aspernatur
                                aliquid nesciunt reprehenderit asperiores non neque dolorem iure, consequatur cumque
                                minima, voluptatum numquam ipsa nulla quas iusto. Nihil assumenda quas nemo ipsam id
                                magni eum consequuntur rerum!
                            </p>
                            <div class="flex w-full items-center gap-x-4">
                                <p class="whitespace-nowrap text-sm font-normal text-[#6B7280]">Perkiraan Jadwal Tes</p>
                                <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                            </div>
                            <div class="flex h-[48px] w-full items-center justify-between">
                                {{-- date & time --}}
                                <div class="">
                                    <div class="mb-[8px] flex">
                                        <x-icon-calendar-check-2 />
                                        <p class="ms-[8px] text-sm font-medium">19 Augustus 2024</p>
                                    </div>
                                    <div class="flex">
                                        <x-icon-clock-5 class="h-[16px] w-[16px]" />
                                        <p class="ms-[8px] text-sm font-medium">
                                            {{ $this->modalData->test_date }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                            <div class="flex flex-1 items-start justify-start">
                                <button class="rounded-md border border-blue-ui bg-transparent px-3 py-2 text-blue-ui">
                                    Detil Tes
                                </button>
                            </div>
                        @else
                            <p class="text-base font-semibold">Subtest</p>
                            <div class="">
                                @for ($i = 0; $i < 6; $i++)
                                    <ul
                                        class="mb-2 h-fit list-disc border-b text-[#1F2937] *:text-xs *:font-medium marker:text-[#6B7280]"
                                    >
                                        <li class="mb-2 ml-8">Similarities</li>
                                    </ul>
                                @endfor
                            </div>
                            <p class="text-base font-semibold">Total Waktu</p>
                            <p class="text-base text-[#1F2937]">± 50 menit - 1 jam</p>
                        @endif
                    </div>
                </div>
                {{-- right --}}
                <div class="flex flex-1 flex-col">
                    <div class="flex w-full items-center justify-between">
                        <p class="font-quicksand text-[30px] font-semibold">
                            {{ $this->modalType == 'transaction_detail' ? 'Detil Transaksi' : $this->modalData->title }}
                        </p>
                        @if ($this->modalType == 'transaction_detail')
                            <x-badge-icon
                                text="{{ $this->modalData->status == 'paid' ? 'Lunas' : 'Menunggu Pembayaran' }}"
                                icon="{{ $this->modalData->status == 'paid' ? 'check' : 'hourglass' }}"
                                :classNames="[
                                    'icon' => 'w-[14px] h-[14px] ' . ($this->modalData->status == 'paid' ? 'text-tertiary-green' : 'text-[#854D0E]'),
                                    'container' => '' . ($this->modalData->status == 'paid' ? 'bg-[#CCFBF1] text-tertiary-green' : 'bg-[#FEF9C3] text-[#854D0E]')
                                ]"
                            />
                        @endif
                    </div>
                    @if ($this->modalType == 'transaction_detail')
                        {{-- grid --}}
                        <div class="grid h-[184px] w-full grid-cols-3 gap-y-3 py-[10px]">
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Nama</p>
                                <p class="text-sm font-medium">Joko</p>
                            </div>
                            <div class="col-span-2">
                                <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Perusahaan</p>
                                <p class="text-sm font-medium">PT.Monsterdata Asia</p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Nomor Transaksi</p>
                                <p class="text-sm font-medium">{{ $this->modalData->transaction_number }}</p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Tanggal Transaksi</p>
                                <p class="text-sm font-medium">{{ $this->modalData->transaction_data }}</p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">No Tagihan</p>
                                <p class="text-sm font-medium">{{ $this->modalData->bill_number }}</p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Channel Pembayaran</p>
                                <p class="text-sm font-medium">{{ $this->modalData->transaction_channel }}</p>
                            </div>
                            <div class="">
                                <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">Akun Virtual</p>
                                <p class="text-sm font-medium">4243324</p>
                            </div>

                            @if ($this->modalData->status = 'paid')
                                <div class="">
                                    <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">
                                        Tanggal Pembayaran
                                    </p>
                                    <p class="text-sm font-medium">{{ $this->modalData->transaction_data }}</p>
                                </div>
                            @else
                                <div class="">
                                    <p class="whitespace-nowrap text-xs font-medium text-[#9CA3AF]">
                                        Batas Waktu Pembayaran
                                    </p>
                                    <p class="text-sm font-medium">Joko</p>
                                </div>
                            @endif
                        </div>

                        <div class="mt-[10px] h-[1px] w-full bg-[#E5E7EB]"></div>

                        <ul
                            class="mt-[30px] grid h-[240px] w-full grid-rows-5 overflow-hidden rounded-xl border *:border-b *:px-[16px] *:py-3"
                        >
                            <li class="flex justify-between">
                                <p>Jumlah</p>
                                <p>1</p>
                            </li>
                            <li class="flex justify-between">
                                <p>Harga</p>
                                <p>@currency(250000)</p>
                            </li>
                            <li class="flex justify-between">
                                <p>Ppn 10%</p>
                                <p>@currency(25000)</p>
                            </li>
                            <li class="flex justify-between">
                                <p>Discount</p>
                                <p>@currency(0)</p>
                            </li>
                            <li class="flex justify-between border-b-0 bg-[#F8FAFC] px-[16px] py-3 font-bold">
                                <p>Total Bayar</p>
                                <p class="text-[20px] text-blue-ui">@currency(275000)</p>
                            </li>
                        </ul>
                        <div class="flex flex-1 items-end justify-end font-bold">
                            <button class="rounded-lg bg-blue-ui px-3 py-2 text-white">Cek Status Pembayaran</button>
                        </div>
                    @else
                        <div class="*:mb-5">
                            <div class="mt-6 flex w-full items-center gap-x-2">
                                <p class="text[#1F2937] whitespace-nowrap text-base font-medium">Detil Tes</p>
                                <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                            </div>
                            <p class="thin-scrollbar mt-5 max-h-[130px] w-[90%] overflow-y-auto text-sm text-[#6B7280]">
                                {{ $this->modalData->description }} Lorem ipsum dolor sit amet consectetur adipisicing
                                elit. Suscipit autem soluta, placeat harum rem magnam facere alias. Quidem expedita,
                                dolorem veritatis alias officia mollitia voluptatum veniam similique tenetur quas minima
                                voluptate optio corrupti sit atque illum voluptatem repudiandae iure distinctio libero!
                                Laboriosam assumenda recusandae dolorum sequi non provident ullam in, ab porro
                                aspernatur impedit blanditiis vitae ratione eius eligendi id rem. Blanditiis corrupti
                                vel minus iste sapiente ullam doloremque assumenda, natus delectus, omnis cum accusamus
                                labore quae vero. Optio rem quos eum velit fuga, voluptate vitae nihil esse tempora quam
                                in maiores totam, dignissimos culpa explicabo cupiditate repudiandae consectetur sed.
                            </p>
                            {{-- border --}}
                            <div class="gap-x-102 flex w-full items-center">
                                <p class="text[#1F2937] whitespace-nowrap text-base font-medium">
                                    Perkiraan Jadwal Tes
                                </p>
                                <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                            </div>
                            <div class="flex w-full gap-x-5 *:items-center *:gap-x-2">
                                <div class="flex">
                                    <x-icon-calendar-check-2 class="h-[16px] w-[16px]" />
                                    <p class="text-sm font-medium">19 Augustus 2024</p>
                                </div>
                                <div class="flex">
                                    <x-icon-clock-5 class="h-[16px] w-[16px]" />
                                    <p class="text-sm font-medium">
                                        {{ $this->modalData->test_date }}
                                    </p>
                                </div>
                            </div>
                            {{-- border --}}
                            <div class="gap-x-102 flex w-full items-center">
                                <p class="text[#1F2937] whitespace-nowrap text-base font-medium">Teknis Pelaksanaan</p>
                                <div class="h-[1px] w-full bg-[#E5E7EB]"></div>
                            </div>
                            <ol class="w-[90%] flex-1 list-decimal *:ml-5 *:text-[#6B7280]">
                                <li>Mohon gunakan browser Mozilla Firefox atau Google Chrome versi terbaru.</li>
                                <li>
                                    Spesifikasi minimum Laptop/PC
                                    <br />
                                    • Prosessor Core i3/setara
                                    <br />
                                    • RAM 4GB
                                </li>
                                <li>Mohon tutup tab lain pada browser yang aktif.</li>
                                <li>Mohon tutup aplikasi lain, seperti Microsoft Office, Adobe, zoom..</li>
                                <li>Pastikan koneksi internet dan jaringan dalam kondisi stabil.</li>
                                <li>
                                    iap Subtes memiliki batasan waktu. Jawaban akan auto submit dan berlanjut pada
                                    subtes berikutnya, jika waktu pengerjaan Subtes melewati batas waktu yang ditentukan
                                </li>
                            </ol>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
