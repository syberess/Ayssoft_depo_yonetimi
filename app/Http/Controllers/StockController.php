<?php

namespace App\Http\Controllers;

use App\Services\Interfaces\StockServiceInterface;
use App\Http\Requests\StockRequest;
use Illuminate\Http\Request;

class StockController extends Controller
{
    protected StockServiceInterface $stockService;

    public function __construct(StockServiceInterface $stockService)
    {
        $this->stockService = $stockService;
    }

    public function index()
    {
        return response()->json(['data' => $this->stockService->getAllStocks()]);
    }

    public function show(int $productId)
    {
        $stock = $this->stockService->getStockByProductId($productId);
        return $stock
            ? response()->json(['data' => $stock])
            : response()->json(['error' => 'Stok bulunamadı'], 404);
    }

    public function store(StockRequest $request)
    {
        $stock = $this->stockService->createStock($request->validated());
        return response()->json(['message' => 'Stok oluşturuldu', 'data' => $stock], 201);
    }

    public function update(StockRequest $request, int $id)
    {
        $updated = $this->stockService->updateStock($id, $request->validated());
        return $updated
            ? response()->json(['message' => 'Stok güncellendi'])
            : response()->json(['error' => 'Stok bulunamadı'], 404);
    }

    public function destroy(int $id)
    {
        $deleted = $this->stockService->deleteStock($id);
        return $deleted
            ? response()->json(['message' => 'Stok silindi'])
            : response()->json(['error' => 'Stok bulunamadı'], 404);
    }

    /** İlçe ürün talebi yapar */
    public function attemptPurchase(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'branch_id'  => 'required|integer|exists:branches,id',
            'quantity'   => 'required|integer|min:1'
        ]);

        $result = $this->stockService->attemptPurchaseSmartly(
            $validated['product_id'],
            $validated['branch_id'],
            $validated['quantity']
        );

        return response()->json($result, $result['success'] ? 200 : 400);
    }
}
