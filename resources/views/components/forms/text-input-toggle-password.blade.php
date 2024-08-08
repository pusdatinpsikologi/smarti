@props(['disabled' => false, 'identifier' => ''])

<div class="relative">
    <input
        {{ $disabled ? 'disabled' : '' }}
        {!!
            $attributes->merge([
                'class' => 'py-3 px-4 block w-full
                            border-gray-200
                            rounded-lg text-sm shadow-text-input focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none
                            dark:bg-neutral-800 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500
                            dark:focus:ring-neutral-600',
                'identifier' => '',
            ])
        !!}
    />
    <button
        type="button"
        data-hs-toggle-password='{
        "target": "#{{ $identifier }}"
      }'
        class="absolute end-0 top-0 rounded-e-md p-3.5"
    >
        <svg
            class="size-3.5 flex-shrink-0 text-gray-400 dark:text-neutral-600"
            width="24"
            height="24"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
        >
            <path
                class="hs-password-active:hidden"
                d="M9.88 9.88a3 3 0 1 0 4.24 4.24"
            ></path>
            <path
                class="hs-password-active:hidden"
                d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"
            ></path>
            <path
                class="hs-password-active:hidden"
                d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"
            ></path>
            <line
                class="hs-password-active:hidden"
                x1="2"
                x2="22"
                y1="2"
                y2="22"
            ></line>
            <path
                class="hidden hs-password-active:block"
                d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"
            ></path>
            <circle
                class="hidden hs-password-active:block"
                cx="12"
                cy="12"
                r="3"
            ></circle>
        </svg>
    </button>
</div>
