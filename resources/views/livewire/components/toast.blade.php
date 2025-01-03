<div
    class="{{ $this->status ? 'top-5' : '-top-full' }} {{ $this->classNames->get('container') }} animation-slideDown absolute left-1/2 flex h-[82px] min-w-[475px] max-w-fit -translate-x-1/2 gap-x-5 rounded-xl border-t-[2px] border-[#14B8A6] bg-smooth-green p-4 transition-all"
>
    {{-- <x-dynamic-component :component="'icon-' . $this->icon" /> --}}
    <div class="flex flex-col">
        <h2 class="{{ $this->classNames->get('title') }} text-lg font-semibold text-[#115E59]">
            {{ $this->title }}
        </h2>
        <p class="{{ $this->classNames->get('description') }} text-[16px] text-[#0F766E]">
            {{ $this->description }}
        </p>
    </div>
    <x-icon-x
        class="absolute right-3 top-3 cursor-pointer text-[#14B8A6]  {{ $this->classNames->get('close') }} "
        wire:click="toastHandler"
    />
</div>
