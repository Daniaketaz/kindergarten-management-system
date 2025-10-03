<?php

namespace App\Traits;

use App\Models\ComplaintNotification;
use App\Models\MessageNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

trait NotificationTrait
{
    protected $notification;
    protected $user;
//    public Messaging $messaging;
//    public function __construct(Messaging $messaging)
//    {
//        $this->messaging = $messaging;
//    }
//    public function __construct(Messaging $messaging)
//    {
//        $this->messaging = $messaging;
//        $this->user = User::query();
//
//    }

//    public function setToken(Request $request)
//    {
//        $token = $request->input('fcm_token');
//        $id = $request->input('user_id');
//        $this->user->where('id', $id)->update([
//            'fcm_token' => $token
//        ]);
//    }

    public function sendNotification(Request $request)
    {

        ///todo
        $SERVER_API_KEY = 'AAAA2IKLs3k:APA91bG9MmSj4KUTn8B8BZPq9IzVQ128pakAbvp_GGIBlKaMMO4YgYfHUbw3ie-fbfdUscgm4ZpcZ0NOpe1xD3dUa_DK8cADjjrfXG1qhw6dmpb-TS7Z9HiJVPkXGRpdxquldplZ6lDT';
        $userId = $request->input('user_id');
        $title = $request['title'];
        $body = $request['body'];
        $token =User::query()->find($userId)->first()['fcm_token'];
//        $token ='dwc3RkpDRmuuyLhHVCq8-D:APA91bEH1AG4GnHRKPJr4qdQT1O3GrPgZ0onhQ6rTmpodY7xwlPpmTQvGkcGjxBvq8wsr1nSuOKXgJIbLWwgdZSMX0omu1282vn7q3kDCFG2ndR0PQpJ8QtGxWsGxOuyaq4M9owMNw40';
//        $token = 'c0WTZ6dPTmOh-U_4BYKTaH:APA91bHaUoZqOVFvyuc2EQ7pj_twB522-MaH1ckrgm5CtD857JAqdLdFLxN9kxXDiNv3f5RfYA4xRH88yQkVSMLyACMFcZKY4tawlxCv6JXEtGQ67xAKccH9xT38vQgYo-CRtvuUrAjR';
        $data = [
            "registration_ids" => [
                $token
            ],
            "notification" => [
                "title" => $title,
                "body" => $body,
                "sound" => "default" // required for sound on ios
            ],
        ];
        $dataString = json_encode($data);
        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
        curl_exec($ch);
    }
    public function sendNotificationToGroup($userIds, $title, $body)
    {
        $SERVER_API_KEY = 'AAAA2IKLs3k:APA91bG9MmSj4KUTn8B8BZPq9IzVQ128pakAbvp_GGIBlKaMMO4YgYfHUbw3ie-fbfdUscgm4ZpcZ0NOpe1xD3dUa_DK8cADjjrfXG1qhw6dmpb-TS7Z9HiJVPkXGRpdxquldplZ6lDT';
        $tokens = [];
        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if ($user && !empty($user->fcm_token)) {
                $tokens[] = $user->fcm_token;
            }
        }
        if (empty($tokens)) {
            return 'No valid tokens found';
        }
        $data = [
            "registration_ids" => $tokens,
            "notification" => [
                "title" => $title,
                "body" => $body,
                "sound" => "default", // required for sound on iOS
            ],
        ];
        $dataString = json_encode($data);
        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
        $response = curl_exec($ch);
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            return 'Curl error: ' . $error;
        }
        curl_close($ch);
        return $response;
    }

    public function getAllNotifications()
    {
        // Fetching notifications from the message notifications table
        $messageNotifications = MessageNotification::select('id', 'date', 'content')
            ->get()
            ->map(function ($item) {
                $item->type = 'message';
                return $item;
            });

        // Fetching notifications from the complaint notifications table
        $complaintNotifications = ComplaintNotification::select('id', 'date', 'content')
            ->get()
            ->map(function ($item) {
                $item->type = 'complaint';
                return $item;
            });

        // Fetching notifications from another notifications table
        $otherNotifications = OtherNotification::select('id', 'date', 'content')
            ->get()
            ->map(function ($item) {
                $item->type = 'other';
                return $item;
            });

        // Merging all notifications and sorting them by date
        $allNotifications = $messageNotifications->merge($complaintNotifications)
            ->merge($otherNotifications)
            ->sortByDesc('date')
            ->values()
            ->all();

        return $allNotifications;
    }
}
