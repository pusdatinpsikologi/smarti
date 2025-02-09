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
        $administrator = User::whereHas('roles', function ($query) {
            $query->where('name', 'Super Admin');
        })->first();

        $new_chat = ConversationParticipantTest::query()->create([
            'message' => $message,
            'status' => $status,
        ]);

        $new_chat->sender()->associate($participant_id);
        $new_chat->receiver()->associate($administrator->id);
        $new_chat->save();

        return $new_chat;
    }

    public function storeChatAsAdmin(string $message, string $status, $participant_id = null)
    {
        $administrator_id = Auth::user()->id;

        $new_chat = ConversationParticipantTest::query()->create([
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
        $selected_chat = ConversationParticipantTest::query()
            ->where('id', $chat_id)
            ->first();

        $selected_chat->status = 'delivered';
        $selected_chat->save();
        return $selected_chat;
    }

    public function updateChatStatusFromDeliveredToReadByChatId($chat_id, $sender_id)
    {
        $selected_chat = ConversationParticipantTest::query()
            ->where('id', $chat_id)
            ->where('sender_id', $sender_id)
            ->first();


        if ($selected_chat !== null) {
            $selected_chat->status = 'read';
            $selected_chat->save();

            broadcast(new ChatParticipantRead($selected_chat));
            return $selected_chat;
        }
    }

    public function getAllUnreadChatMessagesFromAdmin($participant_id)
    {
        $chats = ConversationParticipantTest::with('receiver')
            ->where('read_at', null)
            ->where('receiver_id', $participant_id)->count();

        return $chats;
    }

    public function readAllChatMessagesParticipant($participant_id)
    {
        $chats = ConversationParticipantTest::with('receiver')
            ->where('read_at', null)
            ->where('receiver_id', $participant_id);

        $chats->update(['read_at' => now()]);

        return $chats;
    }

    public function readAllChatMessagesFromParticipant(string $sender_id)
    {
        $chats = ConversationParticipantTest::with('sender')
            ->where('read_at', null)
            ->where('sender_id', $sender_id);

        $chats->update(['read_at' => now()]);

        return $chats;
    }


    public function getChatMessages($participant_id)
    {
        $participant_app_id = ParticipantTest::where('id', $participant_id)->first()->app_id;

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
                'sender_app_id' => $chat->sender->app_id,
                'receiver_id' => $chat->receiver->id,
                'receiver_app_id' => $chat->receiver->app_id,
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
        $participant_app_id = ParticipantTest::where('id', $user_id)->first()->app_id;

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
                'sender_app_id' => $chat->sender->app_id,
                'receiver_id' => $chat->receiver->id,
                'receiver_app_id' => $chat->receiver->app_id,
                'sender_name' => $chat->sender->name,
                'message' => $chat->message,
                'status' => $chat->status,
                'created_at' => $chat->created_at,
            ];
        });

        return $mapped_chats;
    }
}
