<div class="col-span-12" x-data="{ isDropdownOpen: false }">
    <hgroup class="mb-[27px] flex w-full flex-row items-center justify-between">
        <div class="flex flex-row items-center gap-x-2.5">
            <livewire:components.search placeholder="{{ __('Cari') }}" />
            <label
                class="relative w-20 select-none rounded-lg border bg-white shadow-text-input"
            >
                <button
                    class="flex w-full items-center justify-between gap-x-2 px-4 py-2.5 text-gray-500"
                    x-on:click="isDropdownOpen = !isDropdownOpen"
                >
                    <span class="text text-base font-medium">
                        {{ $this->itemsPerPage }}
                    </span>

                    <x-icon-chevrons-up-down class="h-4 w-4" />
                </button>

                <ul
                    class="medium-scrollbar absolute left-0 top-[45px] flex max-h-[250px] min-h-fit min-w-[300px] max-w-fit flex-col gap-y-2 overflow-y-auto rounded-lg border bg-white px-2 py-2"
                    x-data="{ itemsPerPage: 1 }"
                    x-show="isDropdownOpen"
                >
                    <li
                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                        wire:click="selectItemPerPage(5)"
                    >
                        5
                    </li>
                    <li
                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                        wire:click="selectItemPerPage(10)"
                    >
                        10
                    </li>
                    <li
                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                        wire:click="selectItemPerPage(15)"
                    >
                        15
                    </li>
                    <li
                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                        wire:click="selectItemPerPage(20)"
                    >
                        20
                    </li>
                    <li
                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                        wire:click="selectItemPerPage(30)"
                    >
                        30
                    </li>
                    <li
                        class="transition-300 w-full cursor-pointer rounded-lg px-3 py-1 hover:bg-[#F3F4F6]"
                        wire:click="selectItemPerPage(50)"
                    >
                        50
                    </li>
                </ul>
            </label>
        </div>
    </hgroup>
    <!-- Tampilkan item-item yang difilter -->
    <table class="min-w-full text-[15px] font-medium">
        <thead>
            <tr class="bg-[#D9ECFB] normal-case">
                <th class="min-w-[110px] py-4 pl-5 text-start">No Ujian</th>
                <th class="min-w-[283px] max-w-fit pl-4 text-start">
                    Nama Peserta
                </th>
                <th class="min-w-[250px] pl-4 text-start">Email</th>
                <th class="min-w-[100px] pl-4 text-start">Status Tes</th>
                <th class="min-w-[100px] pl-4 text-start">Tes Mulai</th>
                <th class="min-w-[100px] pl-4 text-start">Tes Selesai</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($this->renderedItems as $item)
                <tr class="border-b bg-[#F7FBFF] text-[#1F2937] even:bg-white">
                    <td class="px-4 py-4">{{ $item['no_ujian'] }}</td>
                    <td class="px-4 py-2">
                        {{ $item['nama_peserta'] }}
                    </td>
                    <td class="px-4 py-2">{{ $item['email'] }}</td>
                    <td
                        class="{{ $item['status_tes'] == 'Aktif' ? 'text-[#14B8A6]' : ($item['status_tes'] == 'Selesai' ? 'text-[#1982D2]' : 'text-[#EF4444]') }} px-4 py-2"
                    >
                        {{ $item['status_tes'] }}
                    </td>

                    <td class="px-4 py-2">{{ $item['tes_mulai'] }}</td>
                    <td class="px-4 py-2">
                        {{ $item['tes_selesai'] ?? '-' }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    <menu
        class="mt-6 flex w-full items-center justify-center gap-x-2.5 text-base font-medium text-[#6B7280]"
    >
        <!-- Tombol Previous -->
        <li class="flex items-center">
            <button
                class="flex cursor-pointer items-center p-1 text-[#6B7280] disabled:opacity-50"
                wire:click="setPage({{ $currentPage - 1 }})"
                @if ($currentPage <= 1) disabled @endif
            >
                <x-icon-chevrons-left class="mr-2 h-4 w-4" />

                Previous
            </button>
        </li>

        @php
            $totalPages = $this->totalPages();
            $showPages = 3;
        @endphp

        @if ($totalPages <= 5)
            <!-- Jika total halaman <= 5, tampilkan semua halaman -->
            @for ($i = 1; $i <= $totalPages; $i++)
                <li class="flex items-center">
                    <button
                        class="{{ $currentPage === $i ? 'bg-[#E5E7EB]' : '' }} cursor-pointer rounded-full px-4 py-2"
                        wire:click="setPage({{ $i }})"
                    >
                        {{ $i }}
                    </button>
                </li>
            @endfor
        @else
            <!-- Halaman pertama -->
            <li class="flex items-center">
                <button
                    class="{{ $currentPage === 1 ? 'bg-[#E5E7EB]' : '' }} cursor-pointer rounded-full px-4 py-2"
                    wire:click="setPage(1)"
                >
                    1
                </button>
            </li>

            @if ($currentPage > 3)
                <!-- Tampilkan "..." jika lebih dari halaman 3 -->
                <li class="flex items-center">...</li>
            @endif

            <!-- Halaman di tengah -->
            @for ($i = max(2, $currentPage - 1); $i <= min($totalPages - 1, $currentPage + 1); $i++)
                <li
                    class="{{ $currentPage === $i ? 'bg-[#E5E7EB]' : '' }} flex cursor-pointer items-center rounded-full px-3 py-1"
                >
                    <button class="" wire:click="setPage({{ $i }})">
                        {{ $i }}
                    </button>
                </li>
            @endfor

            @if ($currentPage < $totalPages - 2)
                <!-- Tampilkan "..." jika lebih dari halaman kedua terakhir -->
                <li class="flex items-center">...</li>
            @endif

            <!-- Halaman terakhir -->
            <li class="flex items-center">
                <button
                    class="{{ $currentPage == $totalPages ? 'bg-[#E5E7EB]' : '' }} cursor-pointer rounded-full px-3 py-2"
                    wire:click="setPage({{ $totalPages }})"
                >
                    {{ $totalPages }}
                </button>
            </li>
        @endif

        <!-- Tombol Next -->
        <li class="flex items-center">
            <button
                class="flex cursor-pointer items-center p-1 disabled:opacity-50"
                wire:click="setPage({{ $currentPage + 1 }})"
                @if ($currentPage >= $totalPages) disabled @endif
            >
                Next
                <x-icon-chevrons-right class="ml-2 h-4 w-4" />
            </button>
        </li>
    </menu>
</div>
