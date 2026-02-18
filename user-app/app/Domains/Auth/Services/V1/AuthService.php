<?php 
namespace App\Domains\Auth\Services\V1;

use App\Domains\Auth\Models\User;
use App\Domains\Auth\Models\UserToken;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService {

    public function register(array $data){
        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];
        $user->password = Hash::make($data['password']);

        $user->save();

        return [
            "user" => $user,
        ];
    }

    public function login(array $data){
        $token = JWTAuth::attempt([
            "email" => $data['email'],
            "password" => $data['password']
        ]);

        if(!$token){
            return response()->json([
                "message" => "Email or Password invalid"
            ],401);
        }

        $user = Auth::user();

        if($user->status !== "active"){
            return response()->json([
                'message' => 'Your account has been suspended',
            ],403);
        }

        //Update last login 
        // $user->last_login_at = now();
        // $user->update();

        $user->update([
            "last_login_at" => now()
        ]);

        //Create User Token
        // $user_token = new UserToken;
        UserToken::create([
            'user_id' => $user->id,
            'token' => $token,
            'expires_at' => now()->addHours(24), 
        ]);


        return [
            'user' => $user,
            "token" => $token,
            "expires_in" => 3600 * 24,
        ];

    }

}