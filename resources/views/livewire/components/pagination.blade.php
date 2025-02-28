<menu class="mt-6 flex w-full items-center justify-center gap-x-2.5 text-base font-medium text-secondary-gray">
    @if ($totalPage > 0)
        <!-- Tombol Previous -->
        <li class="flex items-center">
            <button
                class="flex cursor-pointer items-center p-1 text-secondary-gray disabled:opacity-50"
                wire:click="setPage({{ $currentPage - 1 }})"
                @if ($currentPage <= 1) disabled @endif
            >
                <x-icon-chevrons-left class="mr-2 h-4 w-4" />

                {{ __('Sebelumnya') }}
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
                        class="{{ $currentPage === $i ? 'bg-blue-ui text-white' : '' }} cursor-pointer rounded-full px-4 py-2"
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
                    class="{{ $currentPage === 1 ? 'bg-blue-ui text-white' : '' }} cursor-pointer rounded-full px-4 py-2"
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
                    class="{{ $currentPage === $i ? 'bg-blue-ui text-white' : 'transition-300 hover:bg-blue-200' }} flex cursor-pointer items-center rounded-full px-3 py-1"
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
                    class="{{ $currentPage == $totalPages ? 'bg-blue-ui text-white' : '' }} cursor-pointer rounded-full px-3 py-2"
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
                {{ __('Berikutnya') }}
                <x-icon-chevrons-right class="ml-2 h-4 w-4" />
            </button>
        </li>
    @endif
</menu>
