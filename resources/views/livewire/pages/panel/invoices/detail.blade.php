<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    public array $breadcrumbs = [];
    public $image;

    public function boot()
    {
    }

    public function mount()
    {
        $this->breadcrumbs = [
            (object) [
                'name' => 'Transaksi',
                'icon' => 'clipboard',
                'is_current_page' => false,
            ],
            (object) [
                'name' => 'Invoice',
                'icon' => null,
                'is_current_page' => true,
            ],
        ];
    }

    #[On('back to previous page')]
    public function backToPreviousPage()
    {
        $this->redirectIntended('/invoices', navigate: true);
    }

    public function updateInvoices()
    {
        $this->redirectIntended('/invoices', navigate: true);
    }
}; ?>

<div class="m-8">
    <div class="flex flex-col gap-[26px]">
        <div class="flex flex-col gap-[11px]">
            <livewire:components.breadcrumbs :breadcrumbs="$this->breadcrumbs" />
            <h2 class="font-quicksand text-3xl font-bold">Detail Invoice</h2>
        </div>

        <hr />

        <div class="flex flex-col gap-5">
            <div>
                <span class="text-lg font-semibold">Nomor Invoice : INV/1876/09/24</span>
            </div>

            <div class="flex flex-col gap-[30px]">
                <div class="flex w-full flex-wrap gap-40">
                    <div class="flex flex-col justify-start">
                        <span class="font-medium text-secondary-gray">Nama Pembeli</span>
                        <span>Dewi Ariyani</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-medium text-secondary-gray">Perusahaan</span>
                        <span>01234 - PT Unilever</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-medium text-secondary-gray">Nomor Transaksi</span>
                        <span>12346758699</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-medium text-secondary-gray">Tanggal Transaksi</span>
                        <span>12/08/2024</span>
                    </div>
                </div>
                <div class="border-light-blue flex flex-col gap-[15px] rounded-2xl border bg-[#D9ECFB] p-[30px]">
                    <div class="flex flex-col gap-5">
                        <div>
                            <span class="text-xl font-bold">Tes Kemampuan Kognitif</span>
                        </div>
                        <div class="flex gap-8">
                            <div>
                                <span class="font-medium text-secondary-gray">Kode Tes:</span>
                                <span>0987654</span>
                            </div>
                            <div>
                                <span class="font-medium text-secondary-gray">Jenis Paket:</span>
                                <span>12346758699</span>
                            </div>
                        </div>
                        <div>
                            <hr class="border-[#A7C9EB]" />
                        </div>

                        <div class="flex flex-col gap-[15px]">
                            <span class="text-lg font-semibold">Rincian</span>
                            <div class="flex flex-wrap gap-40">
                                <div class="flex flex-col">
                                    <span class="font-medium text-secondary-gray">Channel Pembayaran</span>
                                    <span>Bank BCA</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-medium text-secondary-gray">Akun Virtual</span>
                                    <span>1234552678882</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-medium text-secondary-gray">Update Terakhir</span>
                                    <span>18 Sep 2024</span>
                                </div>
                                <div class="flex flex-col">
                                    <span class="font-medium text-secondary-gray">Status Pembayaran</span>
                                    <span class="font-bold text-tertiary-red">Belum Lunas</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-[15px]">
                            <div class="rounded-xl border border-soft-grey bg-white">
                                <div class="flex justify-between border-b-[1px] px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <span>Jumlah</span>
                                    </div>
                                    <div>
                                        <span>20</span>
                                    </div>
                                </div>
                                <div class="flex justify-between border-b-[1px] p-4">
                                    <div>
                                        <span>Harga Tes</span>
                                    </div>
                                    <div class="text-right">
                                        <span>Rp 250.000</span>
                                    </div>
                                </div>
                                <div class="flex justify-between border-b-[1px] p-4">
                                    <div>
                                        <span>Ppn 10%</span>
                                    </div>
                                    <div class="text-right">
                                        <span>Rp 25.000</span>
                                    </div>
                                </div>
                                <div class="flex justify-between border-b-[1px] px-4 py-2">
                                    <div class="flex items-center justify-center">
                                        <span>Discount</span>
                                    </div>
                                    <div>
                                        <span>Rp 350.000</span>
                                    </div>
                                </div>
                                <div class="flex justify-between p-4 font-bold">
                                    <div>
                                        <span>Total Bayar</span>
                                    </div>
                                    <div>
                                        <span class="font-bold text-blue-ui">Rp 4.675.000</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="image-uploader" class="flex flex-1 flex-col gap-1 font-semibold">
                                {{ __('Upload Bukti Pembayaran') }}
                                <livewire:components.image-uploader :image="$image" />
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-buttons.primary-button
            type="button"
            wire:click="updateInvoices"
            class="h-[46px] w-[102px] rounded-md bg-blue-ui text-[15px] font-semibold text-white"
        >
            Otomatis
        </x-buttons.primary-button>
    </div>
</div>
