<?php

namespace App\Livewire\Components;

use App\Events\ChatParticipantDelivered;
use App\Events\NewChatParticipant;
use App\Services\ChatParticipantServices;
use Livewire\Attributes\On;
use Livewire\Component;

class ChatDrawerParticipant extends Component
{
    private $chatServices;

    public $messages;
    public $all_messages;
    public $all_unread_messages;
    public $isOpenDrawer = false;
    public $chat_id = null;
    public $sender_id = null;

    public $participant_id;

    public function boot()
    {
        $this->chatServices = new ChatParticipantServices();
    }

    public function mount()
    {
        $this->all_messages = $this->chatServices->getChatMessages($this->participant_id);
        $this->all_unread_messages = $this->chatServices->getAllUnreadChatMessagesFromAdmin($this->participant_id);
    }

    public function openDrawer()
    {
        $this->isOpenDrawer = true;
        $this->chatServices->readAllChatMessagesParticipant($this->participant_id);
        $this->all_unread_messages = $this->chatServices->getAllUnreadChatMessagesFromAdmin($this->participant_id);

        if ($this->chat_id !== null) {
            $this->chatServices->updateChatStatusFromDeliveredToReadByChatId($this->chat_id, $this->sender_id);
        }
    }

    #[On('echo:chat-participant,ChatParticipantDelivered')]
    public function chatDeliveredFromParticipantToAdmin($event)
    {
        $this->sender_id = $event['user']['id'];
        $this->chat_id = $event['id'];
        $this->all_messages = $this->chatServices->getChatMessages($this->participant_id);

        if ($this->isOpenDrawer === false) {
            $this->all_unread_messages = $this->chatServices->getAllUnreadChatMessagesFromAdmin($this->participant_id);
        }

        if ($this->isOpenDrawer === true) {
            $this->chatServices->readAllChatMessagesParticipant($this->participant_id);
            $this->chatServices->updateChatStatusFromDeliveredToReadByChatId($event['id'], $event['user']['id']);
        }
    }

    #[On('echo:chat-participant,ChatParticipantRead')]
    public function chatReadFromParticipantToAdmin()
    {
        $this->all_messages = $this->chatServices->getChatMessages($this->participant_id);
    }

    #[On('echo:chat-participant,NewChatParticipant')]
    public function chatFromParticipantToAdmin($event)
    {
        $updated_chat_status = $this->chatServices->updateChatStatusFromSentToDelivered($event['id']);
        broadcast(new ChatParticipantDelivered($updated_chat_status));
    }

    public function sendChatToAdmin()
    {
        $new_chat = $this->chatServices->storeChatAsParticipant($this->participant_id, $this->messages, 'sent');
        broadcast(new NewChatParticipant($new_chat))->toOthers();
        $this->messages = '';
        $this->all_messages = $this->chatServices->getChatMessages($this->participant_id);
    }

    public function render()
    {
        return view('livewire.components.chat-drawer-participant');
    }
}
