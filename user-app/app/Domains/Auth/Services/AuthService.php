<?php 

namespace App\Domains\Auth\Services;

use App\Domains\Auth\Models\User;
use App\Domains\Auth\Requests\V1\RegisterRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;

class AuthService {


    public function register(array $data,Request $request){

        $validator = Validator::make($request->all(),RegisterRequest::rules());

        if($validator->fails()){
            return response()->json([
                "errors" => $validator->errors()
            ],422);
        }

        /*

           if validator errors :
           "errors" : {
              "name" : "name is required",
              "email" : "email is required"
           }

        */

        /*
         array $data =
         [
            "name" => "Pot Phument",
            "email" => "phumentceo"
         ]

          $data["name"]
         
        */

       

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return $user;

        /*
          return => [
            "name" => "Pot Phument"
            ....
          ]
        */
    }

}