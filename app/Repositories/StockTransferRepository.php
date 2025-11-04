<?php

namespace App\Repositories;

use App\Repositories\Interfaces\StockTransferRepositoryInterface;
use App\Models\StockTransfer;
use Illuminate\Database\Eloquent\Model;

class StockTransferRepository implements StockTransferRepositoryInterface
{
    protected StockTransfer $stockTransferModel;

    public function __construct(StockTransfer $stockTransferModel)
    {
        $this->stockTransferModel = $stockTransferModel;
    }

    public function all(): ?array
    {
        return $this->stockTransferModel->all()->toArray();
    }

    public function find(int $id): ?Model
    {
        return $this->stockTransferModel->find($id);
    }

    public function create(array $data): ?Model
    {
        return $this->stockTransferModel->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $transfer = $this->stockTransferModel->find($id);
        return $transfer ? $transfer->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $transfer = $this->stockTransferModel->find($id);
        return $transfer ? $transfer->delete() : false;
    }

    public function getPendingTransfersForBranch(int $branchId): ?array
    {
        return $this->stockTransferModel
            ->where('to_branch_id', $branchId)
            ->where('status', 'pending')
            ->get()
            ->toArray();
    }
}
