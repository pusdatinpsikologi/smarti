<aside class="flex w-48 flex-col gap-8 rounded-3xl bg-blue-ui">
    <div class="mx-auto">
        <x-icon-fpsi-yellow-horizon class="h-[126px]" />
    </div>

    <nav class="flex min-h-screen w-48 flex-col gap-8 px-2">
        <div>
            <x-sidebar-link
                :href="route('dashboard')"
                wire:navigate
                :class="$currentRouteName ==='dashboard' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-home-white class="h-4 w-4" />
                </div>
                {{ __('Beranda') }}
            </x-sidebar-link>

            <x-sidebar-link
                :href="route('dashboard')"
                wire:navigate
                :class="$currentRouteName ==='digital-psychotest' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-stethoscope-white class="h-4 w-4" />
                </div>
                {{ __('Psikotest Digital') }}
            </x-sidebar-link>
        </div>

        <div id="test-section">
            <div class="px-10">
                <span class="text-sm font-bold text-white">Akun Anda</span>
            </div>
            <x-sidebar-link
                :href="route('available-tests')"
                wire:navigate
                :class="$currentRouteName ==='available-tests' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-list-todo-white class="h-4 w-4" />
                </div>
                {{ __('Test Tersedia') }}
            </x-sidebar-link>

            <x-sidebar-link
                :href="route('my-test')"
                wire:navigate
                :class="$currentRouteName ==='my-test' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-list-todo-white class="h-4 w-4" />
                </div>
                {{ __('Test Anda') }}
            </x-sidebar-link>

            <x-sidebar-link
                :href="route('dashboard')"
                wire:navigate
                :class="$currentRouteName ==='favorite' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-bookmark-white class="h-4 w-4" />
                </div>
                {{ __('Favorit') }}
            </x-sidebar-link>

            <x-sidebar-link
                :href="route('profile')"
                wire:navigate
                :class="$currentRouteName ==='profile' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-profile-white class="h-4 w-4" />
                </div>
                {{ __('Profile') }}
            </x-sidebar-link>
        </div>

        <div id="transaction-section">
            <div class="px-10">
                <span class="text-sm font-bold text-white">Transaksi</span>
            </div>
            <x-sidebar-link
                :href="route('dashboard')"
                wire:navigate
                :class="$currentRouteName ==='your-account' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
            >
                <div class="flex items-center">
                    <x-icon-wallet-white class="h-4 w-4" />
                </div>
                {{ __('Pembayaran') }}
            </x-sidebar-link>

            @can('view-vouchers')
                <x-sidebar-link
                    :href="route('dashboard')"
                    wire:navigate
                    :class="$currentRouteName ==='favorite' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'"
                >
                    <div class="flex items-center">
                        <x-icon-ticket-white class="h-4 w-4" />
                    </div>
                    {{ __('Voucher') }}
                </x-sidebar-link>
            @endcan
        </div>
    </nav>
</aside>
