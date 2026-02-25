<?php 

namespace App\Domains\Auth\Controllers\V1;

use App\Domains\Auth\Models\User;
use App\Domains\Auth\Requests\V1\LoginRequest;
use App\Domains\Auth\Requests\V1\RegisterRequest;
use App\Domains\Auth\Requests\V1\ValidateTokenRequest;
use App\Domains\Auth\Resources\V1\UserResource;
use App\Domains\Auth\Services\V1\AuthService;

class AuthController {

    private $authService;
    private $userResource;

    public function __construct(
        AuthService $authService,
        UserResource $userResource,
        
    )
    {
        $this->authService = $authService;
        $this->userResource = $userResource;
    }

    public function register(RegisterRequest $req){


        $result = $this->authService->register($req->validated());
        return response()->json([
            "message" => "User Register successfully",
            "data"    => [
                "user" => $this->userResource->toArray($result['user']),
            ],
        ],201);
    }

    public function login(LoginRequest $req){

        $result = $this->authService->login($req->validated());

        //false => !false = true
        if (!$result['ok']) {
            return response()->json([
                'error' => $result['error'],
                'message' => $result['message'],
            ], $result['status']);
        }
        
        return response()->json([
            "message" => "Login Success",
            "data" => [
                "user" => $this->userResource->toArray($result['user']),
                "token_type" => "bearer",
                "expires_in" => $result['expires_in'],
                "token" => $result['token']
            ]
           
        ]);
    }

    public function validateToken(ValidateTokenRequest $req){

        $token = $req->input('token') ?? $req->bearerToken();

        $result = $this->authService->validateToken($token);

        if (!$result['ok']) {
            return response()->json([
                'valid' => false,
                'error' => $result['error'],
            ], $result['status']);
        }

        return response()->json([
            'valid' => true,
            'user' => new UserResource($result['user']),
        ]);
        
    }

    public function refresh(){
        $result = $this->authService->refresh();

        return response()->json([
            "token" => $result['token'],
            "token_type" => $result['token_type'],
            "expires_in" => $result['expires_in']
        ]);
    }

    public function me(){
        $user = $this->authService->me();

        return response()->json([
            "user" => $this->userResource->toArray($x)
        ]);
    }

    public function logout(ValidateTokenRequest $req){
        $token = $req->bearerToken();

        $this->authService->logout($token);

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }

}