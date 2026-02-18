<?php 

namespace App\Domains\Auth\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest {

    public function authorize()
    {
        return true;
    }

    public function rules(){
        return [
            "email" => "required|email",
            "password" => "required|string"
        ];
    }

    public function messages()
    {
        return [];
    }
}