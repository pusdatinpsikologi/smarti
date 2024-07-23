<aside class="bg-blue-ui w-48 rounded-3xl flex flex-col gap-8">
    <div class="mx-auto">
        <x-icon-fpsi-yellow-horizon class="h-[126px]" />
    </div>

    <nav class="flex min-h-screen w-48 px-2 flex-col gap-8">
        <div>
            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='dashboard' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <x-icon-home-white class="w-4 h-4" />
                </div>
                {{ __('Beranda') }}
            </x-sidebar-link>

            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='digital-psychotest' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <x-icon-stethoscope-white class="w-4 h-4" />
                </div>
                {{ __('Psikotest Digital') }}
            </x-sidebar-link>
        </div>

        <div id="test-section">
            <div class="px-10">
                <span class="text-sm text-white font-bold">Akun Anda</span>
            </div>
            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='your-account' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <x-icon-list-todo-white class="w-4 h-4" />
                </div>
                {{ __('Test Anda') }}
            </x-sidebar-link>

            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='favorite' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <x-icon-bookmark-white class="w-4 h-4" />
                </div>
                {{ __('Favorit') }}
            </x-sidebar-link>

            <x-sidebar-link :href="route('profile')" wire:navigate.hover
                :class="$currentRouteName ==='profile' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <x-icon-profile-white class="w-4 h-4" />
                </div>
                {{ __('Profile') }}
            </x-sidebar-link>
        </div>

        <div id="transaction-section">
            <div class="px-10">
                <span class="text-sm text-white font-bold">Transaksi</span>
            </div>
            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='your-account' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <x-icon-wallet-white class="w-4 h-4" />
                </div>
                {{ __('Pembayaran') }}
            </x-sidebar-link>

            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='favorite' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <x-icon-ticket-white class="w-4 h-4" />
                </div>
                {{ __('Voucher') }}
            </x-sidebar-link>
        </div>
    </nav>
</aside>
