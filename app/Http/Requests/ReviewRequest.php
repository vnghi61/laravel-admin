<?php

namespace App\Http\Requests;

class ReviewRequest extends ApiRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $request = request();

        $rules = [
            'rating' => 'required|min:1|max:5',
            'comment' => 'required|string',
        ];

        if($request->service_id && $request->news_id){
            $rules['news_id'] = 'required|exists:news,id';
            $rules['service_id'] = 'required|exists:services,id';
        }

        return $rules;
    }
}
