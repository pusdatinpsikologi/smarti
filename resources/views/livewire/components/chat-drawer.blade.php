<div>
    @if (! $this->psychologyRoles)
        <div x-data="{ open: $wire.entangle('isOpenDrawer') }">
            <div
                class="transition-300 fixed bottom-6 right-5 flex cursor-pointer gap-2 rounded-[40px] bg-white px-5 py-2 shadow-lg hover:bg-blue-100"
                wire:click="openDrawer"
            >
                <x-icon-message-square class="h-7 w-7" />

                <span class="my-auto font-semibold text-badge-blue">{{ __('Smarti Live Chat') }}</span>

                @if ($this->all_unread_messages > 0)
                    <div class="my-auto h-2 w-2 rounded-full bg-medium-red"></div>
                @endif
            </div>

            <div
                x-show="open"
                x-cloak
                x-transition.opacity
                class="fixed inset-0 z-40 bg-black bg-opacity-10"
                @click="open = false"
            ></div>

            <div
                x-cloak
                x-show="open"
                x-transition:enter="transition duration-300 ease-out"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition duration-300 ease-in"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                class="fixed right-0 top-0 z-50 h-full w-[450px] bg-soft-blue-ui shadow-lg"
            >
                <div id="header" class="flex h-[62px] justify-between bg-dark-blue-ui px-5 py-[15px] text-white">
                    <div class="flex gap-2">
                        <x-icon-messages-square-white class="h-7 w-7" />
                        <span class="my-auto font-quicksand text-lg font-bold">Smarti Live Chat</span>
                    </div>
                    <div class="my-auto flex cursor-pointer gap-2">
                        <x-icon-minimize-icon class="h-6 w-6" @click="open = false" />
                        <x-icon-close-overlay class="h-6 w-6" @click="open = false" />
                    </div>
                </div>

                <article class="flex h-full flex-col overflow-hidden rounded-2xl">
                    <ul
                        class="flex max-h-[calc(100vh-150px)] flex-1 flex-col space-y-5 overflow-y-scroll border-x px-8 py-5"
                    >
                        @if ($all_messages->isEmpty())
                            <div class="m-auto text-secondary-gray">Belum ada Pesan</div>
                        @endif

                        @if ($all_messages->isNotEmpty())
                            @foreach ($all_messages as $item)
                                @php
                                    $isSender = auth()->id() === $item->sender_id;
                                @endphp

                                <li class="{{ $isSender ? 'flex-row-reverse' : '' }} group flex flex-row gap-4">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary-gray"
                                    >
                                        <p class="font-semibold text-white">
                                            {{ strtoupper(substr($item->sender_name, 0, 1)) }}
                                        </p>
                                    </div>

                                    <fieldset class="flex-1 flex-col">
                                        <blockquote
                                            class="{{ $isSender ? 'bg-bubble-green text-gray-800' : 'border bg-white text-secondary-gray' }} h-auto rounded-xl p-3 font-medium"
                                        >
                                            {{ $item->message }}
                                        </blockquote>

                                        @if ($isSender)
                                            <div class="flex flex-row items-center justify-end gap-1">
                                                <x-icon-check-check />
                                                <span class="text-[11px] text-secondary-gray">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </div>
                                        @endif
                                    </fieldset>
                                </li>
                            @endforeach
                        @endif
                    </ul>

                    <form wire:submit="sendChatToAdmin" class="bg-neutral-100 p-5">
                        <fieldset class="flex items-stretch overflow-hidden rounded-md shadow-text-input">
                            <label class="min-h-full flex-1">
                                <input
                                    wire:model="messages"
                                    class="min-h-full w-full appearance-none border-0 bg-white"
                                    placeholder="Ketik pesan ..."
                                />
                            </label>

                            <button class="grid place-items-center bg-blue-ui p-3">
                                <x-icon-send class="text-white" />
                            </button>
                        </fieldset>
                    </form>
                </article>
            </div>
        </div>
    @endif
</div>
