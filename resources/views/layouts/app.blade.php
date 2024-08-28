<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <x-head>
        @filepondScripts
    </x-head>

    <x-body>
        <div class="px-4 py-4 dark:bg-gray-900">
            <div class="relative">
                <div class="absolute right-14">
                    <livewire:layout.navigation />
                </div>
            </div>

            <div class="flex">
                <!-- Page Heading -->
                @if (isset($header))
                    <header class="shadow dark:bg-gray-800">
                        <div
                            class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8"
                        >
                            {{ $header }}
                        </div>
                    </header>
                @endif

                <div class="flex flex-1 gap-4">
                    <div class="fixed h-[calc(100%-32px)]">
                        <livewire:components.sidebar />
                    </div>
                    <!-- Page Content -->
                    <div class="ml-[210px] w-full">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </x-body>
</html>
