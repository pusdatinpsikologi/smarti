<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <x-metadata.head />

    <x-metadata.body>
        <div class="dark:bg-gray-900">
            <div class="relative">
                <div class="fixed right-10 z-10">
                    <x-icon-fpsi-yellow-horizon class="h-[126px]" />
                </div>
            </div>

            <div class="flex flex-1 gap-4">
                <div class="w-full">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </x-metadata.body>
</html>
