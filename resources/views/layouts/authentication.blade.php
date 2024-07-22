<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-inter text-gray-900 antialiased">
    <div class="md:h-[100vh] flex pt-6 sm:pt-0 dark:bg-gray-900 gap-4 p-5 bg-soft-blue-ui">
        <div class="fixed right-20">
            <img src="{{ asset('assets/img/fpsi-yellow-horizon.png') }}" alt="fpsi logo" class="h-[126px]">
        </div>

        <div class="w-full mt-5 px-6 py-6 overflow-hidden bg-blue-ui rounded-2xl flex flex-1 text-white">
            <div class="flex flex-col gap-20">
                <img src="{{ asset('assets/img/header-ui.svg') }}" alt="header ui" class="w-[118px] h-[38px]">
                <div class="px-10 flex flex-col gap-6">
                    <div class="title">
                        <span class="text-4xl font-quicksand font-bold">Unlock Potential, <br> Discover
                            Strengths.</span>
                    </div>
                    <div class="subtitle">
                        <p class="text-lg font-bold font-sans">Kenali potensi dan pahami diri Anda <br> lebih baik untuk
                            masa
                            depan yang <br>
                            lebih cerah.</p>
                    </div>
                    <div>
                        <img src="{{ asset('assets/img/hero-img.svg') }}" alt="hero ui">
                    </div>

                </div>
            </div>

        </div>
        <div class="w-full mt-5 px-6 py-4 overflow-hidden flex-col gap-2 flex flex-1">
            {{ $slot }}
        </div>
    </div>
</body>

</html>
