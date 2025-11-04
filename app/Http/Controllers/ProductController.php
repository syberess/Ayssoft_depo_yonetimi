<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Http\Requests\ProductRequest;
use Tymon\JWTAuth\Facades\JWTAuth;

class ProductController extends Controller
{
    protected ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;

        // Yeni ürün oluşturma, güncelleme ve silme sadece merkez
        //$this->middleware('central.only')->only(['store', 'update', 'destroy']);
    }

    public function index()
    {
        return response()->json([
            'data' => $this->productService->getAllProducts()
        ]);
    }

    public function show(int $id)
    {
        $product = $this->productService->getProductById($id);
        return $product
            ? response()->json(['data' => $product])
            : response()->json(['error' => 'Ürün bulunamadı'], 404);
    }

    public function store(ProductRequest $request)
    {
        
        $user = JWTAuth::parseToken()->authenticate();

        try {
            $product = $this->productService->createProduct($request->validated(), $user->id);
            return response()->json([
                'message' => 'Ürün başarıyla oluşturuldu',
                'data' => $product
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }

    public function update(ProductRequest $request, int $id)
    {
        $user = JWTAuth::parseToken()->authenticate();

        try {
            $updated = $this->productService->updateProduct($id, $request->validated(), $user->id);
            return $updated
                ? response()->json(['message' => 'Ürün başarıyla güncellendi'])
                : response()->json(['error' => 'Ürün bulunamadı'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }

    public function destroy(int $id)
    {
        $user = JWTAuth::parseToken()->authenticate();

        try {
            $deleted = $this->productService->deleteProduct($id, $user->id);
            return $deleted
                ? response()->json(['message' => 'Ürün silindi'])
                : response()->json(['error' => 'Ürün bulunamadı'], 404);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }
}
