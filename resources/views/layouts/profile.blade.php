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
        <link
            href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap"
            rel="stylesheet"
        />

        <title>{{ config('app.name', 'SMARTI UI') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-inter text-gray-900 antialiased">
        <div
            class="flex gap-4 bg-soft-blue-ui p-5 pt-6 sm:pt-0 md:h-[100vh] dark:bg-gray-900"
        >
            <div class="fixed right-20">
                <x-icon-fpsi-yellow-horizon class="h-[126px]" />
            </div>

            <div
                class="mt-5 flex w-full flex-1 overflow-hidden rounded-2xl bg-blue-ui bg-radial-gradient px-6 py-6 text-white"
            >
                <div class="flex flex-1 flex-col gap-8">
                    <x-icon-header-ui class="h-[38px] w-[118px]" />
                    <div class="flex items-center justify-center">
                        <x-icon-hero-profile />
                    </div>

                    <div class="flex flex-col gap-6 px-10">
                        <p class="font-quicksand text-2xl font-semibold">
                            Hi {{ auth()->user()->name }},
                        </p>
                        <div class="title">
                            <span class="font-quicksand text-4xl font-bold">
                                Lengkapi profil,
                                <br />
                                untuk hasil maksimal.
                            </span>
                        </div>
                        <div class="subtitle">
                            <p class="font-sans text-lg">
                                Profile lengkap Anda dibutuhkan untuk
                                <br />
                                dievaluasi agar hasil psikotest Anda
                                <br />
                                lebih valid dan terlindungi.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div
                class="mt-5 flex w-full flex-1 flex-col gap-2 overflow-hidden px-6 py-4"
            >
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
