<div
    class="absolute start-1/2 top-0 -translate-x-1/2"
    x-show="{{ $toastOpen }}"
>
    <div
        class="max-w-xs rounded-xl border border-gray-200 bg-white shadow-lg dark:border-neutral-700 dark:bg-neutral-800"
        role="alert"
        tabindex="-1"
        aria-labelledby="hs-toast-stack-toggle-update-label"
    >
        <div class="flex p-4">
            <div class="shrink-0">
                <svg
                    class="mt-0.5 size-4 shrink-0 text-teal-500"
                    xmlns="http://www.w3.org/2000/svg"
                    width="16"
                    height="16"
                    fill="currentColor"
                    viewBox="0 0 16 16"
                >
                    <path
                        d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"
                    ></path>
                </svg>
            </div>
            <div class="ms-3">
                <p
                    id="hs-toast-stack-toggle-update-label"
                    class="text-sm text-gray-700 dark:text-neutral-400"
                >
                    {{ $slot }}
                </p>
            </div>
        </div>
    </div>
</div>
