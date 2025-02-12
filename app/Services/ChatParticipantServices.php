<?php

namespace App\Services;

use App\Events\ChatParticipantRead;
use App\Models\ConversationParticipantTest;
use App\Models\ParticipantTest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ChatParticipantServices
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}

    public function storeChatAsParticipant($participant_id, string $message, string $status)
    {
        $participant = ParticipantTest::whereCuid($participant_id)->first();

        $administrator = User::whereHas('roles', function ($query) {
            $query->where('name', 'Super Admin');
        })->first();


        $new_chat = ConversationParticipantTest::query()->create([
            'message' => $message,
            'status' => $status,
        ]);

        $new_chat->sender()->associate($participant);
        $new_chat->receiver()->associate($administrator);
        $new_chat->save();

        return $new_chat;
    }

    public function storeChatAsAdmin(string $message, string $status, $participant_id = null)
    {
        $administrator = Auth::user();

        $participant = ParticipantTest::whereCuid($participant_id)->first();

        $new_chat = ConversationParticipantTest::query()->create([
            'message' => $message,
            'status' => $status,
        ]);

        $new_chat->sender()->associate($administrator);
        $new_chat->receiver()->associate($participant);
        $new_chat->save();

        return $new_chat;
    }

    public function updateChatStatusFromSentToDelivered($chat_id)
    {
        $selected_chat = ConversationParticipantTest::query()
            ->where('id', $chat_id)
            ->first();

        if ($selected_chat !== null) {
            $selected_chat->status = 'delivered';
            $selected_chat->save();
            return $selected_chat;
        }
    }

    public function updateChatStatusFromDeliveredToReadByChatId($chat_id)
    {
        $selected_chat = ConversationParticipantTest::query()
            ->where(function ($query) use ($chat_id) {
                $query->where('id', $chat_id)
                    ->where('sender_type', ParticipantTest::class)
                    ->orWhere('sender_type', User::class);
            })
            ->orWhere(function ($query) use ($chat_id) {
                $query->where('id', $chat_id)
                    ->where('receiver_type', User::class)
                    ->orWhere('receiver_type', ParticipantTest::class);
            })->latest()->first();

        if ($selected_chat !== null) {
            $selected_chat->status = 'read';
            $selected_chat->save();

            broadcast(new ChatParticipantRead($selected_chat));
            return $selected_chat;
        }
    }

    public function getAllUnreadChatMessagesFromAdmin()
    {
        $chats = ConversationParticipantTest::with('receiver')
            ->where('read_at', null)
            ->where('receiver_type', ParticipantTest::class)->count();

        return $chats;
    }

    public function readAllChatMessagesParticipant()
    {
        $chats = ConversationParticipantTest::with('receiver')
            ->where('read_at', null)
            ->where('receiver_type', ParticipantTest::class);

        $chats->update(['read_at' => now()]);

        return $chats;
    }

    public function readAllChatMessagesFromParticipant()
    {
        $chats = ConversationParticipantTest::with('sender')
            ->where('read_at', null)
            ->where('sender_type', ParticipantTest::class);

        $chats->update(['read_at' => now()]);

        return $chats;
    }

    public function getChatMessages($participant_app_id)
    {
        $chats = ConversationParticipantTest::with(['sender', 'receiver'])
            ->whereHas('sender', function ($query) use ($participant_app_id) {
                $query->where('app_id', $participant_app_id);
            })
            ->orWhereHas('receiver', function ($query) use ($participant_app_id) {
                $query->where('app_id', $participant_app_id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $mapped_chats = $chats->map(function ($chat) {
            return (object)[
                'id' => $chat->id,
                'sender_id' => $chat->sender->id,
                'sender_type' => $chat->sender_type,
                'receiver_id' => $chat->receiver->id,
                'receiver_type' => $chat->receiver_type,
                'sender_name' => $chat->sender->name,
                'message' => $chat->message,
                'status' => $chat->status,
                'created_at' => $chat->created_at,
            ];
        });

        return $mapped_chats;
    }

    public function getChatMessagesFromParticipant(string $participant_app_id)
    {
        $chats = ConversationParticipantTest::with(['sender', 'receiver'])
            ->whereHas('sender', function ($query) use ($participant_app_id) {
                $query->where('app_id', $participant_app_id);
            })
            ->orWhereHas('receiver', function ($query) use ($participant_app_id) {
                $query->where('app_id', $participant_app_id);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        $mapped_chats = $chats->map(function ($chat) {
            return (object)[
                'id' => $chat->id,
                'sender_id' => $chat->sender->id,
                'sender_type' => $chat->sender_type,
                'receiver_id' => $chat->receiver->id,
                'receiver_type' => $chat->receiver_type,
                'sender_name' => $chat->sender->name,
                'message' => $chat->message,
                'status' => $chat->status,
                'created_at' => $chat->created_at,
            ];
        });

        return $mapped_chats;
    }
}
