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
        
    }

    public function messages()
    {
        
    }
}