<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceCategoryRequest;
use App\Models\News;
use App\Models\ViewLog;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        
        $params = $this->getPaginationParams($request);
        
        $query = News::query();
        
        if($request->hightLight){
            $query->orderBy('view', 'desc');
        }

        if($request->category_id){
            $query->where('category_id', $request->category_id);
        }

        $total = $query->count();

        $data = $query->with('category')->offset($params['offset'])->limit($params['limit'])->get();
        
        return $this->formatResponse($this->formatPaginatedResponse(
            $data, 
            $total, 
            $params['page'], 
            $params['limit']
        ));
    }

    public function store(ServiceCategoryRequest $request)
    {
        $news = News::create($request->validated());
        
        return $this->formatResponse($news, 'News created successfully', 201);
    }

    public function show($id)
    {
        $news = News::findOrFail($id);

        return $this->formatResponse($news);
    }

    public function update(ServiceCategoryRequest $request, $id)
    {
        $news = News::findOrFail($id);

        $news->update($request->validated());

        return $this->formatResponse($news, 'News updated successfully');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);

        $news->delete();

        return $this->formatResponse(null, 'News deleted successfully', 204);
    }

    public function increaseView($id)
    {
        $request = request();
        $user    = $request->user();

        $news = News::findOrFail($id);

        // Nếu có user login thì lấy id, còn không thì để null
        $userId = $user ? $user->id : null;
        $ip     = $request->ip();
        $ua     = substr($request->userAgent(), 0, 255);

        $query = ViewLog::where('resource_type', 'news')
            ->where('resource_id', $id)
            ->where('ip_address', $ip)
            ->where('user_agent', $ua);

        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->whereNull('user_id');
        }

        $check = $query->first();

        if ($check) {
            if ($check->view_at < now()->subMinutes(10)) {
                $check->update(['view_at' => now()]);
                $news->increment('view');

                return $this->formatResponse($news, 'News view increased successfully');
            } else {
                return $this->formatResponse(null, 'You can view this news after 10 minutes', 400);
            }
        } else {
            $news->increment('view');

            ViewLog::create([
                'user_id'       => $userId,
                'ip_address'    => $ip,
                'user_agent'    => $ua,
                'resource_type' => 'news',
                'resource_id'   => $id,
                'view_at'       => now(),
            ]);

            return $this->formatResponse($news, 'News view increased successfully');
        }
    }
}
