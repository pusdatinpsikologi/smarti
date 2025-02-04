<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ChatServices
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function storeChatAsParticipant(string $message, string $status)
    {
        $user_id = Auth::user()->id;
        $administrator = User::whereHas('roles', function ($query) {
            $query->where('name', 'Super Admin');
        })->first();

        $new_chat = Conversation::query()->create([
            'message' => $message,
            'status' => $status,
        ]);

        $new_chat->sender()->associate($user_id);
        $new_chat->receiver()->associate($administrator->id);
        $new_chat->save();

        return $new_chat;
    }

    public function storeChatAsAdmin(string $message, string $status, $participant_id = null)
    {
        $administrator_id = Auth::user()->id;

        $new_chat = Conversation::query()->create([
            'message' => $message,
            'status' => $status,
        ]);

        $new_chat->sender()->associate($administrator_id);
        $new_chat->receiver()->associate(6);
        $new_chat->save();

        return $new_chat;
    }

    public function updateChatStatus($chat_id)
    {
        $selected_chat = Conversation::with(['sender', 'receiver'])->where('id', $chat_id)->first();
        $selected_chat->status = 'delivered';
        $selected_chat->save();
        return $selected_chat;
    }

    public function getChatMessages()
    {
        $user_id = Auth::user()->id;
        $chats = Conversation::with(['sender', 'receiver'])
            ->where('sender_id', $user_id)
            ->orWhere('receiver_id', $user_id)
            ->get();

        $mapped_chats = $chats->map(function ($chat) {
            return (object)[
                'id' => $chat->id,
                'sender_id' => $chat->sender->id,
                'receiver_id' => $chat->receiver->id,
                'sender_name' => $chat->sender->name,
                'message' => $chat->message,
                'status' => $chat->status,
                'created_at' => $chat->created_at,
            ];
        });
        return $mapped_chats;
    }

    public function getChatMessagesFromParticipant(int $user_id)
    {
        $chats = Conversation::with(['sender', 'receiver'])
            ->where('sender_id', $user_id)
            ->orWhere('receiver_id', $user_id)
            ->get();

        $mapped_chats = $chats->map(function ($chat) {
            return (object)[
                'id' => $chat->id,
                'sender_id' => $chat->sender->id,
                'receiver_id' => $chat->receiver->id,
                'sender_name' => $chat->sender->name,
                'message' => $chat->message,
                'status' => $chat->status,
                'created_at' => $chat->created_at,
            ];
        });

        return $mapped_chats;
    }

    public function getAllParticipantChats()
    {
        $participant_chats = User::with(['sentMessages', 'receivedMessages'])
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['B2C', 'B2B User']);
            })->whereHas('sentMessages', function ($query) {
                $query->whereNotNull('id');
            })
            ->whereHas('receivedMessages', function ($query) {
                $query->whereNotNull('id');
            })
            ->get();

        $participant_chats_mapped = $participant_chats->map(function ($participant) {
            return (object)[
                'app_id' => $participant->app_id,
                'id' => $participant->id,
                'name' => $participant->name,
            ];
        })->all();


        return $participant_chats_mapped;
    }
}
