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
                    <span>
                        Halo {{ $participant_name }}, Terimakasih atas partisipasi Anda dalam menyelesaikan
                        {{ $test_name }} pada {{ $start_date }}, {{ $time }}
                    </span>
                </div>

                <div>
                    <span>Anda dapat mengunduh hasil tes pada link berikut:</span>
                </div>

                <div class="flex w-full items-center justify-center">
                    <a class="font-semibold text-blue-ui" href="{{ $url }}" rel="noopener">Hasil Tes</a>
                </div>

                <div>
                    <span>
                        Link akan kadaluarsa 1 bulan dari jadwal tes. Mohon lakukan unduh hasil sebelum tenggat waktu
                        tersebut.
                    </span>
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
