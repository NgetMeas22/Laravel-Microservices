<?php

namespace App\Domains\Auth\Controllers\V1;

use App\Domains\Auth\Models\User;
use App\Domains\Auth\Requests\V1\RegisterRequest;
use App\Domains\Auth\Services\AuthService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

   private $authService;

   public function __construct(AuthService $authSerive)
   {
      $this->authService = $authSerive;
   }

    public function register(Request $request){

       $result = $this->authService->register($request->all(),$request);

       /*
         $result = $this->authService->register($request->all(),$request);

         $request->all() = assign all reqeust from client  [name,emai,role,...]
         $reqest = assign all request from client 


       */

       return response()->json([
        'message' => 'User created successfully',
        'data' => $result,
       ],201);

       /*
         response client :
         "message" : "User created successfully",
         "data" : {
           "name" : "Pot Phument"
           ......
         }
       */
    }
}