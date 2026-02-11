<?php 

namespace App\Domains\Auth\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest {

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            "name"     => "required|string|min:2|max:20",
            "email"    => "required|string|email",
            "password" => "required|string|min:4|max:250",
            "role"     => "required|in:admin,user",
        ];
    }

    public function messages()
    {
        return [
           
        ];
    }
}