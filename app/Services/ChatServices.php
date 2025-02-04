<?php

namespace App\Services;

use App\Models\Conversation;
use Illuminate\Support\Facades\Auth;

class ChatServices
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function storeChat(string $message, string $status)
    {
        $user_id = Auth::user()->id;

        $new_chat = Conversation::query()->create([
            'message' => $message,
            'status' => $status,
        ]);

        $new_chat->sender()->associate($user_id);
        $new_chat->receiver()->associate(1);
        $new_chat->save();

        return $new_chat;
    }

    public function updateChatStatus($chat_id)
    {
        $selected_chat = Conversation::query()->where('id', $chat_id)->first();
        $selected_chat->status = 'delivered';
        $selected_chat->save();
        return $selected_chat;
    }

    public function getChatMessages()
    {
        $user_id = Auth::user()->id;
        $chats = Conversation::with(['sender', 'receiver'])->where('sender_id', $user_id)->get();
        return $chats;
    }
}
