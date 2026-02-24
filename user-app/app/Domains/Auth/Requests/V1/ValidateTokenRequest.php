<?php 

namespace App\Domains\Auth\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class ValidateTokenRequest extends FormRequest {

    public function authorize()
    {
        return true;
    }

    public function rules(){
        return [
            'token' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            
        ];
    }
}