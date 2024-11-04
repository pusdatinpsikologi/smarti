<?php

use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Session;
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

        $this->voucherService->getPurchasedTestByCompanyId();
        $this->purchased_tests = $this->voucherService->getPurchasedTestWithVoucherByCompanyId($this->company_id);
    }

    #[On('search something')]
    public function searchVouchers(string $query)
    {
        $this->purchased_tests = $this->voucherService->searchVouchers($query);
    }

    public function redirectToVoucherDetail($voucherCode)
    {
        $this->redirectRoute('vouchers/{id}/detail', $voucherCode, navigate: true);
    }
}; ?>

<div>
    <h2 class="p-8 font-quicksand text-3xl font-bold">Voucher</h2>
    <div class="flex flex-col gap-[30px] px-8">
        <livewire:components.search placeholder="{{ __('Cari Tes') }}" />
        <div class="flex w-full flex-wrap gap-[30px]">
            @foreach ($this->purchased_tests as $purchased_test)
                <div class="flex" wire:key="{{ $purchased_test->id }}">
                    <div
                        class="mb-4 flex w-1/3 min-w-80 max-w-80 flex-1 cursor-pointer flex-col gap-4 overflow-clip rounded-xl border bg-white"
                        wire:click="redirectToVoucherDetail('{{ $purchased_test->id }}')"
                    >
                        <figure class="">
                            <picture>
                                <source media="(width >= 0px)" srcset="/private/thumbnails/IQ-test.jpg/" />
                                <img src="/private/thumbnails/IQ-test.jpg/" alt="Thumbnail - Test Intelegensi (IQ)" />
                            </picture>
                        </figure>

                        <menu class="space-y-4 p-5 text-gray-800">
                            <h6 class="font-semibold">{{ $purchased_test->name }}</h6>
                            <h6 class="flex w-full items-center text-nowrap text-xs font-medium text-gray-500">
                                Detil Transaksi
                                <hr class="ml-4 w-full" />
                            </h6>
                            <dl class="grid grid-cols-2 gap-x-5 gap-y-4">
                                <div class="py-2.5">
                                    <dt class="text-xs text-gray-500">Jadwal Tes</dt>
                                    <dd class="text-sm font-medium">
                                        {{ $this->dateService->getFormattedDates($purchased_test->start_date) }}
                                    </dd>
                                </div>
                                <div class="py-2.5">
                                    <dt class="text-xs text-gray-500">Waktu Pengerjaan</dt>
                                    <dd class="text-sm font-medium">
                                        {{-- {{ $this->dateService->getFormattedTimes($purchased_test->start_date, $purchased_test->end_date) }} --}}
                                    </dd>
                                </div>
                                <div class="py-2.5">
                                    <dt class="text-xs text-gray-500">Kode Tes</dt>
                                    <dd class="text-sm font-medium">
                                        {{ $purchased_test->code }}
                                    </dd>
                                </div>
                            </dl>
                            <hr />
                            <button
                                @class([
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        'w-full rounded-lg border bg-transparent px-3.5 py-2.5 text-sm font-medium',
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        {{-- 'border-red-500 text-red-500' => $purchased_test->total_reedemed_voucher > 0, --}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        {{-- 'border-blue-500 text-blue-500' => $purchased_test->total_reedemed_voucher === 0, --}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    ])
                            >
                                Jumlah Voucher Tersedia :
                                {{-- @if ($purchased_test->total_reedemed_voucher === 0) --}}
                                {{-- {{ $purchased_test->total_voucher }}/{{ $purchased_test->total_voucher }} --}}
                                {{-- @endif --}}

                                {{-- @if ($purchased_test->total_reedemed_voucher !== 0) --}}
                                {{-- {{ $purchased_test->total_reedemed_voucher }}/{{ $purchased_test->total_voucher }} --}}
                                {{-- @endif --}}
                            </button>
                        </menu>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
