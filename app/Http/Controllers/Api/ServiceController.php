<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Models\Favorite;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $params = $this->getPaginationParams($request);
        
        $query = Service::query();
        
        if($request->search){
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        if($request->category_id){
            $query->where('category_id',$request->category_id);
        }

        if($request->has('sort')){
            $sort = $request->sort;
            if($sort == 'price-low'){
                $query->orderBy('price', 'asc');
            }
            else if($sort == 'price-high'){
                $query->orderBy('price', 'desc');
            }
            else if($sort == 'oldest'){
                $query->orderBy('created_at', 'asc');
            }
            else if($sort == 'newest'){
                $query->orderBy('created_at', 'desc');
            }
            else if($sort == 'hightLight'){
                $query->orderByRating();
            }
        }
        else{
            $query->orderBy('name', 'asc');
        }

        $query->where('active', 1);
        
        $total = $query->count();

        $data = $query->with('category')
            ->offset($params['offset'])
            ->limit($params['limit'])
            ->get();
        
        return $this->formatResponse($this->formatPaginatedResponse(
            $data, 
            $total, 
            $params['page'], 
            $params['limit']
        ));
    }

    public function store(ServiceRequest $request)
    {
        $service = Service::create($request->validated());
        
        return $this->formatResponse($service, 'Service created successfully', 201);
    }

    public function show($id)
    {
        $service = Service::with('category')->findOrFail($id);

        $user = auth('sanctum')->user();

        $favoriteId = null;

        if ($user) {
            $favorite = Favorite::where('user_id', $user->id)
                ->where('service_id', $id)
                ->first();

            if ($favorite) {
                $favoriteId = $favorite->id;
            }
        }

        $service->is_favorite = $favoriteId ? true : false;
        $service->favorite_id = $favoriteId;

        return $this->formatResponse($service);
    }


    public function update(ServiceRequest $request, $id)
    {
        $service = Service::findOrFail($id);

        $service->update($request->validated());

        return $this->formatResponse($service, 'Service updated successfully');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        $service->delete();

        return $this->formatResponse(null, 'Service deleted successfully', 204);
    }
}
