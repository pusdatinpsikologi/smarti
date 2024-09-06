@props([
    'purchased_test',
])

<article
    class="mb-4 flex w-1/3 min-w-80 max-w-80 flex-1 cursor-pointer flex-col gap-4 overflow-clip rounded-xl border bg-white"
    wire:click="redirectToVoucherDetail('{{ $purchased_test->id }}')"
>
    <figure class="">
        <picture>
            <source
                media="(width >= 0px)"
                srcset="/images/test-thumbnail-test_intelegensi_(IQ).jpg"
            />
            <img
                src="/images/test-thumbnail-test_intelegensi_(IQ).jpg"
                alt="Thumbnail - Test Intelegensi (IQ)"
            />
        </picture>
    </figure>

    <menu class="space-y-4 p-5 text-gray-800">
        <h6 class="font-semibold">{{ $purchased_test->name }}</h6>
        <h6
            class="flex w-full items-center text-nowrap text-xs font-medium text-gray-500"
        >
            Detil Transaksi
            <hr class="ml-4 w-full" />
        </h6>
        <dl class="grid grid-cols-2 gap-x-5 gap-y-4">
            <div class="py-2.5">
                <dt class="text-xs text-gray-500">Jadwal Tes</dt>
                <dd class="text-sm font-medium">
                    {{ $purchased_test->start_date }}
                </dd>
            </div>
            <div class="py-2.5">
                <dt class="text-xs text-gray-500">Waktu Pengerjaan</dt>
                <dd class="text-sm font-medium">
                    {{ $purchased_test->schedule }}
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
            class="w-full rounded-lg border border-blue-500 bg-transparent px-3.5 py-2.5 text-sm font-medium text-blue-500  "
            x-bind:class="{
                'border-red-500 text-red-500':
                    {{ count($purchased_test->vouchers) }} >
                    {{ $purchased_test->total_voucher / 10 }},
                'border-blue-500 text-blue-500':
                    {{ count($purchased_test->vouchers) }} <
                    {{ $purchased_test->total_voucher / 10 }},
            }"
        >
            Jumlah Voucher Tersedia :
            {{ $purchased_test->total_voucher - $purchased_test->redeemed_voucher }}/{{ $purchased_test->total_voucher }}
        </button>
    </menu>
</article>
