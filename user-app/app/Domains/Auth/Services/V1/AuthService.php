<?php 
namespace App\Domains\Auth\Services\V1;

use App\Domains\Auth\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService {

    public function register(array $data){

        /*
         Validate the incoming request data
         array $data =>
                [
                    "name"     => "Pot Phument",
                    "email"    => "potphument@example.com",
                    "password" => "12345678",
                    "role"     =>  "admin",
                ]

            associative array

        */

        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];
        $user->password = Hash::make($data['password']); //123 => ewrsdr434ese

        $user->save();

        return [
            "user" => $user,
            "parady" => [
                "address" => "BTB"
            ]
        ];

        /*
          return $user = [
              "id"       => $user->id,
              "name"     => $user->name,
              "email"    => $user->email,
              "role"     => $user->role,
              "created_at" => $user->created_at,
              "updated_at" => $user->updated_at,
          ];
        */

    }

}