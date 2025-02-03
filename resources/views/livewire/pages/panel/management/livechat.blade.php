<?php

use App\Services\UserPermissionsService;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Events\ChatDelivered;
use App\Services\ChatServices;
use App\Events\NewChat;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    private $chatServices;
    private $userPermissionsService;

    public $list_staffs = [];

    public $chat = '';
    public $chats_received = [];
    public $chats_sended = [];
    public $selected_user_id = null;
    public $selected_user = null;

    public function boot(UserPermissionsService $userPermissionsService)
    {
        $this->userPermissionsService = $userPermissionsService;
        $this->chatServices = new ChatServices();
    }

    public function mount()
    {
        $this->list_staffs = $this->userPermissionsService->getListOfStaffInCompany('zgbckyfrrcl58n9');
        $this->initSession();
    }

    public function setSelectedUser($user)
    {
        $user = json_decode(json_encode($user));
        $this->selected_user = $user;
    }

    #[On('echo:chat,NewChat')]
    public function notifyNewChatFromParticipant($event)
    {
        $updated_chat_status = $this->chatServices->updateChatStatus($event['id']);
        broadcast(new ChatDelivered($updated_chat_status));
    }

    public function send()
    {
        $sending = (object) [
            'chat' => $this->chat,
            'timestamp' => json_encode(Date::now()->format('Y-m-d H:i:s')),
        ];

        $this->saveSession($this->chats_sended, $sending);
        $this->clearChat();
    }

    private function initSession()
    {
        if (
            Session::has('live-chat-temporary-storage-received') &&
            Session::has('live-chat-temporary-storage-sended')
        ) {
            $this->chats_received = collect(Session::get('live-chat-temporary-storage-received', []))->all();
            $this->chats_sended = collect(Session::get('live-chat-temporary-storage-sended', []))->all();
        } else {
            Session::put('live-chat-temporary-storage-received', []);
            Session::put('live-chat-temporary-storage-sended', []);
        }
    }

    private function saveSession($initial_value, $additional_value)
    {
        $this->chats_sended = array_merge($initial_value, [$additional_value]);
        Session::put('live-chat-temporary-storage-sended', $this->chats_sended);
    }

    private function clearChat()
    {
        $this->chat = '';
    }
}; ?>

<section class="flex max-h-screen min-h-screen flex-col items-center overflow-hidden p-8">
    <h2 class="w-full font-quicksand text-3xl font-bold">Live Chat</h2>

    <article class="mt-8 grid w-full flex-1 grid-cols-12 gap-8">
        <div class="col-span-3">
            <livewire:components.search
                :classNames="['container' => 'w-full', 'input' => 'w-full']"
                placeholder="{{ __('Cari Tes') }}"
            />
            <ul class="mt-8 flex flex-col gap-y-4">
                @foreach ($list_staffs->users as $key => $user)
                    <label
                        for="{{ $user->id }}"
                        class="flex items-center gap-x-2 rounded-md bg-white p-2.5 font-medium shadow-text-input hover:cursor-pointer has-[:checked]:bg-blue-ui has-[:checked]:text-white"
                    >
                        <input
                            id="{{ $user->id }}"
                            name="user"
                            type="radio"
                            class="hidden"
                            value="{{ $user->id }}"
                            wire:model="selected_user_id"
                            wire:change="setSelectedUser({{ json_encode($user) }})"
                        />
                        <x-icon-user-2 />
                        {{ $user->name }}
                    </label>
                @endforeach
            </ul>
        </div>

        <div class="col-span-9">
            <article class="flex h-full flex-col overflow-hidden rounded-2xl">
                @if ($selected_user)
                    <hgroup class="flex items-center justify-between bg-blue-ui p-4 text-white">
                        <h6 class="flex items-center gap-x-2 font-bold">
                            <x-icon-user-2 />
                            {{ $selected_user->name ?? '' }}
                        </h6>

                        <time datetime="25 Okt 2024">25 Okt 2024</time>
                    </hgroup>

                    <ul
                        class="flex max-h-[calc(100vh-256px)] flex-1 flex-col space-y-5 overflow-y-scroll border-x px-8 py-5"
                    >
                        @foreach ($this->chats_sended as $key => $item)
                            <li class="group flex flex-row gap-4 even:flex-row-reverse">
                                <figure class="aspect-square size-12 overflow-hidden rounded-full">
                                    <img
                                        src="/private/avatar/live-chat.png"
                                        alt=""
                                        class="h-full w-full object-cover object-center"
                                    />
                                </figure>

                                <fieldset class="flex-1 flex-col">
                                    <blockquote
                                        class="rounded-2xl border-2 bg-white p-5 font-medium text-gray-500 group-even:bg-teal-300 group-even:text-gray-800"
                                    >
                                        {{ $item->chat }}
                                    </blockquote>
                                    <div class="flex flex-row items-center gap-1">
                                        <x-icon-check-check class="group-even:ml-auto" />
                                        Sent
                                    </div>
                                </fieldset>
                            </li>
                        @endforeach
                    </ul>

                    <form wire:submit="send" class="bg-neutral-100 p-5">
                        <fieldset class="flex items-stretch overflow-hidden rounded-md shadow-text-input">
                            <label class="min-h-full flex-1">
                                <input
                                    wire:model="chat"
                                    class="min-h-full w-full appearance-none border-0 bg-white"
                                    placeholder="Ketik pesan ..."
                                />
                            </label>

                            <button class="grid place-items-center bg-blue-ui p-3">
                                <x-icon-send class="text-white" />
                            </button>
                        </fieldset>
                    </form>
                @else
                    <div class="h-full w-full bg-gray-200 shadow-text-input"></div>
                @endif
            </article>
        </div>
    </article>
</section>
