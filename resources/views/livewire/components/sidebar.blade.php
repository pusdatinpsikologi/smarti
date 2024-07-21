<aside class="bg-white px-8 py-8">
    <nav class="flex min-h-screen w-[300px] flex-col space-x-2 lg:flex-col lg:space-x-0 lg:space-y-1">
        <div class="flex flex-col gap-4">
            <x-sidebar-link :href="route('dashboard')" wire:navigate.hover
                :class="$currentRouteName ==='dashboard' ? 'bg-purple-ui text-white': ''">
                {{ __('Dashboard') }}
            </x-sidebar-link>

            <div id="test-section flex gap-4 flex-col">
                <span class="text-sm font-medium">Test</span>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover
                    :class="$currentRouteName ==='profile' ? 'bg-purple-ui text-white': ''">
                    {{ __('Test Tersedia') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover>
                    {{ __('Test Anda') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover>
                    {{ __('Favorit') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover>
                    {{ __('Monitor Test') }}
                </x-sidebar-link>
            </div>

            <div id="transaction-section">
                <span class="text-sm font-medium">Transaksi</span>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover>
                    {{ __('Tagihan & Pembayaran') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover>
                    {{ __('Voucher') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover>
                    {{ __('Monitor Transaksi') }}
                </x-sidebar-link>
            </div>

            <div id="management-section">
                <span class="text-sm font-medium">Manajemen</span>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover>
                    {{ __('Bank Soal') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover>
                    {{ __('Test') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover>
                    {{ __('Proyek') }}
                </x-sidebar-link>
                <x-sidebar-link :href="route('profile')" wire:navigate.hover>
                    {{ __('Akses') }}
                </x-sidebar-link>
            </div>
        </div>
    </nav>
</aside>