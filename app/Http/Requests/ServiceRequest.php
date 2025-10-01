<?php

namespace App\Http\Requests;

class ServiceRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'category_id' => 'exists:service_categories,id', // category có thể null
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:services,slug',        // slug unique
            'image' => 'nullable|string',                            // có thể null
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'active' => 'required|boolean',
        ];

        // Nếu là update (PUT/PATCH), làm các field optional và xử lý unique rule
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['name'] = 'sometimes|string|max:255';
            $rules['slug'] = 'sometimes|string|unique:services,slug,' . $this->route('id');
            $rules['image'] = 'sometimes|string';
            $rules['description'] = 'sometimes|string';
            $rules['price'] = 'sometimes|numeric|min:0';
            $rules['active'] = 'sometimes|boolean';
            $rules['category_id'] = 'sometimes|exists:service_categories,id';
        }

        return $rules;
    }
}
