<?php

namespace App\Services\Interfaces;

use Illuminate\Database\Eloquent\Model;

interface StockTransferServiceInterface
{
    public function getAllTransfers(): ?array;
    public function getPendingTransfers(int $branchId): ?array;
    public function approveTransfer(int $transferId): bool;
    public function rejectTransfer(int $transferId): bool;
    public function createTransfer(array $data): ?Model;
}
