<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;
use App\Services\UserService;

new class extends Component {
    private $userService;
    public $username;

    public function boot()
    {
        $this->userService = new UserService();
    }

    public function mount()
    {
        $this->username = $this->userService->getUsername();
    }
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div class="flex gap-2" id="damn">
    <livewire:components.language-switcher />

    <nav x-data="{ open: false }">
        <div class="flex h-16">
            <!-- Settings Dropdown -->
            <div class="flex-end hidden sm:ms-6 sm:flex sm:items-center">
                <x-dropdown width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex rounded-md border border-transparent px-3 py-2 text-sm font-medium leading-4 transition duration-150 ease-in-out hover:text-gray-700 focus:outline-none dark:bg-gray-800 dark:text-gray-400 dark:hover:text-gray-300"
                        >
                            <div class="flex flex-col gap-2 text-left">
                                <div
                                    x-data="{{ json_encode(['name' => $username]) }}"
                                    x-on:profile-updated.window="name = $event.detail.name"
                                    class="font-semibold"
                                >
                                    {{ $username }}
                                </div>
                                <div
                                    x-data="{{ json_encode(['email' => auth()->user()->email]) }}"
                                    class="w-48 max-w-48 truncate text-gray-500"
                                >
                                    {{ auth()->user()->email }}
                                </div>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Authentication -->

                        <button wire:click="logout" class="w-full text-start">
                            <x-navigations.dropdown-link>
                                {{ __('Keluar') }}
                            </x-navigations.dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button
                    @click="open = ! open"
                    class="inline-flex items-center justify-center rounded-md p-2 text-gray-400 transition duration-150 ease-in-out hover:bg-gray-100 hover:text-gray-500 focus:bg-gray-100 focus:text-gray-500 focus:outline-none dark:text-gray-500 dark:hover:bg-gray-900 dark:hover:text-gray-400 dark:focus:bg-gray-900 dark:focus:text-gray-400"
                >
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path
                            :class="{'hidden': open, 'inline-flex': ! open }"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />
                        <path
                            :class="{'hidden': ! open, 'inline-flex': open }"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Responsive Navigation Menu -->
        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
            <div class="space-y-1 pb-3 pt-2">
                <x-navigations.responsive-nav-link
                    :href="route('dashboard')"
                    :active="request()->routeIs('dashboard')"
                    wire:navigate
                >
                    {{ __('Dashboard') }}
                </x-navigations.responsive-nav-link>
            </div>

            <!-- Responsive Settings Options -->
            <div class="border-t border-gray-200 pb-1 pt-4 dark:border-gray-600">
                <div class="px-4">
                    <div
                        class="text-base font-medium text-gray-800 dark:text-gray-200"
                        x-data="{{ json_encode(['name' => auth()->user()->name]) }}"
                        x-text="name"
                        x-on:profile-updated.window="name = $event.detail.name"
                    ></div>
                    <div class="text-sm font-medium text-gray-500">
                        {{ auth()->user()->email }}
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-navigations.responsive-nav-link :href="route('profile')" wire:navigate>
                        {{ __('Profil') }}
                    </x-navigations.responsive-nav-link>

                    <!-- Authentication -->
                    <button wire:click="logout" class="w-full text-start">
                        <x-navigations.responsive-nav-link>
                            {{ __('Keluar') }}
                        </x-navigations.responsive-nav-link>
                    </button>
                </div>
            </div>
        </div>
    </nav>
</div>

@script
    <script>
        let lastScrollTop = 0; // To store the last scroll position
        const elementToHide = document.getElementById('damn');

        window.onscroll = function (ev) {
            const currentScrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (currentScrollTop > lastScrollTop) {
                elementToHide.style.display = 'none';
            } else {
                elementToHide.style.display = 'flex';
            }

            lastScrollTop = currentScrollTop <= 0 ? 0 : currentScrollTop;
        };
    </script>
@endscript
