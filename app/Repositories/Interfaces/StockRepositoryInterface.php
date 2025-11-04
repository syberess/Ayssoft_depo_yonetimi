<?php

namespace App\Repositories\Interfaces;

use App\Models\Stock;
use Illuminate\Database\Eloquent\Model;

interface StockRepositoryInterface
{
    public function all(): ?array;
    public function find(int $id): ?Model;
    public function create(array $data): ?Model;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function findByProductId(int $productId): ?Stock;
    public function findByProductAndBranch(int $productId, int $branchId): ?Stock;
    public function save(Stock $stock): bool;
}
