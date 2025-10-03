<?php

namespace App\Http\Controllers;

use App\Events\NewMessageSent;
use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\ChatParticipant;
use App\Models\DeletedMessage;
use App\Models\MessageNotification;
use App\Models\User;
use App\Traits\NotificationTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    use NotificationTrait;
    public function sendMessage(Request $request)
    {
        $data = $request->validate([
            'chat_id' => 'required | exists:chats,id',
            'message' => 'required | string'
        ]);
        $senderId = auth()->user()->id;
        $senderName=auth()->user()->user_name;
        $chatId = $data['chat_id'];
        $sentInDate = Carbon::now('Asia/Damascus')->format('Y-m-d');
        $sentInTime = Carbon::now('Asia/Damascus')->format('H:i');
        $chatMessage = ChatMessage::create([
            'chat_id' => $chatId,
            'sender_id' => $senderId,
            'message' => $data['message'],
            'sent_in_date' => $sentInDate,
            'sent_in_time' => $sentInTime
        ]);
        broadcast(new NewMessageSent($chatMessage))->toOthers();
      $receiverId=  ChatParticipant::query()->where('chat_id',$chatId)->where('user_id','!=',$senderId)->first()['user_id'];
        $receiverName=User::query()->find($receiverId)->user_name;
        $this->sendNotificationToGroup([$receiverId]," $senderName تم استلام رسالة جديدة من ",$chatMessage);
        return response()->json($chatMessage, 200);
    }
    public function displayMessages(Request $request)
    {
        $data = $request->validate([
            'chat_id' => 'required | integer'
        ]);
        $undeletedMessages = null;

        try {
            $chatId = $data['chat_id'];
            $chat = Chat::query()->find($chatId);
            if (!$chat) {
                return response()->json($undeletedMessages, 200);
            }
            $messages = $chat->messages;
            foreach ($messages as $message) {
                $isDeletedByUser = DeletedMessage::query()
                    ->where('message_id', $message->id)
                    ->where('deleter_id', auth()->user()->id)
                    ->exists();
                if (($message->status != 'deleted') && !$isDeletedByUser)
                    $undeletedMessages[] = $message;
            }
            return response()->json($undeletedMessages, 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve messages . ',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function isRead(Request $request)
    {
        $chatId = $request['chat_id'];
        $ids = ChatMessage::query()->where('chat_id', $chatId)->where('status', 'sent')->pluck('id');
        foreach ($ids as $id) {
            $chatMessage = ChatMessage::query()->find($id);
            if (auth()->user()->id != $chatMessage->sender_id) {
                $chatMessage->status = 'read';
                $chatMessage->save();
            }
        }
        return response()->json([
            true,
        ], 200);

    }
    public function deleteChats(Request $request)
    {
        $validated = $request->validate(['chat_ids' => 'required | array']);

        $ids = $validated['chat_ids'];
        foreach ($ids as $id) {
            $chat = Chat::query()->find($id);
            if ($chat->participants->contains('user_id', auth()->user()->id)) {
                foreach ($chat->messages as $message) {
                    $chatMessagesIds[] = $message->id;
                }
                $idsRequest = new Request(['message_ids' => $chatMessagesIds]);
                $this->deleteMessagesForMe($idsRequest);
            } else
                return "You do not have permission to delete chats that you did not a participant ";

        }

        return response()->json([
            'success' => true,
        ], 200);

    }

    public function deleteMessagesForMe(Request $request)
    {
        $data = $request->validate(['message_ids' => 'required | array']);
        $ids = $data['message_ids'];
        foreach ($ids as $id) {
            $chatId = ChatMessage::query()->where('id', $id)->first()['chat_id'];
            if (Chat::find($chatId)->participants->contains('user_id', auth()->user()->id)) {
                DeletedMessage::query()->create(['message_id' => $id, 'deleter_id' => auth()->user()->id]);
            } else {
                echo "You do not have permission to delete messages that you did not send.";
            }
        }
    }

    public function deleteMessages(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required | array',
        ]);
        $messages = "messages have been deleted.";
        $ids = $validated['ids'];
        foreach ($ids as $id) {

            $chatMessage = ChatMessage::query()->find($id);
            if (auth()->user()->id == $chatMessage->sender_id) {
                $chatMessage->status = 'deleted';
                $chatMessage->save();
            } else {
                $messages = "You do not have permission to delete messages that you did not send.";
            }
        }
        return response()->json($messages, 200);

    }

}
