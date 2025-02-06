<?php

namespace App\Services;

use App\Events\ChatRead;
use App\Models\Conversation;
use App\Models\ParticipantTest;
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
        $new_chat->receiver()->associate($participant_id);
        $new_chat->save();

        return $new_chat;
    }

    public function updateChatStatusFromSentToDelivered($chat_id)
    {
        $selected_chat = Conversation::query()
            ->where('id', $chat_id)
            ->first();

        $selected_chat->status = 'delivered';
        $selected_chat->save();
        return $selected_chat;
    }

    public function updateChatStatusFromDeliveredToReadByChatId($chat_id, $sender_id)
    {
        $selected_chat = Conversation::query()
            ->where('id', $chat_id)
            ->where('sender_id', $sender_id)
            ->first();


        if ($selected_chat !== null) {
            $selected_chat->status = 'read';
            $selected_chat->save();

            broadcast(new ChatRead($selected_chat));
            return $selected_chat;
        }
    }

    public function getAllUnreadChatMessagesFromAdmin()
    {
        $user_id = Auth::user()->id;
        $chats = Conversation::with('receiver')
            ->where('read_at', null)
            ->where('receiver_id', $user_id)->count();

        return $chats;
    }

    public function readAllChatMessagesParticipant()
    {
        $user_id = Auth::user()->id;
        $chats = Conversation::with('receiver')
            ->where('read_at', null)
            ->where('receiver_id', $user_id);

        $chats->update(['read_at' => now()]);

        return $chats;
    }

    public function readAllChatMessagesFromParticipant(string $sender_id)
    {
        $chats = Conversation::with('sender')
            ->where('read_at', null)
            ->where('sender_id', $sender_id);

        $chats->update(['read_at' => now()]);

        return $chats;
    }


    public function getChatMessages()
    {
        $user_id = Auth::user()->id;
        $chats = Conversation::with(['sender', 'receiver'])
            ->where('sender_id', $user_id)
            ->orWhere('receiver_id', $user_id)
            ->orderBy('created_at', 'asc')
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
            ->orderBy('created_at', 'asc')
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
            })
            ->where(function ($query) {
                $query
                    ->whereHas('sentMessages')
                    ->orWhereHas('receivedMessages');
            })
            ->get();

        $guest_chats = ParticipantTest::with(['sentMessages', 'receivedMessages'])
            ->where(function ($query) {
                $query
                    ->whereHas('sentMessages')
                    ->orWhereHas('receivedMessages');
            })
            ->get();

        $participant_chat_merge = collect($participant_chats)->merge($guest_chats);

        $all_participant_chats_mapped = $participant_chat_merge->map(function ($participant) {
            $unread_chat = $participant->sentMessages->filter(function ($chat) {
                return $chat->read_at === null;
            })->count();

            $participant_type = '';
            if (isset($participant->type)) {
                $participant_type = $participant->type;
            } else {
                $participant_type = 'guest';
            }

            return (object)[
                'app_id' => $participant->app_id,
                'id' => $participant->id,
                'name' => $participant->name,
                'total_unread_chat' => $unread_chat,
                'type' => $participant_type,
            ];
        })->all();

        return $all_participant_chats_mapped;
    }
}
