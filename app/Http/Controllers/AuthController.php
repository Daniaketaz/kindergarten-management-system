<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            /** @var \App\Models\MyUserModel $user **/
            $user = Auth::user();
            $success['token'] = $user->createToken('token')->accessToken;
            $success['name'] = $user->name;
            $success['id']=$user->id;

            return response()->json($success, 'user login successfully');
        } else {
            return response()->json('please check your Auth ');
        }
    }


    public function logout()
    { //This is not a problem token()

        $user = Auth::user()->token();
        $user->revoke();
        return 'logged out';
    }
    public function register(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'user_name' => 'required',
                'role_id'=> 'required',

            ]
        );
        if ($validator->fails()) {
            return response()->json([' validate error'=> $validator->errors()]);
        }
        $input = $request->all();

        $user = User::create($input);
        $success['rememberToken'] = $user->createToken('token')->accessToken;
        $success['name'] = $user->name;
        //$user = new User;

        return response()->json($success, 200);
    }
}
