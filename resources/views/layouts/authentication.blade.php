<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
        <div class="flex gap-4 bg-soft-blue-ui p-5 pt-6 dark:bg-gray-900 sm:pt-0 md:h-[100vh]">
            <div class="fixed right-20">
                <x-icon-fpsi-yellow-horizon class="h-[126px]" />
            </div>

            <div class="mt-5 flex w-full flex-1 overflow-hidden rounded-2xl bg-blue-ui px-6 py-6 text-white">
                <div class="flex flex-1 flex-col gap-20">
                    <div class="relative flex justify-between">
                        <x-icon-header-ui class="h-[38px] w-[118px]" />
                        <x-icon-new-smarti-logo class="absolute bottom-0 right-0" />
                    </div>

                    <div class="flex flex-col gap-6 px-10">
                        <div class="title">
                            <span class="font-quicksand text-4xl font-bold">
                                Unlock Potential,
                                <br />
                                Discover Strengths.
                            </span>
                        </div>
                        <div class="subtitle">
                            <p class="font-sans text-lg font-bold">
                                Kenali potensi dan pahami diri Anda
                                <br />
                                lebih baik untuk masa depan yang
                                <br />
                                lebih cerah.
                            </p>
                        </div>
                        <div class="flex items-center justify-center">
                            <x-icon-hero-img />
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-5 flex w-full flex-1 flex-col gap-2 overflow-x-hidden px-6 py-4">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
