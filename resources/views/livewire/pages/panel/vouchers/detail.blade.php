<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;

use App\Services\VoucherService;

new #[Layout('layouts.app')] class extends Component {
    private $voucherService;

    #[Locked]
    public string $purchased_test_id;

    public $purchased_test = [];
    public $header_table_name = [
        'Kode Voucher',
        'Status',
        'Email',
        'Nama Peserta',
    ];

    public function boot()
    {
        $this->voucherService = new VoucherService();
    }

    public function mount($id)
    {
        $this->purchased_test_id = $id;

        $this->purchased_test = $this->voucherService->getVoucherDetailByPurchasedTest(
            $this->purchased_test_id,
        );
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
                        {{ $this->purchased_test->vouchers[0]->quantity }}
                        Voucher
                    </span>
                </div>
                <div class="text-sm">
                    <a
                        href="#"
                        class="text-center text-blue-500 hover:underline"
                    >
                        Distribusikan voucher
                    </a>
                    <p>Berlaku sampai dengan:</p>
                    <p>
                        {{ $this->purchased_test->vouchers[0]->expired_at }}
                    </p>
                </div>
            </div>
        </div>

        <div>
            <x-preline-basic-table
                :header_table_name="$header_table_name"
                :data_sources="$purchased_test"
            />
        </div>
    </div>
</div>
