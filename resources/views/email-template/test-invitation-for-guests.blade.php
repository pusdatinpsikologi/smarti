<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <x-meta />

        <x-styles />

        @vite(['resources/css/app.css'])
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
                <p>Email undangan tes untuk jenis tes IQ {{ $test_type }}</p>
                <p class="text-black-ui">Halo {{ $name }}!,</p>

                <div class="flex flex-col gap-1">
                    <p>
                        Perusahaan PT {{ $company_name }} mengundang Anda untuk
                        mengikuti Tes
                    </p>
                    <p>IQ yang akan dilaksanakan pada:</p>
                    <p>Tanggal: {{ $start_date }}</p>
                    <p>Shift: {{ $shift }}</p>
                    <p>Jam: {{ $schedule }}</p>
                </div>

                <div class="flex flex-col gap-1">
                    <p>
                        Klik
                        <a
                            href="{{ $test_invitation_url }}"
                            class="text-blue-500 hover:underline"
                        >
                            disini
                        </a>
                        atau salin link berikut ini di browser
                    </p>
                    <p class="break-words">
                        <a
                            href="{{ $test_invitation_url }}"
                            class="text-blue-500 hover:underline"
                        >
                            {{ $test_invitation_url }}
                        </a>
                    </p>

                    <p>
                        Berikut adalah nomor ujian Anda : {{ $voucher_code }}
                    </p>

                    <p>
                        Anda hanya dapat mengikuti tes pada jam dan waktu yang
                        ditentukan
                    </p>
                </div>

                <div>
                    <p>
                        Tes ini bertujuan untuk mengevaluasi kemampuan kognitif
                        Anda. Jika ada pertanyaan atau kendala, jangan ragu
                        untuk menghubungi kami di [Nomor Telepon] atau melalui
                        email ini.
                    </p>
                </div>

                <div>
                    <p>
                        Kami berharap dapat bertemu dengan Anda dan semoga
                        sukses dalam tes ini.
                    </p>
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
