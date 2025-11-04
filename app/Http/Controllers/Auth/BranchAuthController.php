<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Branch;

class BranchAuthController extends Controller
{
    /**
     * Depo (branch) girişi → token üretir
     */
    public function login(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
        ]);

        $branch = Branch::where('name', $request->name)->first();

        if (!$branch || !Hash::check($request->password, $branch->password)) {
            return response()->json(['error' => 'Geçersiz kullanıcı bilgileri'], 401);
        }

        $token = JWTAuth::fromUser($branch);

        return response()->json([
            'message' => 'Login başarılı',
            'token' => $token,
            'branch' => [
                'id' => $branch->id,
                'name' => $branch->name,
                'type' => $branch->type,
                'location' => $branch->location,
            ]
        ], 200);
    }

    /**
     * Login olmuş depoyu (branch) getirir
     */
    public function me()
    {
        try {
            $user = Auth::guard('api')->user();
            if (!$user) {
                return response()->json(['error' => 'Token geçersiz veya süresi dolmuş'], 401);
            }

            return response()->json(['branch' => $user]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Bir hata oluştu: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Logout → token’ı geçersiz kılar
     */
    public function logout()
    {
        try {
            Auth::guard('api')->logout();
            return response()->json(['message' => 'Çıkış başarılı'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Çıkış yapılamadı: ' . $e->getMessage()], 500);
        }
    }
}
