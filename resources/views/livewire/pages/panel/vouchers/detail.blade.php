<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;

use App\Services\VoucherService;

new #[Layout('layouts.app')] class extends Component {
    private $voucherService;

    #[Locked]
    public string $voucherId;

    public $voucher = [];
    public $header_table_name = [
        'Kode Voucher',
        'Status',
        'Email',
        'Nama Peserta',
    ];
    public $purchased_test;

    public function boot()
    {
        $this->voucherService = new VoucherService();
    }

    public function mount($id)
    {
        $this->voucherId = $id;

        $this->voucher = $this->voucherService->getVoucherById(
            $this->voucherId,
        );

        $this->purchased_test = $this->voucher->purchased_test;
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Voucher</h2>
    <div class="flex flex-col gap-4 p-8">
        <div class="flex justify-between">
            <div class="flex flex-col gap-2">
                <div>
                    <span class="text-xl font-semibold">
                        {{ $this->purchased_test->name }}
                    </span>
                </div>
                <div class="flex gap-10 text-sm">
                    <div>
                        <p>Kode Tes: {{ $this->purchased_test->code }}</p>
                    </div>
                    <div>
                        <p>
                            Jadwal: {{ $this->purchased_test->start_date }} -
                            {{ $this->purchased_test->schedule }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <div class="text-center">
                    <span class="text-md font-semibold">
                        {{ $this->voucher->quantity }} Voucher
                    </span>
                </div>
            </div>
        </div>

        <div>
            <x-preline-basic-table
                :header_table_name="$header_table_name"
                :data_sources="$voucher"
            />
        </div>
    </div>
</div>
