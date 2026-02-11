<?php 

namespace App\Domains\Auth\Controllers\V1;

use App\Domains\Auth\Models\User;
use App\Domains\Auth\Requests\V1\RegisterRequest;
use App\Domains\Auth\Resources\V1\UserResource;
use App\Domains\Auth\Services\V1\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController {

    private $authService;
    private $userResource;
    private $registerRequest;

    public function __construct(
        AuthService $authService,
        UserResource $userResource,
        RegisterRequest $registerRequest
    )
    {
        $this->authService = $authService;
        $this->userResource = $userResource;
        $this->registerRequest = $registerRequest;
    }
   

    public function register(){

        // $validator = Validator::make($request->all(),[
        //     "name"     => "required|string|min:2|max:20",
        //     "email"    => "required|string|email",
        //     "password" => "required|string|min:4|max:250",
        //     "role"     => "required|in:admin,user",
        // ]);

        // if($validator->fails()){
        //     return response()->json([
        //         "message" => "Validator Errors",
        //         "errors"  => $validator->errors()
        //     ],422);
        // }

        // $user = new User();
        // $user->name = $request->name;
        // $user->email = $request->email;
        // $user->role = $request->role;
        // $user->password = Hash::make($request->password); //123 => ewrsdr434ese

        // $user->save();

        $result = $this->authService->register($this->registerRequest->validated());

        /*
            $request->validate() =>
            [
                "name"     => "Pot Phument",
                "email"    => "potphument@example.com",
                "password" => "12345678",
                "role"     =>  "admin",
            ]

            $result = [
                "id"       => $result->id,
                "name"     => $result->name,
                "email"    => $result->email,
                "role"     => $result->role,
                "created_at" => $result->created_at,
                "updated_at" => $result->updated_at,
            ];
        */


        return response()->json([
            "message" => "User Register successfully",
            "data"    => [
                "user" => $this->userResource->toArray($result['user']),
                "parady" => $result['parady']
            ],
        ],201);
    }

}