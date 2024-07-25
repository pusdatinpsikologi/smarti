@props(['svg' => 'user'])
<div class="flex text-[15px] font-medium gap-x-[12px] mb-[10px]">
    <x-icon name="{{ $svg }}" class="w-[18px] h-[18px] text-blue-ui" />
    {{ $slot }}
</div>

bread child : @props(['isSelected', 'text', 'last' => false])
<p class={{ $isSelected ? 'text-[#1982D2]' : '' }}>{{ $text }}</p>

@if (!$last)
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M9 18L15 12L9 6" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
@endif
