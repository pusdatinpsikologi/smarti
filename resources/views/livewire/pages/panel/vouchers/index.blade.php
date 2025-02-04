<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Services\VoucherService;
use App\Services\DateService;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

new #[Layout('layouts.app')] class extends Component {
    private $voucherService;
    private $dateService;

    public $purchased_tests = [];

    #[Locked]
    public string $company_id;

    public function boot()
    {
        $this->voucherService = new VoucherService();
        $this->dateService = new DateService();
    }

    public function mount()
    {
        $this->company_id = Auth::user()->company_id;

        $this->purchased_tests = $this->voucherService->getPurchasedTestByCompanyId();
    }

    #[On('search something')]
    public function searchVouchers(string $query)
    {
        $this->purchased_tests = $this->voucherService->getPurchasedTestByCompanyId($query);
    }

    public function redirectToVoucherDetail($voucherCode)
    {
        $this->redirectRoute('vouchers/{id}/detail', $voucherCode, navigate: true);
    }
};
?>

<div class="w-full overflow-y-auto">
    <h2 class="p-8 font-quicksand text-3xl font-bold">Voucher</h2>

    <div class="flex flex-col gap-[30px] px-8">
        <livewire:components.search placeholder="{{ __('Cari Tes') }}" />

        @if (empty($this->purchased_tests))
            <div class="flex flex-1 flex-col items-center gap-y-[50px] py-[10px]">
                <p class="text-center text-xl font-normal text-secondary-gray">
                    {{ __('Anda belum memiliki voucher untuk Psikotest Digital') }}
                </p>
                <x-icon-voucher-empty />
            </div>
        @endif

        @if ($this->purchased_tests)
            <div class="flex w-full flex-wrap gap-[30px]">
                @foreach ($this->purchased_tests as $purchased_test)
                    <div class="flex" wire:key="{{ $purchased_test->id }}">
                        <div
                            class="flex w-1/3 min-w-80 max-w-80 flex-1 cursor-pointer flex-col gap-4 overflow-clip rounded-xl border bg-white"
                            wire:click="redirectToVoucherDetail('{{ $purchased_test->id }}')"
                        >
                            <figure class="">
                                <picture>
                                    <source
                                        media="(width >= 0px)"
                                        srcset="
                                            {{ $purchased_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}
                                        "
                                    />
                                    <img
                                        src="{{ $purchased_test->thumbnail ?? '/private/companies/company_default_thumbnail.jpg' }}"
                                        alt="Thumbnail -  {{ $purchased_test->name }}"
                                        class="h-[200px] max-h-[200px] w-full object-cover"
                                    />
                                </picture>
                            </figure>

                            <menu class="space-y-3 px-4 pb-4 text-gray-800">
                                <h6 class="font-semibold">{{ $purchased_test->name }}</h6>
                                <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-500">
                                    Detil Transaksi
                                    <hr class="ml-4 w-full" />
                                </h6>
                                <dl class="grid grid-cols-2 gap-x-5 gap-y-2">
                                    <div class="py-2.5">
                                        <dt class="text-xs text-gray-500">Jadwal Tes</dt>
                                        <dd class="text-sm font-medium">
                                            {{ $this->dateService->getFormattedDates($purchased_test->start_date) }}
                                        </dd>
                                    </div>
                                    <div class="py-2.5">
                                        <dt class="text-xs text-gray-500">Waktu Pengerjaan</dt>
                                        <dd class="text-sm font-medium">
                                            {{ $this->dateService->getFormattedTimes($purchased_test->start_date, $purchased_test->end_date) }}
                                        </dd>
                                    </div>
                                    <div class="py-2.5">
                                        <dt class="text-xs text-gray-500">Kode Tes</dt>
                                        <dd class="text-sm font-medium">
                                            {{ $purchased_test->code }}
                                        </dd>
                                    </div>
                                    <div class="py-2.5">
                                        <dt class="text-xs text-gray-500">Nomor Transaksi</dt>
                                        <dd class="text-sm font-medium">
                                            @if ($purchased_test->invoice_transaction_code_single_test !== null)
                                                {{ $purchased_test->invoice_transaction_code_single_test }}
                                            @else
                                                {{ $purchased_test->invoice_transaction_code_test_package }}
                                            @endif
                                        </dd>
                                    </div>
                                </dl>
                                <hr />
                                <button
                                    @class([
                                        'w-full rounded-lg border bg-transparent px-[12px] py-[10px] text-sm font-medium',
                                        'transition-300 border-red-500 text-red-500 hover:bg-red-200' => $purchased_test->total_reedemed_voucher > 0,
                                        'transition-300 border-blue-500 text-blue-500 hover:bg-blue-100' => $purchased_test->total_reedemed_voucher === 0,
                                    ])
                                >
                                    Jumlah Voucher Tersedia :
                                    @if ($purchased_test->total_reedemed_voucher === 0)
                                            {{ $purchased_test->total_voucher }}/{{ $purchased_test->total_voucher }}
                                    @endif

                                    @if ($purchased_test->total_reedemed_voucher !== 0)
                                            {{ $purchased_test->total_available_voucher }}/{{ $purchased_test->total_voucher }}
                                    @endif
                                </button>
                            </menu>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
