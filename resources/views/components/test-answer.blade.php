@php
    function test($event)
    {
        dd($event);
    }
@endphp

<div class="flex gap-x-[20px] rounded-lg border px-3 py-[10px]">
    <input
        type="checkbox"
        name="test"
        id=""
        value="daadad"
        class="block border border-[#E5E7EB]"
        wire:click="test($event.target.checked)"
    />
    <label for="test" class="select-none text-sm">
        Pak Bardi tinggal di pesisir pantai karenanya ia bermata pencaharian
        sebagai nelayan
    </label>
</div>
