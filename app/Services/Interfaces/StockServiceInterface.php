<?php

namespace App\Services\Interfaces;

use App\Models\Stock;
use Illuminate\Database\Eloquent\Model;

interface StockServiceInterface
{
    public function getAllStocks(): ?array;
    public function getStockByProductId(int $productId): ?Model;
    public function createStock(array $data): ?Model;
    public function updateStock(int $stockId, array $data): bool;
    public function deleteStock(int $stockId): bool;
    public function getStockById(int $stockId): ?Model;
    public function attemptPurchaseSmartly(int $productId, int $requestedBranchId, int $quantity = 1): array;
}
