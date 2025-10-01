<?php

namespace App\Http\Requests;

class ServiceCategoryRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|unique:services,slug',        // slug unique
        ];

        // Nếu là update (PUT/PATCH), làm các field optional và xử lý unique rule
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['name'] = 'sometimes|string|max:255';
            $rules['slug'] = 'sometimes|string|unique:services,slug,' . $this->route('id');
        }

        return $rules;
    }
}
