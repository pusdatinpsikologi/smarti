<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <x-head>
        @filepondScripts
    </x-head>

    <x-body>
        <div class="relative flex min-h-screen px-4 py-4 dark:bg-gray-900">
            <div class="absolute right-14">
                <livewire:layout.navigation />
            </div>

            @if (isset($header))
                <header class="shadow dark:bg-gray-800">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <div class="fixed h-[calc(100%-32px)]">
                <livewire:components.sidebar />
            </div>

            <div class="flex min-h-full w-full gap-4 pl-52">
                {{ $slot }}
            </div>
        </div>
    </x-body>
</html>
