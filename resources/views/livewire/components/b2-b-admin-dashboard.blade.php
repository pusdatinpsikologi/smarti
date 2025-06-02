<div>
    <x-toast-error />
    <div class="mt-10 flex w-full gap-x-10 pr-5">
        <div>
            <div class="mb-5 flex justify-between">
                <div class="flex items-center">
                    <x-icon-list-todo-white class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                    <span class="text-sm text-[#1F2937]">{{ __('Tes Anda') }}</span>
                </div>

                <div class="flex cursor-pointer items-center" wire:click="goToTestPage">
                    <span
                        class="text-[13px] text-blue-ui underline decoration-blue-ui decoration-1 underline-offset-4 hover:font-medium"
                    >
                        {{ __('Lihat Semua Tes') }}
                    </span>
                </div>
            </div>
            @if ($this->latest_test !== null)
                <div class="flex h-[543px] w-[316px] flex-col overflow-hidden rounded-[10px] border bg-white">
                    <div class="h-[200px] w-full">
                        <img
                            src="{{ $latest_test->thumbnail }}"
                            alt="thumbnail test"
                            class="h-full w-full object-cover"
                        />
                    </div>

                    <div class="flex flex-1 flex-col gap-y-[16px] overflow-hidden p-[20px]">
                        <div class="">
                            <h1 class="text-base font-semibold">
                                {{ $latest_test->name }}
                            </h1>
                        </div>
                        <p class="text-sm font-normal">
                            {{ substr($latest_test->description, 0, 100) }}
                        </p>
                        <div class="flex items-center">
                            <p class="text-xs font-medium">{{ __('Jadwal Tes') }}</p>
                            <div class="ml-[16px] h-[1px] flex-1 bg-slate-400"></div>
                        </div>

                        <div class="flex h-[48px] w-full items-center justify-between">
                            <div class="">
                                <div class="mb-[8px] flex">
                                    <x-icon-calendar-check-2 />
                                    <p class="ms-[8px] text-sm font-medium">
                                        {{ $this->dateService->getFormattedDates($latest_test->start_time) }}
                                    </p>
                                </div>
                                <div class="flex">
                                    <x-icon-clock-5 class="h-[16px] w-[16px]" />

                                    <p class="ms-[8px] text-sm font-medium">
                                        {{ $this->dateService->getFormattedTimes($latest_test->start_time, $latest_test->end_time) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="h-[1px] w-full bg-gray-200"></div>

                        <div class="flex flex-1 items-end justify-between gap-2 font-bold">
                            <x-buttons.primary-button
                                type="button"
                                wire:click="goToTestDetail('{{ $latest_test->id }}')"
                                class="transition-300 w-auto rounded-md bg-blue-ui px-4 py-3 text-[15px] font-semibold text-white hover:bg-slightly-dark-blue-ui"
                            >
                                {{ __('Detail Tes') }}
                            </x-buttons.primary-button>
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
                            class="block min-h-10 w-[246px] bg-blue-ui py-3 text-[14px] text-white"
                        >
                            {{ __('Lihat Psikotes Digital Lainnya') }}
                        </x-buttons.primary-button>
                    </a>
                </div>
            @endif
        </div>

        <div class="flex w-full flex-col gap-y-[33px]">
            @if ($isB2B || $isPractitioner)
                <div class="w-full shrink-0">
                    <div class="mb-5 flex w-full items-end justify-between">
                        <div class="flex">
                            <x-icon-ticket-white class="mr-2 inline-block h-[16px] w-[16px] text-[#1F2937]" />
                            <p class="text-sm text-[#1F2937]">{{ __('Transaksi') }}</p>
                        </div>
                        @if (isset($this->latest_payment_transaction->payment_detail))
                            <div wire:click="goToTransactionPage" class="cursor-pointer">
                                <span
                                    class="text-xs text-blue-ui underline decoration-blue-ui decoration-1 underline-offset-4 hover:font-medium"
                                >
                                    {{ __('Lihat Semua Transaksi') }}
                                </span>
                            </div>
                        @endif
                    </div>
                    @if (isset($this->latest_payment_transaction->transaction_code))
                        <div class="flex w-full flex-col gap-y-5 border-t pt-5">
                            <h1 class="text-lg font-semibold text-[#1F2937]">
                                {{ $this->latest_payment_transaction->name }}
                            </h1>
                            <div class="flex w-full gap-x-[60px]">
                                <div class="shrink-0">
                                    <h3 class="text-xs font-normal text-secondary-gray">{{ __('Kode Tes') }}</h3>
                                    <p class="font-mediumt- text-sm text-[#1F2937]">
                                        {{ $this->latest_payment_transaction->code }}
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <h3 class="text-xs font-normal text-secondary-gray">{{ __('Perusahaan') }}</h3>
                                    <p class="text-sm font-medium text-[#1F2937]">
                                        {{ $this->latest_payment_transaction->company_name }}
                                    </p>
                                </div>
                                <div class="shrink-0">
                                    <h3 class="text-xs font-normal text-secondary-gray">
                                        {{ __('Nomor Transaksi') }}
                                    </h3>
                                    <p class="text-sm font-medium text-[#1F2937]">
                                        {{ $this->latest_payment_transaction->transaction_code }}
                                    </p>
                                </div>
                                {{--
                                    <div class="shrink-0">
                                    <h3 class="text-xs font-normal text-secondary-gray">Batas Waktu Pembayaran</h3>
                                    <p class="text-xs font-bold text-[#991B1B]" id="timer">03:02:23</p>
                                    <input type="hidden" value="{{ 7200 }}" />
                                    </div>
                                --}}
                            </div>
                            <div class="text-xs font-normal text-secondary-gray">
                                <h3>{{ __('Total Bayar') }}</h3>
                                <div class="flex gap-x-5">
                                    <p class="text-lg font-bold text-blue-ui">
                                        @currency($this->latest_payment_transaction->amount)
                                    </p>

                                    <x-badge
                                        name="{{$this->latest_payment_transaction->status === 'paid' ? __('Lunas') : __('Menunggu Pembayaran')}}"
                                        @class([
                                            'm-auto',
                                            'border-none bg-smooth-green text-tertiary-green py-1 pl-2 pr-3 text-sm' => $this->latest_payment_transaction->status === 'paid',
                                            'border-none bg-soft-yellow py-1 pl-2 pr-3 text-sm text-medium-chocolate' => $this->latest_payment_transaction->status === 'provisioned',
                                        ])
                                        isUseIcon
                                    >
                                        @if ($this->latest_payment_transaction->status === 'paid')
                                            <x-icon-test-checklist class="m-auto h-4 w-4" />
                                        @endif

                                        @if ($this->latest_payment_transaction->status === 'provisioned')
                                            <x-icon-hourglass class="m-auto h-4 w-4" />
                                        @endif
                                    </x-badge>
                                </div>
                            </div>
                            <button
                                x-on:click="transactionsDetailModal = true"
                                class="transition-300 w-fit rounded-lg border border-blue-ui px-3 py-3 text-[15px] font-semibold text-blue-ui hover:bg-blue-100"
                            >
                                {{ __('Detail Transaksi') }}
                            </button>
                        </div>
                    @else
                        <div
                            class="flex w-full flex-col items-center justify-center rounded-xl border border-[#E4F2FF] bg-[#F2F8FD] py-[27px]"
                        >
                            <x-icon-wallet />
                            <p class="mt-5 text-center text-xs text-light-grey">
                                {{ __('Anda belum memiliki') }}
                                <br />
                                {{ __('Transaksi Pembelian/Pembayaran') }}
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
                        @if ($this->latest_voucher)
                            <div wire:click="goToVoucherPage" class="cursor-pointer hover:font-medium">
                                <span
                                    class="text-xs text-blue-ui underline decoration-blue-ui decoration-1 underline-offset-4"
                                >
                                    {{ __('Lihat Semua Voucher') }}
                                </span>
                            </div>
                        @endif
                    </div>

                    @if ($this->latest_voucher)
                        <div class="w-full border-t pt-4">
                            <div class="flex w-full items-start justify-between">
                                <div class="flex">
                                    <div class="mr-[40px] flex w-[130px] flex-col items-center">
                                        <div class="flex h-[92px] text-blue-ui">
                                            <p class="relative -top-[14px] self-start text-[94px] font-semibold">
                                                {{ $this->latest_voucher->total_participant }}
                                            </p>
                                            <span class="self-end text-sm font-light">
                                                /{{ $this->latest_voucher->total_voucher }}
                                            </span>
                                        </div>
                                        <p class="mt-2 text-sm font-light text-secondary-gray">
                                            {{ __('Voucher Tersedia') }}
                                        </p>
                                    </div>
                                    <div class="m-auto mr-[80px]">
                                        <h3 class="text-lg font-semibold text-[#1F2937]">
                                            {{ $this->latest_voucher->test_name }}
                                        </h3>
                                        <div class="mt-2 flex gap-x-10">
                                            <span class="shrink-0">
                                                <h3 class="text-sm font-normal text-secondary-gray">
                                                    {{ __('Kode Tes') }}
                                                </h3>
                                                <p class="text-sm font-medium text-[#1F2937]">
                                                    {{ $this->latest_voucher->test_code }}
                                                </p>
                                            </span>
                                            <span class="shrink-0">
                                                <h3 class="text-sm font-normal text-secondary-gray">
                                                    {{ __('Perusahaan') }}
                                                </h3>
                                                <p class="text-sm font-medium text-[#1F2937]">
                                                    {{ $this->latest_voucher->company_name }}
                                                </p>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="my-auto">
                                    <button
                                        wire:click="goToVoucherPageDetail('{{ $this->latest_voucher->purchased_test_id }}')"
                                        class="transition-300 w-fit rounded-lg border border-blue-ui px-3 py-3 text-[15px] font-semibold text-blue-ui hover:bg-blue-200"
                                    >
                                        {{ __('Distribusikan') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <div
                            class="flex w-full flex-col items-center justify-center rounded-xl border border-[#E4F2FF] bg-[#F2F8FD] py-[27px]"
                        >
                            <x-icon-broken-card />
                            <p class="mt-5 text-center text-xs text-light-grey">
                                {{ __('Anda belum memiliki') }}
                                <br />
                                {{ __('Voucher untuk didistribusikan') }}
                            </p>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    @if (isset($this->latest_payment_transaction->transaction_code))
        <div
            class="absolute left-0 top-0 z-10 hidden h-full w-full select-none place-items-center bg-black/40"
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
                            src="{{ $this->latest_payment_transaction->thumbnail }}"
                            alt="thumbnail test"
                            class="h-full w-full object-cover"
                        />
                    </div>

                    <div class="flex flex-1 flex-col gap-y-[16px] p-[20px]">
                        <div class="">
                            <h1 class="text-base font-semibold">
                                {{ $this->latest_payment_transaction->name }}
                            </h1>
                            <p class="text-xs font-normal text-secondary-gray">
                                {{ __('Kode Tes') }}: {{ $this->latest_payment_transaction->code }}
                            </p>
                        </div>
                        <div class="flex w-full items-center gap-x-4">
                            <p class="whitespace-nowrap text-xs font-normal">Subtes</p>
                            <hr class="h-[1px] w-full bg-soft-grey" />
                        </div>
                        <div>
                            @foreach ($this->latest_payment_transaction->subtests as $subtest)
                                <ul
                                    wire:key="subtest-{{ $subtest->id }}"
                                    class="mb-2 h-fit list-disc text-[#1F2937] *:text-xs *:font-medium marker:text-secondary-gray"
                                >
                                    <li class="mb-2 ml-8">{{ $subtest->name }}</li>
                                </ul>
                            @endforeach
                        </div>
                        <div class="flex w-full items-center gap-x-4">
                            <p class="whitespace-nowrap text-xs font-normal">Jadwal</p>
                            <hr class="h-[1px] w-full bg-soft-grey" />
                        </div>

                        <div class="flex w-full flex-col gap-y-2">
                            <div class="flex gap-2">
                                <x-icon-calendar-check-2 class="h-[16px] w-[16px]" />
                                <p class="text-sm font-medium">
                                    {{ $this->dateService->getFormattedDates($this->latest_payment_transaction->start_time) }}
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <x-icon-clock-5 class="h-[16px] w-[16px]" />
                                <p class="text-sm font-medium">
                                    {{ $this->dateService->getFormattedTimes($this->latest_payment_transaction->start_time, $this->latest_payment_transaction->end_time) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex w-full flex-col">
                    <div class="flex w-full justify-between">
                        <h1 class="font-quicksand text-2xl font-semibold text-[#1F2937]">Detail Transaksi</h1>
                        <x-badge
                            name="{{$this->latest_payment_transaction->status === 'paid' ? __('Lunas') : __('Tes belum dilakukan')}}"
                            @class([
                                'm-auto',
                                'border-none bg-smooth-green text-tertiary-green py-1 pl-2 pr-3 text-sm' => $this->latest_payment_transaction->status === 'paid',
                                'border-none bg-soft-yellow py-1 pl-2 pr-3 text-sm text-medium-chocolate' => $this->latest_payment_transaction->status === 'provisioned',
                            ])
                            isUseIcon
                        >
                            @if ($this->latest_payment_transaction->status === 'paid')
                                <x-icon-test-checklist class="m-auto h-4 w-4" />
                            @endif

                            @if ($this->latest_payment_transaction->status === 'provisioned')
                                <x-icon-hourglass class="m-auto h-4 w-4" />
                            @endif
                        </x-badge>
                    </div>
                    <div class="mt-5 grid w-full grid-cols-3 gap-3">
                        <div>
                            <h3 class="text-xs font-normal text-secondary-gray">Nama</h3>
                            <p class="text-sm font-medium text-[#1F2937]">
                                {{ $this->latest_payment_transaction->user_name }}
                            </p>
                        </div>
                        <div class="col-span-2">
                            <h3 class="text-xs font-normal text-secondary-gray">Perusahaan</h3>
                            <p class="text-sm font-medium text-[#1F2937]">
                                {{ $this->latest_payment_transaction->company_name }}
                            </p>
                        </div>
                        <div>
                            <h3 class="text-xs font-normal text-secondary-gray">Nomor Transaksi</h3>
                            <p class="text-sm font-medium text-[#1F2937]">
                                {{ $this->latest_payment_transaction->transaction_code }}
                            </p>
                        </div>
                        <div>
                            <h3 class="text-xs font-normal text-secondary-gray">Tanggal Transaksi</h3>
                            <p class="font-mediumt- text-sm text-[#1F2937]">
                                {{ date_format(new DateTime($latest_payment_transaction->transaction_date), 'd/m/y') }}
                            </p>
                        </div>
                        <div>
                            <h3 class="text-xs font-normal text-secondary-gray">No Tagihan</h3>
                            <p class="font-mediumt- text-sm text-[#1F2937]">
                                {{ $this->latest_payment_transaction->transaction_number }}
                            </p>
                        </div>
                        <div>
                            <h3 class="text-xs font-normal text-secondary-gray">Metode Pembayaran</h3>
                            <p class="font-mediumt- text-sm text-[#1F2937]">
                                {{ $this->latest_payment_transaction->payment_method }}
                            </p>
                        </div>
                        <div>
                            <h3 class="text-xs font-normal text-secondary-gray">Akun Virtual</h3>
                            <p class="text-sm font-medium text-[#1F2937]">
                                {{ $this->latest_payment_transaction->virtual_account }}
                            </p>
                        </div>
                        {{--
                            <div class="">
                            <h3 class="text-xs font-normal text-secondary-gray">Batas Waktu Pembayaran</h3>
                            <p class="text-sm font-bold text-[#991B1B]" id="timer-modal">03:01:28</p>
                            </div>
                        --}}
                    </div>
                    <hr class="mb-[29px] mt-4" />
                    <div class="flex h-full w-full flex-col items-end">
                        <div class="w-full flex-1 rounded-2xl border">
                            <div class="flex w-full justify-between px-4 py-3 text-base font-medium text-[#1F2937]">
                                <p>Jumlah</p>
                                <p>{{ $this->latest_payment_transaction->quantity }}</p>
                            </div>
                            <div
                                class="flex w-full justify-between border-t px-4 py-3 text-base font-medium text-[#1F2937]"
                            >
                                <p>Harga</p>
                                <p>@currency($this->amount)</p>
                            </div>
                            <div
                                class="flex w-full justify-between border-t px-4 py-3 text-base font-medium text-[#1F2937]"
                            >
                                <p>Ppn 10%</p>
                                <p>@currency($this->amount_with_tax)</p>
                            </div>
                            <div
                                class="flex w-full justify-between border-t px-4 py-3 text-base font-medium text-[#1F2937]"
                            >
                                <p>Discount</p>
                                <p>Rp 0</p>
                            </div>
                            <div class="flex w-full justify-between border-t bg-soft-grey px-4 py-3 font-bold">
                                <p class="text-base text-[#1F2937]">Total Bayar</p>
                                <p class="text-xl text-blue-ui">
                                    @currency($this->latest_payment_transaction->amount)
                                </p>
                            </div>
                        </div>
                        <button class="mt-7 rounded-xl bg-blue-ui px-3 py-3 text-white">Cek Status Pembayaran</button>
                    </div>
                </div>
            </fieldset>
        </div>
    @endif
</div>
