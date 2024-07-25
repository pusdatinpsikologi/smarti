@props(['placeholder'])

<div class="space-y-3">
    <textarea rows="2"
        {{$attributes->merge(['class' => "sm:p-5 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600"])}} placeholder="{{ $placeholder }}"></textarea>
</div>