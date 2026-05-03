<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApartmentStoreRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'bedrooms' => 'required|integer|min:0',
            'bathrooms' => 'required|integer|min:0',
            'area' => 'required|numeric|min:0',
            'payment_information'=>'required',
            //address table
            'city'=> 'required|string|max:255' ,
            'latitude'=>'required',
            'longitude'=>'required',

            // apartment images table
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4048',




            'address_id' => 'exists:addresses,id',
            'owner_id' => 'exists:users,id',

        ];
    }
}
