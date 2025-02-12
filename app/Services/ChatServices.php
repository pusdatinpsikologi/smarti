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
        $user = Auth::user();
        $administrator = User::whereHas('roles', function ($query) {
            $query->where('name', 'Super Admin');
        })->first();

        $new_chat = Conversation::query()->create([
            'message' => $message,
            'status' => $status,
            'sender_app_id' => $user->app_id,
            'receiver_app_id' => $administrator->app_id
        ]);

        $new_chat->sender()->associate($user->id);
        $new_chat->receiver()->associate($administrator->id);
        $new_chat->save();

        return $new_chat;
    }

    public function storeChatAsAdmin(string $message, string $status, $participant_id = null)
    {
        $administrator = Auth::user();

        $user = User::whereCuid($participant_id)->first();

        $new_chat = Conversation::query()->create([
            'message' => $message,
            'status' => $status,
            'sender_app_id' => $administrator->app_id,
            'receiver_app_id' => $user->app_id,
        ]);

        $new_chat->sender()->associate($administrator->id);
        $new_chat->receiver()->associate($user->id);
        $new_chat->save();

        return $new_chat;
    }

    public function updateChatStatusFromSentToDelivered($chat_id)
    {
        $selected_chat = Conversation::query()
            ->where('id', $chat_id)
            ->first();

        if ($selected_chat !== null) {
            $selected_chat->status = 'delivered';
            $selected_chat->save();
            return $selected_chat;
        }
    }

    public function updateChatStatusFromDeliveredToReadByChatId($chat_id, $sender_id)
    {
        $selected_chat = Conversation::query()
            ->where('id', $chat_id)
            ->where('sender_app_id', $sender_id)
            ->latest()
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
        $user_id = Auth::user()->app_id;
        $chats = Conversation::with('receiver')
            ->where('read_at', null)
            ->where('receiver_app_id', $user_id)->count();

        return $chats;
    }

    public function readAllChatMessagesParticipant()
    {
        $user_id = Auth::user()->app_id;
        $chats = Conversation::with('receiver')
            ->where('read_at', null)
            ->where('receiver_app_id', $user_id);

        $chats->update(['read_at' => now()]);

        return $chats;
    }

    public function readAllChatMessagesFromParticipant(string $sender_id)
    {
        $chats = Conversation::with('sender')
            ->where('read_at', null)
            ->where('sender_app_id', $sender_id);

        $chats->update(['read_at' => now()]);

        return $chats;
    }


    public function getChatMessages()
    {
        $user_id = Auth::user()->app_id;

        $chats  = Conversation::with(['sender', 'receiver'])
            ->whereHas('sender', function ($query) use ($user_id) {
                $query->where('app_id', $user_id);
            })
            ->orWhereHas('receiver', function ($query) use ($user_id) {
                $query->where('app_id', $user_id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $mapped_chats = $chats->map(function ($chat) {
            return (object)[
                'id' => $chat->id,
                'sender_id' => $chat->sender->id,
                'sender_app_id' => $chat->sender_app_id,
                'receiver_id' => $chat->receiver->id,
                'receiver_app_id' => $chat->receiver_app_id,
                'sender_name' => $chat->sender->name,
                'message' => $chat->message,
                'status' => $chat->status,
                'created_at' => $chat->created_at,
            ];
        });

        return $mapped_chats;
    }

    public function getChatMessagesFromParticipant(string $user_app_id)
    {
        $administrator = Auth::user();

        $chats  = Conversation::with(['sender', 'receiver'])
            ->where('receiver_app_id', $administrator->app_id)
            ->whereHas('sender', function ($query) use ($user_app_id) {
                $query->where('app_id', $user_app_id);
            })
            ->orWhereHas('receiver', function ($query) use ($user_app_id) {
                $query->where('app_id', $user_app_id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $mapped_chats = $chats->map(function ($chat) {
            return (object)[
                'id' => $chat->id,
                'sender_id' => $chat->sender->id,
                'sender_app_id' => $chat->sender_app_id,
                'receiver_id' => $chat->receiver->id,
                'receiver_app_id' => $chat->receiver_app_id,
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
        $administrator = Auth::user();

        $participant_chats = User::with(['sentMessages', 'receivedMessages', 'sentParticipantMessages', 'receivedParticipantMessages'])
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['B2C', 'B2B User', 'B2B Admin', 'Practitioner']);
            })
            ->where(function ($query) use ($administrator) {
                $query
                    ->whereHas('sentMessages', function ($query) use ($administrator) {
                        $query->where('receiver_id', $administrator->id);
                    })
                    ->orWhereHas('receivedMessages', function ($query) use ($administrator) {
                        $query->where('receiver_id', $administrator->id);
                    });
            })
            ->get();

        $guest_chats = ParticipantTest::with(['sentParticipantMessages', 'receivedParticipantMessages'])
            ->where(function ($query) {
                $query
                    ->whereHas('sentParticipantMessages')
                    ->orWhereHas('receivedParticipantMessages');
            })
            ->get();


        $participant_chat_merge = collect($participant_chats)->merge($guest_chats);

        $all_participant_chats_mapped = $participant_chat_merge->map(function ($participant) {
            $unread_chat = $participant->sentParticipantMessages->filter(function ($chat) {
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
