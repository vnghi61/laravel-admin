<?php

namespace App\Http\Requests;

class PromotionRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'image' => 'required|string',
            'name' => 'required|string',
            'code' => 'required|string|unique:promotions,code',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'type' => 'required|in:percentage,fixed',
            'minimum_order' => 'numeric|min:0',
            'max_amount' => 'numeric|min:0',
            'value' => 'numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'total_quantity' => 'numeric|min:0',
            'total_quantity_per_user' => 'numeric|min:0',
        ];

        // For update, make fields optional and handle unique rule
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['image'] = 'string';
            $rules['name'] = 'string';
            $rules['code'] = 'string|unique:promotions,code,' . $this->route('id');
            $rules['status'] = 'in:active,inactive';
            $rules['type'] = 'in:percentage,fixed';
            $rules['start_date'] = 'date';
            $rules['end_date'] = 'date|after_or_equal:start_date';
        }

        return $rules;
    }
}