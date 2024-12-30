<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet" />

        <title>{{ config('app.name', 'SMARTI UI') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-soft-blue-ui font-inter antialiased">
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
    </body>
</html>
