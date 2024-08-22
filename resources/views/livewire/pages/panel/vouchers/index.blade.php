<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\VoucherService;
use Livewire\Attributes\Locked;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts.app')] class extends Component {
    private $voucherService;

    #[Locked]
    public string $company_id;

    public $vouchers = [];
    public string $search = '';

    public function boot()
    {
        $this->voucherService = new VoucherService();
    }

    public function mount()
    {
        $this->company_id = Auth::user()->company_id;

        $this->vouchers = $this->voucherService->getVouchersByCompanyId(
            $this->company_id,
        );
    }

    public function searchVouchers()
    {
        $this->vouchers = $this->voucherService->searchVouchers($this->search);
    }

    public function redirectToVoucherDetail($voucherId)
    {
        $this->redirectRoute(
            'vouchers/{id}/detail',
            $voucherId,
            navigate: true,
        );
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Voucher</h2>
    <div class="flex flex-col gap-4 p-8">
        <input
            type="search"
            placeholder="{{ __('Cari Nama Tes atau Kode Tes') }}"
            class="w-80 border-none"
            rounded-md
            wire:model.live="search"
            wire:input="searchVouchers"
        />
        <div class="flex gap-4">
            @foreach ($this->vouchers as $voucher)
                <x-voucher-card :voucher="$voucher" />
            @endforeach
        </div>
    </div>
</div>
