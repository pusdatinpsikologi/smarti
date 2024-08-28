<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <x-head />

    <x-body>
        <div class="px-4 py-4 dark:bg-gray-900">
            <div class="w-full">
                {{ $slot }}
            </div>
        </div>
    </x-body>
</html>
