<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
class StoreBookingRequest extends FormRequest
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
            'apartment_id' => 'required|int|exists:apartments,id',
            'start_date' => 'required|date|after_or_equal:today|date_format:Y-m-d',
            'end_date' => 'required|date|after:start_date|date_format:Y-m-d'
        ];
    }
}
