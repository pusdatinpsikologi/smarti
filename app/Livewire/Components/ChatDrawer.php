<?php

namespace App\Livewire\Components;

use App\Events\ChatDelivered;
use App\Events\NewChat;
use Livewire\Component;
use Livewire\Attributes\On;
use App\Services\ChatServices;

class ChatDrawer extends Component
{
    private $chatServices;

    public $messages;
    public $all_messages;
    public $all_unread_messages;
    public $isOpenDrawer = false;

    public function boot()
    {
        $this->chatServices = new ChatServices();
    }

    public function mount()
    {
        $this->all_messages = $this->chatServices->getChatMessages();
        $this->all_unread_messages = $this->chatServices->getAllUnreadChatMessagesFromAdmin();
    }

    public function openDrawer()
    {
        $this->isOpenDrawer = true;
        $this->chatServices->readAllChatMessagesParticipant();
        $this->all_unread_messages = $this->chatServices->getAllUnreadChatMessagesFromAdmin();
    }

    #[On('echo:chat,ChatDelivered')]
    public function chatDeliveredFromParticipantToAdmin($event)
    {
        $this->chatServices->updateChatStatus($event['id']);
        $this->all_messages = $this->chatServices->getChatMessages();

        if ($this->isOpenDrawer === false) {
            $this->all_unread_messages = $this->chatServices->getAllUnreadChatMessagesFromAdmin();
        }
    }

    #[On('echo:chat,NewChat')]
    public function chatFromParticipantToAdmin($event)
    {
        $updated_chat_status = $this->chatServices->updateChatStatus($event['id']);
        broadcast(new ChatDelivered($updated_chat_status));

        if ($this->isOpenDrawer === true) {
            $this->chatServices->readAllChatMessagesParticipant();
        }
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
