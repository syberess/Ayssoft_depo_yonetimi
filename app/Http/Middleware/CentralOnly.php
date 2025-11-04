<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class CentralOnly
{
    /**
     * Sadece "central" tipindeki depolar erişebilir.
     */
    public function handle(Request $request, Closure $next)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (!$user || $user->type !== 'central') {
                return response()->json([
                    'error' => 'Bu işlem sadece merkez depo tarafından yapılabilir.'
                ], 403);
            }

            return $next($request);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Yetkilendirme hatası: ' . $e->getMessage()
            ], 401);
        }
    }
}
