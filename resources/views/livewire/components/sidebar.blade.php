<aside class="bg-blue-ui w-48 rounded-3xl flex flex-col gap-8">
    <div class="mx-auto">
        <img src="{{ asset('assets/img/fpsi-yellow-horizon.png') }}" alt="fpsi logo"
            class="h-[126px] shadow-ui-yellow-horizon">
    </div>

    <nav class="flex min-h-screen w-48 px-2 flex-col gap-8">
        <div>
            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='dashboard' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <img src="{{ asset('assets/icon/home-icon.svg') }}" alt="home icon" class="w-4 h-4">
                </div>
                {{ __('Beranda') }}
            </x-sidebar-link>

            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='digital-psychotest' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <img src="{{ asset('assets/icon/stethoscope-icon.svg') }}" alt="stethoscope icon" class="w-4 h-4">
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
                    <img src="{{ asset('assets/icon/list-todo-icon.svg') }}" alt="stethoscope icon" class="w-4 h-4">
                </div>
                {{ __('Test Anda') }}
            </x-sidebar-link>

            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='favorite' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <img src="{{ asset('assets/icon/bookmark-icon.svg') }}" alt="stethoscope icon" class="w-4 h-4">
                </div>
                {{ __('Favorit') }}
            </x-sidebar-link>

            <x-sidebar-link :href="route('profile')" wire:navigate.hover
                :class="$currentRouteName ==='profile' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <img src="{{ asset('assets/icon/profile-icon.svg') }}" alt="stethoscope icon" class="w-4 h-4">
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
                    <img src="{{ asset('assets/icon/wallet-icon.svg') }}" alt="stethoscope icon" class="w-4 h-4">
                </div>
                {{ __('Pembayaran') }}
            </x-sidebar-link>

            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='favorite' ? 'bg-chill-blue-ui text-white': 'text-light-blue-ui'">
                <div class="flex items-center">
                    <img src="{{ asset('assets/icon/ticket-icon.svg') }}" alt="stethoscope icon" class="w-4 h-4">
                </div>
                {{ __('Voucher') }}
            </x-sidebar-link>
        </div>
    </nav>
</aside>
