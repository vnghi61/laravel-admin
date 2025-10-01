<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $params = $this->getPaginationParams($request);
        
        $total = Favorite::count();
        $data = Favorite::with(['service.category'])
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

    public function store(Request $request)
    {
        $favorite = Favorite::create([
            'user_id' => $request->user()->id,
            'service_id' => $request->service_id,
        ]);     

        return $this->formatResponse($favorite, 'ServFavoriteice created successfully', 201);
    }

    public function show($id)
    {
        $favorite = Favorite::findOrFail($id);

        return $this->formatResponse($favorite);
    }

    public function update(Request $request, $id)
    {
        $favorite = Favorite::findOrFail($id);

        $favorite->update($request->validated());

        return $this->formatResponse($favorite, 'Favorite updated successfully');
    }

    public function destroy($id)
    {
        $favorite = Favorite::findOrFail($id);

        $favorite->delete();

        return $this->formatResponse(null, 'Favorite deleted successfully', 204);
    }

}
