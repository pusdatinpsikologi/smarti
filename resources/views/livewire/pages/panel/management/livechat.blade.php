<?php

use App\Services\UserPermissionsService;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use App\Events\ChatDelivered;
use App\Events\ChatParticipantDelivered;
use App\Events\ChatRead;
use App\Events\ChatParticipantRead;
use App\Services\ChatServices;
use App\Services\UserService;
use App\Services\ChatParticipantServices;
use App\Events\NewChat;
use App\Events\NewChatParticipant;
use Livewire\Attributes\On;

new #[Layout('layouts.app')] class extends Component {
    private $chatServices;
    private $userServices;
    private $chatParticipantServices;
    private $userPermissionsService;

    public $participant_chats = [];

    public $messages = '';
    public $all_messages = [];
    public $all_messages_received = [];
    public $all_messages_sended = [];
    public $selected_participant = null;

    public $sender_id = null;
    public $chat_id = null;

    public string $admin_id;

    public function boot(UserPermissionsService $userPermissionsService)
    {
        $this->userPermissionsService = $userPermissionsService;
        $this->chatServices = new ChatServices();
        $this->chatParticipantServices = new ChatParticipantServices();
        $this->userServices = new UserService();
    }

    public function mount()
    {
        $this->participant_chats = $this->chatServices->getAllParticipantChats();
        $this->admin_id = $this->userServices->getUserAppId();
    }

    public function selectParticipant(string $participant_id, string $participant_name, string $participant_type)
    {
        $this->selected_participant = (object) [
            'id' => $participant_id,
            'name' => $participant_name,
            'type' => $participant_type,
        ];

        $this->participant_chats = $this->chatServices->getAllParticipantChats();

        if ($this->selected_participant->type === 'guest') {
            $this->all_messages = $this->chatParticipantServices->getChatMessagesFromParticipant($participant_id);
            $this->chatParticipantServices->readAllChatMessagesFromParticipant();

            if ($this->chat_id !== null) {
                $this->chatParticipantServices->updateChatStatusFromDeliveredToReadByChatId($this->chat_id);
            }
        }

        if ($this->selected_participant->type !== 'guest') {
            $this->all_messages = $this->chatServices->getChatMessagesFromParticipant($participant_id);
            $this->chatServices->readAllChatMessagesFromParticipant($participant_id);

            if ($this->chat_id !== null) {
                $this->chatServices->updateChatStatusFromDeliveredToReadByChatId(
                    $this->chat_id,
                    $this->selected_participant->id,
                );
            }
        }
    }

    #[On('echo:chat,NewChat')]
    public function chatFromAdminToParticipant($event)
    {
        $updated_chat_status = $this->chatServices->updateChatStatusFromSentToDelivered($event['id']);
        broadcast(new ChatDelivered($updated_chat_status));
    }

    #[On('echo:chat-participant,NewChatParticipant')]
    public function chatFromAdminToParticipantGuest($event)
    {
        $updated_chat_status = $this->chatParticipantServices->updateChatStatusFromSentToDelivered($event['id']);
        broadcast(new ChatParticipantDelivered($updated_chat_status));
    }

    #[On('echo:chat,ChatDelivered')]
    public function chatDeliveredFromAdminToParticipant($event)
    {
        $this->sender_id = $event['user']['app_id'];
        $this->chat_id = $event['id'];

        $this->participant_chats = $this->chatServices->getAllParticipantChats();

        if ($this->selected_participant !== null) {
            $this->all_messages = $this->chatServices->getChatMessagesFromParticipant($this->selected_participant->id);
            $this->participant_chats = $this->chatServices->getAllParticipantChats();

            $this->chatServices->readAllChatMessagesFromParticipant($this->selected_participant->id);
            $this->chatServices->updateChatStatusFromDeliveredToReadByChatId($event['id'], $event['user']['app_id']);
        }

        if ($this->selected_participant === null) {
            $this->all_messages = $this->chatServices->getAllParticipantChats();
        }
    }

    #[On('echo:chat-participant,ChatParticipantDelivered')]
    public function chatDeliveredFromAdminToParticipantGuest($event)
    {
        $this->sender_id = $event['user']['app_id'];
        $this->chat_id = $event['id'];

        $this->participant_chats = $this->chatServices->getAllParticipantChats();

        if ($this->selected_participant !== null) {
            $this->all_messages = $this->chatParticipantServices->getChatMessagesFromParticipant(
                $this->selected_participant->id,
            );
            $this->participant_chats = $this->chatServices->getAllParticipantChats();

            $this->chatParticipantServices->readAllChatMessagesFromParticipant();
            $this->chatParticipantServices->updateChatStatusFromDeliveredToReadByChatId($event['id']);
        }

        if ($this->selected_participant === null) {
            $this->all_messages = $this->chatServices->getAllParticipantChats();
        }
    }

    #[On('echo:chat,ChatRead')]
    public function chatReadFromAdminToParticipantGuest($event)
    {
        $this->participant_chats = $this->chatServices->getAllParticipantChats();

        if ($this->selected_participant !== null) {
            $this->all_messages = $this->chatServices->getChatMessagesFromParticipant($this->selected_participant->id);
            $this->participant_chats = $this->chatServices->getAllParticipantChats();
        }

        if ($this->selected_participant === null) {
            $this->all_messages = $this->chatServices->getAllParticipantChats();
        }
    }

    #[On('echo:chat-participant,ChatParticipantRead')]
    public function chatReadFromAdminToParticipant($event)
    {
        $this->participant_chats = $this->chatServices->getAllParticipantChats();

        if ($this->selected_participant !== null) {
            $this->all_messages = $this->chatParticipantServices->getChatMessagesFromParticipant(
                $this->selected_participant->id,
            );
            $this->participant_chats = $this->chatServices->getAllParticipantChats();
        }

        if ($this->selected_participant === null) {
            $this->all_messages = $this->chatServices->getAllParticipantChats();
        }
    }

    public function sendChat()
    {
        if ($this->selected_participant->type === 'guest') {
            $new_chat = $this->chatParticipantServices->storeChatAsAdmin(
                $this->messages,
                'sent',
                $this->selected_participant->id,
            );

            broadcast(new NewChatParticipant($new_chat))->toOthers();
            $this->all_messages = $this->chatParticipantServices->getChatMessagesFromParticipant(
                $this->selected_participant->id,
            );
        } else {
            $new_chat = $this->chatServices->storeChatAsAdmin($this->messages, 'sent', $this->selected_participant->id);
            broadcast(new NewChat($new_chat))->toOthers();
            $this->all_messages = $this->chatServices->getChatMessagesFromParticipant($this->selected_participant->id);
        }

        $this->messages = '';
    }
}; ?>

<section class="flex max-h-screen min-h-screen flex-col items-center overflow-hidden p-8">
    <h2 class="w-full font-quicksand text-3xl font-bold">Live Chat</h2>

    <article class="mt-8 grid w-full flex-1 grid-cols-12 gap-8">
        <div class="col-span-5">
            <livewire:components.search
                :classNames="['container' => 'w-full', 'input' => 'w-full']"
                placeholder="{{ __('Cari Tes') }}"
            />
            <div class="h-[620px] overflow-y-auto">
                <ul class="mt-8 flex flex-col gap-y-4">
                    @foreach ($participant_chats as $key => $participant)
                        <label
                            for="{{ $participant->app_id }}"
                            class="transition-300 flex items-center justify-between gap-x-4 rounded-md bg-white p-2.5 font-medium shadow-text-input hover:cursor-pointer hover:bg-blue-100 has-[:checked]:bg-blue-ui has-[:checked]:text-white"
                        >
                            <div class="flex gap-2">
                                <input
                                    id="{{ $participant->app_id }}"
                                    name="user"
                                    type="radio"
                                    class="hidden"
                                    value="{{ $participant->app_id }}"
                                    wire:click="selectParticipant('{{ $participant->app_id }}', '{{ $participant->name }}', '{{ $participant->type }}')"
                                />
                                <x-icon-user-2 />
                                {{ $participant->name }}
                            </div>

                            @if ($participant->total_unread_chat > 0)
                                <div
                                    class="my-auto h-3 w-3 rounded-full bg-medium-red text-center text-xs font-semibold text-white"
                                ></div>
                            @endif
                        </label>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="col-span-7">
            <article class="flex h-full flex-col overflow-hidden rounded-2xl">
                @if ($selected_participant)
                    <hgroup class="flex items-center justify-between bg-dark-blue-ui p-4 text-white">
                        <h6 class="flex items-center gap-x-2 font-bold">
                            <x-icon-user-2 />
                            {{ $selected_participant->name ?? '' }}
                        </h6>
                    </hgroup>

                    <ul
                        class="flex max-h-[calc(100vh-256px)] flex-1 flex-col space-y-5 overflow-y-scroll border-x px-8 py-5"
                    >
                        @if ($this->all_messages->isEmpty())
                            <div class="m-auto text-secondary-gray">Belum ada Pesan</div>
                        @endif

                        @if ($this->all_messages->isNotEmpty())
                            @foreach ($this->all_messages as $item)
                                @php
                                    if ($this->selected_participant->type === 'guest') {
                                        $isAdmin = $item->sender_type === App\Models\User::class;
                                    } else {
                                        $isAdmin = auth()->id() === $item->sender_id;
                                    }
                                @endphp

                                <li class="{{ $isAdmin ? 'flex-row-reverse' : '' }} group flex flex-row gap-4">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-full bg-secondary-gray"
                                    >
                                        <p class="font-semibold text-white">
                                            {{ strtoupper(substr($item->sender_name, 0, 1)) }}
                                        </p>
                                    </div>

                                    <fieldset class="flex-1 flex-col">
                                        <blockquote
                                            class="{{ $isAdmin ? 'bg-bubble-green text-gray-800' : 'bg-white text-secondary-gray' }} h-auto rounded-xl p-3 font-medium"
                                        >
                                            {{ $item->message }}
                                        </blockquote>

                                        @if ($isAdmin)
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

                    <form wire:submit="sendChat" class="bg-neutral-100 p-5">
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
                @else
                    <div class="flex h-full w-full items-center justify-center bg-white shadow-lg">
                        <span class="text-secondary-gray">{{ __('Silahkan pilih pesan dari peserta Tes') }}</span>
                    </div>
                @endif
            </article>
        </div>
    </article>
</section>
