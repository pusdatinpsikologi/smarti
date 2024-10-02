@props([
    'width',
    'height',
    'fill',
    'stroke',
    'cursor',
])
<svg
    width="{{ $width }}"
    height="{{ $height }}"
    viewBox="0 0 16 16"
    fill="{{ $fill }}"
    class="{{ $cursor ?? 'cursor-pointer' }}"
    xmlns="http://www.w3.org/2000/svg"
>
    <path
        d="M12.6666 14L7.99992 11.3333L3.33325 14V3.33333C3.33325 2.97971 3.47373 2.64057 3.72378 2.39052C3.97382 2.14048 4.31296 2 4.66659 2H11.3333C11.6869 2 12.026 2.14048 12.2761 2.39052C12.5261 2.64057 12.6666 2.97971 12.6666 3.33333V14Z"
        stroke="{{ $stroke }}"
        stroke-linecap="round"
        stroke-linejoin="round"
    />
</svg>
