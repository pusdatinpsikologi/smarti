<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <x-head />

    <x-body>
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
    </x-body>
</html>
