@props([
    'voucher',
])

<div
    class="mb-4 flex w-1/2 cursor-pointer gap-4 rounded-lg bg-white p-4 shadow-md"
    wire:click="redirectToVoucherDetail('{{ $voucher->id }}')"
>
    <div class="flex flex-1 flex-col gap-1">
        <p class="text-lg font-bold">
            {{ $voucher->purchased_test->name }}
        </p>
        <p>Kode Tes: {{ $voucher->purchased_test->code }}</p>
        <section>
            <p>Jadwal:</p>
            <p>
                {{ $voucher->purchased_test->start_date }},
                {{ $voucher->purchased_test->schedule }}
            </p>
        </section>
    </div>
    <div class="flex items-center justify-center">
        <span class="text-lg font-semibold">{{ $voucher->quantity }}x</span>
    </div>
</div>
