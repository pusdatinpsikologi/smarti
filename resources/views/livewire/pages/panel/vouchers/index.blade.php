<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
use App\Services\VoucherService;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts.app')] class extends Component {
    private $voucherService;

    #[Locked]
    public string $company_id;

    public $purchased_tests = [];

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

    #[On('search something')]
    public function searchVouchers(string $query)
    {
        $this->purchased_tests = $this->voucherService->searchVouchers($query);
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
    <div class="flex flex-col gap-[30px] px-8">
        <livewire:components.search placeholder="{{ __('Cari Tes') }}" />

        <div class="flex flex-wrap gap-x-8">
            @foreach ($this->purchased_tests as $test)
                <x-voucher-card :purchased_test="$test" />
            @endforeach
        </div>
    </div>
</div>
