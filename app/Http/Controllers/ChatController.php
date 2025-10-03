<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendMessageRequest;
use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\ChatParticipant;
use App\Models\DeletedMessage;
use App\Models\User;
use Illuminate\Http\Request;
use function Kreait\Firebase\DynamicLink\filter;
use function PHPUnit\Framework\isEmpty;

class ChatController extends Controller
{
    public function createChat(SendMessageRequest $request)
    {
        $data = $request->validated();
        $senderId = auth()->user()->id;
        $receiverId = $data['receiver_id'];
        $chatId = Chat::create()->id;
        ChatParticipant::insert([
            ['chat_id' => $chatId, 'user_id' => $senderId],
            ['chat_id' => $chatId, 'user_id' => $receiverId]
        ]);
        $messageController = new MessageController();
        $chatRequest = new Request([
            'chat_id' => $chatId,
            'message' => $data['message']
        ]);
        $messageResponse = $messageController->sendMessage($chatRequest);

        return response()->json(
            $messageResponse->original
            , 200);
    }

    public function displayAllChats()
    {
        $userId = auth()->user()->id;
        $chatList = Chat::query()->HasParticipant($userId);
        $chats = null;
        foreach ($chatList as $chat) {
            {
                $item = $this->displayChat($chat);
                $unreadMessageCount = $chat->messages->where('sender_id', '!=', auth()->user()->id)->where('status', 'sent')->count();


                $item['unread_messages'] = $unreadMessageCount;
                if ($item !== null)
                    $chats[] = $item;
            }
        }
        return response()->json($chats
            , 200);
    }

    public function displayChat(?Chat $chat)
    {
        $userId = auth()->user()->id;
        $otherParticipantId = $chat->participants->filter(function ($participant) use ($userId) {
            return $participant->user_id != $userId;
        })->first()['user_id'];
        $otherParticipant= User::query()->where('id', $otherParticipantId)->first();
        $otherParticipantName=$otherParticipant['user_name'];
                $otherParticipantPhoto=$otherParticipant['photo'];

        $lastMessage = $this->lastMessage($chat);
//        return $lastMessage;
        if (is_null($lastMessage))
            $chats = [
                'photo'=>$otherParticipantPhoto,
                'contact id' => $otherParticipantId,
                'contact name' => $otherParticipantName,
                'chat id' => $chat->id,
                'last message id' => null,
                'last message' => null,
                'status' => null,
                'date' => null
            ];
        else
            $chats = [
                'photo'=>$otherParticipantPhoto,
                'contact id' => $otherParticipantId,
                'contact name' => $otherParticipantName,
                'chat id' => $lastMessage['chat_id'],
                'last message id' => $lastMessage['id'],
                'last message' => $lastMessage['message'],
                'status' => $lastMessage['status'],
                'date' => $lastMessage['sent_in_date'],
                'time' => $lastMessage['sent_in_time'],

            ];
        return $chats;

    }

    public function lastMessage($chat)
    {
        $messages = ChatMessage::query()
            ->where('chat_id', $chat->id)
            ->where('status', '!=', 'deleted')
            ->orderBy('created_at', 'desc')
            ->get();
        foreach ($messages as $message) {
            if (!DeletedMessage::query()->where('message_id', '=', $message->id)
                ->where('deleter_id', auth()->user()->id)
                ->orderBy('created_at', 'desc')->exists()) {
                return $message;
            }
        }
        return null;
    }

    public function search(Request $request)

    {
        // todo تحديد الصلاحيات
        $data = $request->validate([
            'name' => 'required|string',
        ]);
        $role=auth()->user()->role_id;
        if($role==2)$acceptedRoleId=3;
        else if($role==3)$acceptedRoleId=2;
        else return;
//        $complaint=new ComplaintController();
//        $receiversId = $complaint->selectReceiver()->pluck('user_id');
        $users = User::query()->where('user_name', 'like', '%' . $data['name'] . '%')
            ->where('user_name', '!=', auth()->user()->user_name) ->where('role_id',$acceptedRoleId)->get();
//            ->where('role_id',$acceptedRoleId);
//            ->whereIn('id', $receiversId)->get()
//;
        if ($users->isEmpty()) {
            return response()->json([], 200);
        }
        foreach ($users as $user) {
            $chat = Chat::chatOfParticipants(auth()->user()->id, $user->id);
            $isChatExist = $chat->exists();
            if ($isChatExist) {
                $chatInfo = $this->displayChat($chat);
                if (!is_null($chatInfo))
                    $results[] = [
                        'last message info ' => [
                            'chat id' => $chatInfo['chat id'],
                            'last message id' => $chatInfo['last message id'],
                            'last message' => $chatInfo['last message'],
                            'status' => $chatInfo['status'],
                            'date' => $chatInfo['date']
                        ],
                        'contact info' => [
                            'contact id' => $chatInfo['contact id'],
                            'contact name' => $chatInfo['contact name'],]];
                else {
                    $results[] = [
                        'last message info ' => [
                            'chat id' => $chat->id,
                            'last message id' => null,
                            'last message' => null,
                            'status' => null,
                            'date' => null
                        ],
                        'contact info' => [
                            'contact id' => $user->id,
                            'contact name' => $user->user_name,]];
                }
            } else {
                $results[] = [
                    'last message info ' => null,
                    'contact info' => [
                        'contact id' => $user->id,
                        'contact name' => $user->user_name]];
            }
        }
        return response()->json($results, 200);
    }

}
