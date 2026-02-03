<?php 

namespace App\Domains\Auth\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;
class RegisterRequest extends FormRequest {

    public function authorize()
    {
        return true;
    }

    public function rules() : array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
        ];
    }

    public function messages()
    {
        
    }
}