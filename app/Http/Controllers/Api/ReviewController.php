<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $params = $this->getPaginationParams($request);
        
        $total = Review::count();
        $data = Review::with(['user'])
            ->offset($params['offset'])
            ->limit($params['limit']);

        if($request->service_id){
            $data->where('service_id', $request->service_id);
        }

        if($request->news_id){
            $data->where('news_id', $request->news_id);
        }

        $data = $data->get();
        
        return $this->formatResponse($this->formatPaginatedResponse(
            $data, 
            $total, 
            $params['page'], 
            $params['limit']
        ));
    }
    public function store(ReviewRequest $request)
    {
        $review = Review::create([
            'rating'  => $request->rating,
            'comment' => $request->comment,
            'user_id'        => $request->user()->id,
            'service_id'        => $request->service_id,
            'news_id'        => $request->news_id,
        ]);  
        
        return $this->formatResponse($review, 'Review created successfully', 201);
    }

    public function update(ReviewRequest $request, $id)
    {
        $news = Review::findOrFail($id);

        $news->update($request->validated());

        return $this->formatResponse($news, 'Review updated successfully');
    }

    public function destroy($id)
    {
        $news = Review::findOrFail($id);

        $news->delete();

        return $this->formatResponse(null, 'Review deleted successfully', 200);
    }
}
