<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <x-metadata.head />

    <x-metadata.body>
        <div class="relative flex min-h-screen dark:bg-gray-900">
            <div class="absolute right-14 top-7">
                <livewire:layout.navigation />
            </div>

            @if (isset($header))
                <header class="shadow dark:bg-gray-800">
                    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <div class="fixed h-full p-4">
                <livewire:components.sidebar />
            </div>

            <div class="min-h-full w-full overflow-hidden pl-52">
                {{ $slot }}
            </div>
        </div>
    </x-metadata.body>
</html>
