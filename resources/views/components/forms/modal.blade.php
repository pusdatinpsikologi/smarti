<div :class="{ 'z-40': {{ $modalOpen }} }" class="relative h-auto w-auto">
    <template x-teleport="body">
        <div
            x-show="{{ $modalOpen }}"
            class="fixed left-0 top-0 z-[99] flex h-screen w-screen items-center justify-center"
            x-cloak
        >
            <div
                x-show="{{ $modalOpen }}"
                x-transition:enter="duration-300 ease-out"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="duration-300 ease-in"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="{{ $modalOpen }} = false"
                class="absolute inset-0 h-full w-full bg-white bg-opacity-70 backdrop-blur-sm"
            ></div>
            <div
                x-show="{{ $modalOpen }}"
                x-trap.inert.noscroll="{{ $modalOpen }}"
                x-transition:enter="duration-300 ease-out"
                x-transition:enter-start="-translate-y-2 opacity-0 sm:scale-95"
                x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
                x-transition:leave="duration-200 ease-in"
                x-transition:leave-start="translate-y-0 opacity-100 sm:scale-100"
                x-transition:leave-end="-translate-y-2 opacity-0 sm:scale-95"
                class="relative w-[400px] border border-neutral-200 bg-white px-7 py-6 shadow-lg sm:rounded-lg"
            >
                <div class="flex items-center justify-between pb-3">
                    <button
                        @click="{{ $modalOpen }} = false"
                        class="absolute right-0 top-0 mr-5 mt-5 flex h-8 w-8 items-center justify-center rounded-full text-gray-600 hover:bg-gray-50 hover:text-gray-800"
                    >
                        <svg
                            class="h-5 w-5"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>
                <div class="relative w-auto pb-4">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </template>
</div>
