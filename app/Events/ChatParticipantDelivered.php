<?php

namespace App\Events;

use App\Models\ConversationParticipantTest;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatParticipantDelivered implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $chat;

    /**
     * Create a new event instance.
     */
    public function __construct(?ConversationParticipantTest $conversation = null)
    {
        $this->chat = $conversation->load(['sender', 'receiver']);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn()
    {
        return new Channel('chat-participant');
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->chat->id,
            'message' => $this->chat->message,
            'status' => $this->chat->status,
            'user' => [
                'app_id' => $this->chat->sender->app_id,
                'id' => $this->chat->sender->id,
                'name' => $this->chat->sender->name,
            ]
        ];
    }
}
