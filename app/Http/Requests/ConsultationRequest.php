<?php

namespace App\Http\Requests;

class ConsultationRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|string|email|max:255', 
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:1000',
        ];

        return $rules;
    }
}
