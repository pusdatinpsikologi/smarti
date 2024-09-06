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

    public $purchased_tests = [];
    public string $query = '';

    public function boot()
    {
        $this->voucherService = new VoucherService();
    }

    public function mount()
    {
        $this->company_id = Auth::user()->company_id;

        $this->purchased_tests = $this->voucherService->getPurchasedTestWithVoucherByCompanyId(
            $this->company_id,
        );
    }

    public function searchVouchers()
    {
        $this->purchased_tests = $this->voucherService->searchVouchers(
            $this->query,
        );
    }

    public function redirectToVoucherDetail($voucherCode)
    {
        $this->redirectRoute(
            'vouchers/{id}/detail',
            $voucherCode,
            navigate: true,
        );
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Voucher</h2>
    <div class="flex flex-col gap-4 p-8">
        <input
            type="search"
            placeholder="{{ __('Cari Nama Tes') }}"
            class="w-80 border-none"
            rounded-md
            wire:model.live="query"
            wire:input="searchVouchers"
        />
        <ul class="flex flex-wrap gap-x-8">
            @foreach ($this->purchased_tests as $test)
                <x-voucher-card :purchased_test="$test" />
            @endforeach
        </ul>
    </div>
</div>
