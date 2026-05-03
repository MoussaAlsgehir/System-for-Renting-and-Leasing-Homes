<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApartmentUpdateRequest extends FormRequest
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
                 'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'bedrooms' => 'sometimes|integer|min:0',
            'bathrooms' => 'sometimes|integer|min:0',
            'area' => 'sometimes|numeric|min:0',
            'payment_information'=>'sometimes',
            //address table
            'city'=> 'sometimes|string|max:255' ,
            'latitude'=>'sometimes',
            'longitude'=>'sometimes',

            // apartment images table
            'images.*' => 'sometimes|image|mimes:jpg,jpeg,png|max:4048',




            'address_id' => 'exists:addresses,id',
            'owner_id' => 'exists:users,id',


        ];
    }
}
