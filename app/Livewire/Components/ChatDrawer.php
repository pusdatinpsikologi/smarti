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
    public $isNotified = false;

    public function boot()
    {
        $this->chatServices = new ChatServices();
    }

    public function mount()
    {
        $this->all_messages = $this->chatServices->getChatMessages();
    }

    #[On('echo:chat,ChatDelivered')]
    public function notifyChatDeliveredForAdmin($event)
    {
        $this->chatServices->updateChatStatus($event['id']);
        $this->all_messages = $this->chatServices->getChatMessages();
    }

    #[On('echo:chat,NewChat')]
    public function notifyNewChatToAdmin($event)
    {
        $updated_chat_status = $this->chatServices->updateChatStatus($event['id']);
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
