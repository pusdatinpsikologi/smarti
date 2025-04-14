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

    <body class="bg-[#edf1f7]">
        <div class="flex flex-col items-center justify-center">
            <div class="p-[25px]">
                <span class="text-xl font-semibold text-gray-800">
                    {{ config('app.name') }}
                </span>
            </div>
            <div
                class="flex w-[660px] max-w-full flex-col gap-4 rounded-md bg-white p-8 text-left text-[#718096] shadow-md"
            >
                <div>
                    <span>Selamat! Anda telah berhasil melakukan Tes.</span>
                </div>

                <div>
                    <p>Untuk melihat hasil Tes, silahkan klik tombol berikut.</p>
                    <p>Terima Kasih.</p>
                </div>

                <div class="flex w-full items-center justify-center">
                    <a
                        class="transition-300 block w-auto rounded-lg bg-blue-ui px-6 py-[14px] text-[14px] text-white hover:bg-slightly-dark-blue-ui"
                        href="{{ $url }}"
                        rel="noopener"
                    >
                        Unduh Hasil Tes
                    </a>
                </div>

                <div>
                    <span>Salam hangat,</span>
                </div>

                <div>
                    <span class="font-semibold">{{ config('app.name') }}</span>
                </div>
            </div>

            <footer>
                <div class="p-[25px]">
                    <span class="text-sm text-[#B0ADC5]">
                        &copy;
                        {{ date('Y') }}
                        {{ config('app.name') }}. All rights reserved.
                    </span>
                </div>
            </footer>
        </div>
    </body>
</html>
