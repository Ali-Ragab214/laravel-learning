<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        //unique:users means that the email must be unique in the users table مهم جدا
        //confirmed means that there must be a field with the same name followed by _confirmation and it must match the value of the original field
        return [
           'name' => 'required|string|min:3|max:50|regex:/^[A-Za-z]{2,}(?: [A-Za-z]{2,})+$/',
            'email'=>'required | email | unique:users',
            'password'=>'required | string | min:6| confirmed',
        ];
    }
}
