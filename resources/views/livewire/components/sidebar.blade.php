<aside class="flex h-full w-48 flex-col gap-8 rounded-3xl bg-blue-ui">
    <div class="mx-auto">
        <x-icon-fpsi-yellow-horizon class="h-[126px]" />
    </div>

    <nav class="flex w-48 flex-col gap-8 overflow-y-auto px-2">
        <div>
            <x-navigations.sidebar-link
                :href="route('dashboard')"
                wire:navigate
                :class="str_contains($currentRouteName, 'dashboard') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-home-white class="h-4 w-4" />
                </div>
                {{ __('Beranda') }}
            </x-navigations.sidebar-link>

            <x-navigations.sidebar-link
                :href="route('profile')"
                wire:navigate
                :class="str_contains($currentRouteName, 'profile') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-profile-white class="h-4 w-4" />
                </div>
                {{ __('Profile') }}
            </x-navigations.sidebar-link>
        </div>

        <div id="test-section">
            <div class="px-10">
                <span class="text-sm font-bold text-white">
                    {{ __('Psikotes') }}
                </span>
            </div>

            @can('view-digital-psychotest')
                <x-navigations.sidebar-link
                    :href="route('digital-psychotest')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'digital-psychotest') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-stethoscope-white class="h-4 w-4" />
                    </div>
                    {{ __('Psikotest Digital') }}
                </x-navigations.sidebar-link>
            @endcan

            @can('view-my-test')
                <x-navigations.sidebar-link
                    :href="route('my-test')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'my-test') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-list-todo-white class="h-4 w-4" />
                    </div>
                    {{ __('Test Anda') }}
                </x-navigations.sidebar-link>
            @endcan

            @can('view-favorite-tests')
                <x-navigations.sidebar-link
                    :href="route('favorites')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'favorites') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-bookmark-white class="h-4 w-4" />
                    </div>
                    {{ __('Favorit') }}
                </x-navigations.sidebar-link>
            @endcan

            @can('view-monitoring-test')
                <x-navigations.sidebar-link
                    :href="route('monitoring')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'monitoring') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-monitor-check-white class="h-4 w-4" />
                    </div>
                    {{ __('Monitoring') }}
                </x-navigations.sidebar-link>
            @endcan
        </div>

        <div id="transaction-section">
            <div class="px-10">
                <span class="text-sm font-bold text-white">
                    {{ __('Transaksi') }}
                </span>
            </div>

            @can('view-payments')
                <x-navigations.sidebar-link
                    :href="route('payments')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'payments') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-wallet-white class="h-4 w-4" />
                    </div>
                    {{ __('Pembayaran') }}
                </x-navigations.sidebar-link>
            @endcan

            @can('view-vouchers')
                <x-navigations.sidebar-link
                    :href="route('vouchers')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'vouchers') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-ticket-white class="h-4 w-4" />
                    </div>
                    {{ __('Voucher') }}
                </x-navigations.sidebar-link>
            @endcan

            @can('view-invoices')
                <x-navigations.sidebar-link
                    :href="route('invoices')"
                    wire:navigate
                    :class="str_contains($currentRouteName, 'invoices') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-invoice-white class="h-4 w-4" />
                    </div>
                    {{ __('Invoice') }}
                </x-navigations.sidebar-link>
            @endcan
        </div>

        @canany(['view-question-bank', 'view-tests', 'view-projects', 'view-access', 'view-livechat'])
            <div id="manajement-section">
                <div class="px-10">
                    <span class="text-sm font-bold text-white">
                        {{ __('Manajemen') }}
                    </span>
                </div>

                @can('view-question-bank')
                    <x-navigations.sidebar-link
                        :href="route('question-bank')"
                        wire:navigate
                        :class="str_contains($currentRouteName, 'question') || str_contains($currentRouteName, 'measuring') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                    >
                        <div class="flex items-center">
                            <x-icon-question-bank-white class="h-4 w-4" />
                        </div>
                        {{ __('Bank Soal') }}
                    </x-navigations.sidebar-link>
                @endcan

                @can('view-tests')
                    <x-navigations.sidebar-link
                        :href="route('tests')"
                        wire:navigate
                        :class="str_contains($currentRouteName, 'tests') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                    >
                        <div class="flex items-center">
                            <x-icon-test-white class="h-4 w-4" />
                        </div>
                        {{ __('Tes') }}
                    </x-navigations.sidebar-link>
                @endcan

                @can('view-projects')
                    <x-navigations.sidebar-link
                        :href="route('projects')"
                        wire:navigate
                        :class="str_contains($currentRouteName, 'projects') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                    >
                        <div class="flex items-center">
                            <x-icon-briefcase-white class="h-4 w-4" />
                        </div>
                        {{ __('Proyek') }}
                    </x-navigations.sidebar-link>
                @endcan

                @can('view-access')
                    <x-navigations.sidebar-link
                        :href="route('access')"
                        wire:navigate
                        :class="str_contains($currentRouteName, 'access') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                    >
                        <div class="flex items-center">
                            <x-icon-access-white class="h-4 w-4" />
                        </div>
                        {{ __('Akses') }}
                    </x-navigations.sidebar-link>
                @endcan

                @can('view-livechat')
                    <x-navigations.sidebar-link
                        :href="route('livechat')"
                        wire:navigate
                        :class="str_contains($currentRouteName, 'livechat') ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                    >
                        <div class="flex items-center">
                            <x-icon-livechat-white class="h-4 w-4" />
                        </div>
                        {{ __('Livechat') }}
                    </x-navigations.sidebar-link>
                @endcan
            </div>
        @endcanany
    </nav>
</aside>
