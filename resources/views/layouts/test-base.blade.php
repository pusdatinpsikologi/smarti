<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <x-metadata.head />

    <x-metadata.body>
        <div class="dark:bg-gray-900">
            <div class="relative">
                <div class="absolute right-10">
                    <x-icon-fpsi-yellow-horizon class="h-[126px]" />
                </div>
            </div>

            <div class="flex flex-1 gap-4 pr-24">
                <main class="min-h-screen w-full">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </x-metadata.body>
</html>
