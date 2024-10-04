<aside class="flex h-full w-48 flex-col gap-8 rounded-3xl bg-blue-ui">
    <div class="mx-auto">
        <x-icon-fpsi-yellow-horizon class="h-[126px]" />
    </div>

    <nav class="flex w-48 flex-col gap-8 overflow-y-auto px-2">
        <div>
            <x-sidebar-link
                :href="route('dashboard')"
                wire:navigate
                :class="str_contains($currentRouteName, 'dashboard') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-home-white class="h-4 w-4" />
                </div>
                {{ __('Beranda') }}
            </x-sidebar-link>

            <x-sidebar-link
                :href="route('profile')"
                wire:navigate
                :class="str_contains($currentRouteName, 'profile') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-profile-white class="h-4 w-4" />
                </div>
                {{ __('Profile') }}
            </x-sidebar-link>
        </div>

        <div id="test-section">
            <div class="px-10">
                <span class="text-sm font-bold text-white">
                    {{ __('Psikotes') }}
                </span>
            </div>

            @can('view-digital-psychotest')
                <x-sidebar-link
                    :href="route('digital-psychotest')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'digital-psychotest') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-stethoscope-white class="h-4 w-4" />
                    </div>
                    {{ __('Psikotest Digital') }}
                </x-sidebar-link>
            @endcan

            @can('view-my-test')
                <x-sidebar-link
                    :href="route('my-test')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'my-test') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-list-todo-white class="h-4 w-4" />
                    </div>
                    {{ __('Test Anda') }}
                </x-sidebar-link>
            @endcan

            @can('view-favorite-tests')
                <x-sidebar-link
                    :href="route('favorites')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'favorites') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-bookmark-white class="h-4 w-4" />
                    </div>
                    {{ __('Favorit') }}
                </x-sidebar-link>
            @endcan

            @can('view-monitoring-test')
                <x-sidebar-link
                    :href="route('monitoring')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'monitoring') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-wallet-white class="h-4 w-4" />
                    </div>
                    {{ __('Monitoring') }}
                </x-sidebar-link>
            @endcan
        </div>

        <div id="transaction-section">
            <div class="px-10">
                <span class="text-sm font-bold text-white">
                    {{ __('Transaksi') }}
                </span>
            </div>

            @can('view-payments')
                <x-sidebar-link
                    :href="route('dashboard')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'your-account') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-wallet-white class="h-4 w-4" />
                    </div>
                    {{ __('Pembayaran') }}
                </x-sidebar-link>
            @endcan

            @can('view-vouchers')
                <x-sidebar-link
                    :href="route('vouchers')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'vouchers') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-ticket-white class="h-4 w-4" />
                    </div>
                    {{ __('Voucher') }}
                </x-sidebar-link>
            @endcan

            @can('view-invoices')
                <x-sidebar-link
                    :href="route('invoices')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'invoices') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-ticket-white class="h-4 w-4" />
                    </div>
                    {{ __('Invoice') }}
                </x-sidebar-link>
            @endcan
        </div>

        @canany(['view-question-bank', 'view-tests', 'view-projects', 'view-access'])
            <div id="manajement-section">
                <div class="px-10">
                    <span class="text-sm font-bold text-white">
                        {{ __('Manajemen') }}
                    </span>
                </div>

                @can('view-question-bank')
                    <x-sidebar-link
                        :href="route('question-bank')"
                        wire:navigate
                        :class="str_contains($currentRouteName, 'question-bank') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                    >
                        <div class="flex items-center">
                            <x-icon-ticket-white class="h-4 w-4" />
                        </div>
                        {{ __('Bank Soal') }}
                    </x-sidebar-link>
                @endcan

                @can('view-tests')
                    <x-sidebar-link
                        :href="route('tests')"
                        wire:navigate
                        :class="str_contains($currentRouteName, 'question-bank') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                    >
                        <div class="flex items-center">
                            <x-icon-ticket-white class="h-4 w-4" />
                        </div>
                        {{ __('Tes') }}
                    </x-sidebar-link>
                @endcan

                @can('view-projects')
                    <x-sidebar-link
                        :href="route('projects')"
                        wire:navigate
                        :class="str_contains($currentRouteName, 'projects') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                    >
                        <div class="flex items-center">
                            <x-icon-ticket-white class="h-4 w-4" />
                        </div>
                        {{ __('Proyek') }}
                    </x-sidebar-link>
                @endcan

                @can('view-access')
                    <x-sidebar-link
                        :href="route('access')"
                        wire:navigate
                        :class="str_contains($currentRouteName, 'access') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                    >
                        <div class="flex items-center">
                            <x-icon-ticket-white class="h-4 w-4" />
                        </div>
                        {{ __('Akses') }}
                    </x-sidebar-link>
                @endcan
            </div>
        @endcanany
    </nav>
</aside>
