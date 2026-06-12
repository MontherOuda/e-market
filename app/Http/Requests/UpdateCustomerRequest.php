<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $id = $this->route('customer');
        
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', "unique:users,email,{$id}"],
            'phone' => ['nullable'],
            'image' => ['nullable', 'image', 'max:1048576', 'dimensions:min_width=100,min_height=100'],
            'image_pos_x' => ['nullable', 'integer', 'between:0,100'],
            'image_pos_y' => ['nullable', 'integer', 'between:0,100'],
        ];
    }
}
