@props([
    'header_table_name',
    'data_sources',
])

<div class="flex flex-col">
    <div class="-m-1.5 overflow-x-auto">
        <div class="inline-block min-w-full p-1.5 align-middle">
            <div
                class="overflow-hidden rounded-lg border dark:border-neutral-700"
            >
                <table
                    class="min-w-full divide-y divide-gray-200 bg-white dark:divide-neutral-700"
                >
                    <thead class="bg-gray-50 dark:bg-neutral-700">
                        <tr>
                            @foreach ($header_table_name as $header)
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-start text-xs font-medium uppercase text-gray-500 dark:text-neutral-400"
                                >
                                    {{ $header }}
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    @for ($i = 0; $i < $data_sources->quantity; $i++)
                        <tbody
                            class="divide-y divide-gray-200 dark:divide-neutral-700"
                        >
                            <tr>
                                <td
                                    class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-800 dark:text-neutral-200"
                                >
                                    {{ $data_sources->code }}
                                </td>
                                <td
                                    @class([
                                        'text-sm',
                                        'text-gray-600' => $data_sources->status == 'Not Reedemed',
                                    ])
                                >
                                    {{ $data_sources->status }}
                                </td>
                            </tr>
                        </tbody>
                    @endfor
                </table>
            </div>
        </div>
    </div>
</div>
