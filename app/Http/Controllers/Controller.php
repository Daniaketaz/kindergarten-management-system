<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function getUserId()
    {
        return auth()->user()->id;
    }

    public function setToken(Request $request)
    {
        $token = $request->input('fcm_token');
        $id = $request->input('user_id');
        User::query()->where('id', $id)->update([
            'fcm_token' => $token
        ]);
    }

    public function getNotifications(): array
    {
        $notifications = Notification::query()->get();
        $userNotification = [];
        foreach ($notifications as $notification) {
            if ($notification->receiver_id == auth()->user()->id) {
                if (strpos($notification->title, "تم استلام رسالة جديدة من") !== false) {
                    $notification->body = ChatMessage::query()->find($notification->body)['message'];
                }
                $userNotification[] = $notification;
            }
        }
        return $userNotification;
    }
    public function login()
    {
        $credentials = request()->validate([
            'user_name' => ['required'],
            'password' => ['required'],
        ]);

        if (!auth()->attempt($credentials)) {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid Credentials'
            ]);
        }
        $token = auth()->user()->createToken('auth_token')->accessToken;
        $role_id = auth()->user()->role_id;
        return response()->json([
            'status' => 1,
            'message' => 'User Logged In Successfully',
            'role id' => $role_id,
            'access_token' => $token
        ]);
    }


    public function logout()
    {
        $user = request()->user();
        $token = $user->token();
        $token->revoke();

        return response()->json([
            'status' => 1,
            'message' => 'User Logged Out Successfully']);

    }

}
