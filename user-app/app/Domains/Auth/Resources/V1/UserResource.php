<?php 

namespace App\Domains\Auth\Resources\V1;

use Illuminate\Http\JsonResponse;

class UserResource extends JsonResponse {
    
    public function toArray($request){
        return [
            'id' => $request->id,
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status,
            'created_at' => $request->created_at,
        ];
    }
}