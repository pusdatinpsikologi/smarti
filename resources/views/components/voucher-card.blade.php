@props([
    'purchased_test',
])

<div
    class="mb-4 flex w-1/2 cursor-pointer gap-4 rounded-lg border bg-white p-4"
    wire:click="redirectToVoucherDetail('{{ $purchased_test->id }}')"
>
    <div class="flex flex-1 flex-col gap-1">
        <p class="text-lg font-bold">
            {{ $purchased_test->name }}
        </p>
        <p>Kode Tes: {{ $purchased_test->code }}</p>
        <section>
            <p>Jadwal:</p>
            <p>
                {{ $purchased_test->start_date }},
                {{ $purchased_test->schedule }}
            </p>
        </section>
    </div>
    <div class="flex items-center justify-center">
        <span class="text-lg font-semibold">
            {{ $purchased_test->vouchers[0]->quantity }}x
        </span>
    </div>
</div>
