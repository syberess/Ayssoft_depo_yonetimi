<?php

namespace App\Repositories;

use App\Repositories\Interfaces\StockRepositoryInterface;
use App\Models\Stock;
use Illuminate\Database\Eloquent\Model;

class StockRepository implements StockRepositoryInterface
{
    protected Stock $stockModel;

    public function __construct(Stock $stockModel)
    {
        $this->stockModel = $stockModel;
    }

    public function all(): ?array
    {
        return $this->stockModel->all()->toArray();
    }

    public function find(int $id): ?Model
    {
        return $this->stockModel->find($id);
    }

    public function create(array $data): ?Model
    {
        return $this->stockModel->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $stock = $this->stockModel->find($id);
        return $stock ? $stock->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $stock = $this->stockModel->find($id);
        return $stock ? $stock->delete() : false;
    }

    public function findByProductId(int $productId): ?Stock
    {
        return $this->stockModel->where('product_id', $productId)->first();
    }

    public function findByProductAndBranch(int $productId, int $branchId): ?Stock
    {
        return $this->stockModel
            ->where('branch_id', $branchId)
            ->where('product_id', $productId)
            ->first();
    }

    public function save(Stock $stock): bool
    {
        return $stock->save();
    }
}
