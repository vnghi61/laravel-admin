<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceCategoryRequest;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceCategoryController extends Controller
{
    public function index(Request $request)
    {
        return $this->formatResponse($this->paginateModel(ServiceCategory::class, $request));
    }

    public function store(ServiceCategoryRequest $request)
    {
        $promotion = ServiceCategory::create($request->validated());
        
        return $this->formatResponse($promotion, 'Service Category created successfully', 201);
    }

    public function show($id)
    {
        $promotion = ServiceCategory::findOrFail($id);

        return $this->formatResponse($promotion);
    }

    public function update(ServiceCategoryRequest $request, $id)
    {
        $promotion = ServiceCategory::findOrFail($id);

        $promotion->update($request->validated());

        return $this->formatResponse($promotion, 'Service Category updated successfully');
    }

    public function destroy($id)
    {
        $promotion = ServiceCategory::findOrFail($id);

        $promotion->delete();

        return $this->formatResponse(null, 'Service Category deleted successfully', 204);
    }
}
