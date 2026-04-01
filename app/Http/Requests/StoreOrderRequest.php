<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
              return true;
        //    return auth()->user()->is_admin; => Only allow admin users to create orders

    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_name' => 'required|string|max:100 | min:4',
            'total_price' => 'required|numeric|min:0|max:999999.99',
            'status' => 'required|string|in:pending,completed,cancelled',

        ];
    }
}
