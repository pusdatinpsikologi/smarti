<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <x-metadata.head />

    <x-metadata.body>
        <div class="flex gap-4 bg-soft-blue-ui p-5 pt-6 sm:pt-0 md:h-[100vh] dark:bg-gray-900">
            <div class="fixed right-20">
                <x-icon-fpsi-yellow-horizon class="h-[126px]" />
            </div>

            <div class="mt-5 flex w-full flex-1 overflow-hidden rounded-2xl bg-blue-ui px-6 py-6 text-white">
                <div class="flex flex-1 flex-col gap-20">
                    <div class="flex justify-between">
                        <x-icon-header-ui class="h-[38px] w-[118px]" />
                        <x-icon-smarti-logo />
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
            <div class="mt-5 flex w-full flex-1 flex-col gap-2 overflow-x-hidden overflow-y-scroll px-6 py-4">
                {{ $slot }}
            </div>
        </div>
    </x-metadata.body>
</html>
