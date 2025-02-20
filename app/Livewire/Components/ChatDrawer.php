<?php

namespace App\Livewire\Components;

use App\Events\ChatDelivered;
use App\Events\NewChat;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Services\ChatServices;
use App\Services\UserPermissionsService;

class ChatDrawer extends Component
{
    private $chatServices;
    private $userPermissionService;

    public $messages;
    public $all_messages;
    public $all_unread_messages;
    public $isOpenDrawer = false;
    public $chat_id = null;
    public $sender_id = null;
    public $psychologyRoles;


    public function boot()
    {
        $this->chatServices = new ChatServices();
        $this->userPermissionService = new UserPermissionsService();
    }

    public function mount()
    {
        $this->isOpenDrawer = false;
        $this->all_messages = $this->chatServices->getChatMessages();
        $this->all_unread_messages = $this->chatServices->getAllUnreadChatMessagesFromAdmin();
        $this->psychologyRoles = $this->userPermissionService->checkUserRole(['Super Admin', 'Admin', 'Staff']);
    }

    public function openDrawer()
    {
        $this->isOpenDrawer = true;
        $this->chatServices->readAllChatMessagesParticipant();
        $this->all_unread_messages = $this->chatServices->getAllUnreadChatMessagesFromAdmin();

        if ($this->chat_id !== null) {
            $this->chatServices->updateChatStatusFromDeliveredToReadByChatId($this->chat_id, $this->sender_id);
        }
    }

    #[On('echo:chat,ChatDelivered')]
    public function chatDeliveredFromParticipantToAdmin($event)
    {
        $this->sender_id = $event['user']['app_id'];
        $this->chat_id = $event['id'];
        $this->all_messages = $this->chatServices->getChatMessages();

        if ($this->isOpenDrawer === false) {
            $this->all_unread_messages = $this->chatServices->getAllUnreadChatMessagesFromAdmin();
        }

        if ($this->isOpenDrawer === true) {
            $this->chatServices->readAllChatMessagesParticipant();
            $this->chatServices->updateChatStatusFromDeliveredToReadByChatId($event['id'], $event['user']['app_id']);
        }
    }

    #[On('echo:chat,ChatRead')]
    public function chatReadFromParticipantToAdmin()
    {
        $this->all_messages = $this->chatServices->getChatMessages();
    }

    #[On('echo:chat,NewChat')]
    public function chatFromParticipantToAdmin($event)
    {
        $updated_chat_status = $this->chatServices->updateChatStatusFromSentToDelivered($event['id']);
        broadcast(new ChatDelivered($updated_chat_status));
    }

    public function sendChatToAdmin()
    {
        $new_chat = $this->chatServices->storeChatAsParticipant($this->messages, 'sent');
        broadcast(new NewChat($new_chat))->toOthers();
        $this->messages = '';
        $this->all_messages = $this->chatServices->getChatMessages();
    }

    public function render()
    {
        return view('livewire.components.chat-drawer');
    }
}
