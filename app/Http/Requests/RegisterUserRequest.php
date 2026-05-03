<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'unique:users,email'
            ],
            'phone' => 'required|string|unique:users,phone|regex:/^09[0-9]{8}$/',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,tenant,rental',

            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'date_of_birth' => 'required|date_format:Y-m-d',
            'profile_picture' => 'required|image|mimes:png,jpg,gif,jpeg|max:2048',
            'national_id_image' => 'required|image|mimes:png,jpg,gif,jpeg|max:2048',

        ];
    }
}
