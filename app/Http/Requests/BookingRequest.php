<?php

namespace App\Http\Requests;

class BookingRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|string|email|max:255',        // slug unique
            'customer_phone' => 'required|string|max:20',                         // có thể null
            'booking_date' => 'required|date',
            'booking_time' => 'required',
        ];

        return $rules;
    }
}
