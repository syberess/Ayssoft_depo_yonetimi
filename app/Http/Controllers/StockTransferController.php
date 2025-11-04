<?php

namespace App\Http\Controllers;

use App\Services\Interfaces\StockTransferServiceInterface;
use Illuminate\Http\Request;

class StockTransferController extends Controller
{
    protected StockTransferServiceInterface $stockTransferService;

    public function __construct(StockTransferServiceInterface $stockTransferService)
    {
        $this->stockTransferService = $stockTransferService;
    }

    public function index()
    {
        return response()->json(['data' => $this->stockTransferService->getAllTransfers()]);
    }

    /**
     * İlçe → İl veya Merkez talep oluşturur.
     * Bu sadece pending transfer yaratır (henüz stok hareketi olmaz).
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'from_branch_id' => 'required|integer|exists:branches,id',
                'to_branch_id'   => 'required|integer|exists:branches,id|different:from_branch_id',
                'product_id'     => 'required|integer|exists:products,id',
                'quantity'       => 'required|integer|min:1'
            ]);

            $transfer = $this->stockTransferService->createTransfer($validated);

            return response()->json([
                'message' => 'Transfer isteği oluşturuldu, merkez onayı bekleniyor.',
                'data' => $transfer
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /** Merkez onayı */
    public function approve(int $id)
    {
        try {
            $this->stockTransferService->approveTransfer($id);
            return response()->json(['message' => 'Transfer işlemi onaylandı ve stok hareketi gerçekleştirildi.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /** Merkez reddi */
    public function reject(int $id)
    {
        try {
            $this->stockTransferService->rejectTransfer($id);
            return response()->json(['message' => 'Transfer isteği reddedildi.']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function pendingTransfers(int $branchId)
    {
        $pending = $this->stockTransferService->getPendingTransfers($branchId);
        return response()->json(['data' => $pending]);
    }
}
