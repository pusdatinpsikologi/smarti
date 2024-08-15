<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap"
            rel="stylesheet"
        />

        <title>{{ config('app.name', 'SMARTI UI') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @filepondScripts
    </head>

    <body class="bg-soft-blue-ui font-inter antialiased">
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
                    <livewire:components.sidebar />
                    <!-- Page Content -->
                    <div class="w-full">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
