<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConsultationRequest;
use App\Models\Consultation;

class ConsultationController extends Controller
{
    public function store(ConsultationRequest $request)
    {
        $promotion = Consultation::create($request->validated());

        return $this->formatResponse($promotion, 'Consultation created successfully', 201);
    }
}
