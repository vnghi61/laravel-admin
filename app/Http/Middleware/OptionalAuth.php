<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class OptionalAuth
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->bearerToken()) {
            try {
               $check = auth('sanctum')->check();
               if($check){
                auth('sanctum')->user();               
               }
            } catch (\Throwable $e) {
                return response()->json([
                    'message' => 'Token không hợp lệ hoặc đã hết hạn',
                ], 401);
            }
        }

        return $next($request);
    }
}

