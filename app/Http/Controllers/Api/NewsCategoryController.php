<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class NewsCategoryController extends Controller
{
    public function index(Request $request)
    {
        $params = $this->getPaginationParams($request);
        
        $query = NewsCategory::query();
        
        $query->where('active', 1);
        
        $total = $query->count();
        
        $data = $query->offset($params['offset'])->limit($params['limit'])->get();

        return $this->formatResponse($this->formatPaginatedResponse(
            $data, 
            $total, 
            $params['page'], 
            $params['limit']
        ));
    }

    public function store(ServiceRequest $request)
    {
        $promotion = NewsCategory::create($request->validated());
        
        return $this->formatResponse($promotion, 'News Category created successfully', 201);
    }

    public function show($id)
    {
        $promotion = NewsCategory::findOrFail($id);

        return $this->formatResponse($promotion);
    }

    public function update(ServiceRequest $request, $id)
    {
        $promotion = NewsCategory::findOrFail($id);

        $promotion->update($request->validated());

        return $this->formatResponse($promotion, 'News Category updated successfully');
    }

    public function destroy($id)
    {
        $promotion = NewsCategory::findOrFail($id);

        $promotion->delete();

        return $this->formatResponse(null, 'News Category deleted successfully', 204);
    }
}
