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
            return [
                'ok' => false,
                'status' => 401,
                'error' => 'Unauthorized',
                'message' => 'Invalid email or password',
            ];
        }

        //associative arry ["ok" => false]

        $user = Auth::user();

        if($user->status !== "active"){
            return [
                'ok' => false,
                'status' => 403,
                'error' => 'Account suspended',
                'message' => 'Your account has been suspended',
            ];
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
            'ok' => true,
            'user' => $user,
            "token" => $token,
            "expires_in" => 3600 * 24,
        ];

    }

    public function validateToken(string $token){

        if (!$token) {
            return [
                'ok' => false,
                'status' => 400,
                'error' => 'Token not provided',
            ];
        }

        $userToken = UserToken::where('token', $token)
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$userToken) {
            return [
                'ok' => false,
                'status' => 401,
                'error' => 'Token invalid or expired',
            ];
        }

        $user = JWTAuth::setToken($token)->authenticate();

        if (!$user || $user->status !== 'active') {
            return [
                'ok' => false,
                'status' => 401,
                'error' => 'User not found or inactive',
            ];
        }

        return [
            'ok' => true,
            'user' => $user,
        ];
    }

    public function me(){
        return JWTAuth::parseToken()->authenticate();
    }

    public function refresh(){

        $token = JWTAuth::refresh(JWTAuth::getToken());

        return [
            "token" => $token,
            "token_type" => "bearer",
            "expires_in" => 3600 * 24,
        ];
    }


    public function logout(string $token){
        UserToken::where('token',$token)
        ->update([
            'revoked_at' => now()
        ]);

        JWTAuth::invalidate($token);
    }

}