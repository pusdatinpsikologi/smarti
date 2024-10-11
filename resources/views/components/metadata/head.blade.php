<head>
    <x-metadata.meta />

    <x-metadata.styles />

    <title>{{ config('app.name', 'SMARTI UI') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{ $slot }}
</head>
