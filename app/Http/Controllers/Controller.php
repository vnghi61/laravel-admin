<?php

namespace App\Http\Controllers;

abstract class Controller
{
    protected function getPaginationParams($request)
    {
        $limit = min($request->get('limit', 10), 100); // Max 100
        $page = max($request->get('page', 1), 1); // Min 1
        
        return [
            'limit' => $limit,
            'page' => $page,
            'offset' => ($page - 1) * $limit
        ];
    }

    protected function formatPaginatedResponse($data, $total, $page, $limit)
    {
        return [
            'data' => $data,
            'pagination' => [
                'total' => $total,
                'current_page' => $page,
                'per_page' => $limit,
                'total_pages' => ceil($total / $limit),
                'count' => count($data)
            ]
        ];  
    }

    protected function paginateModel($model, $request)
    {
        $params = $this->getPaginationParams($request);
        
        $total = $model::count();
        $data = $model::offset($params['offset'])
            ->limit($params['limit'])
            ->get();
        
        return $this->formatPaginatedResponse(
            $data, 
            $total, 
            $params['page'], 
            $params['limit']
        );
    }

    protected function formatResponse($data, $message = 'Success', $status = 200)
    {
        $response = [
            'success' => true,
            'message' => $message
        ];
        
        if (isset($data['data']) && isset($data['pagination'])) {
            $response['data'] = $data['data'];
            $response['pagination'] = $data['pagination'];
        } else {
            $response['data'] = $data;
        }
        
        return response()->json($response, $status);
    }

    protected function formatErrorResponse($message = 'Error', $status = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $status);
    }
}
