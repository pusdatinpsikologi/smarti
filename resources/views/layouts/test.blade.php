<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <x-metadata.head />

    <x-metadata.body>
        <div class="dark:bg-gray-900">
            <div class="flex flex-1 gap-4">
                <div class="w-full">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </x-metadata.body>
</html>
