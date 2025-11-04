<?php

namespace App\Repositories;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class ProductRepository implements ProductRepositoryInterface
{
    protected Product $productModel;

    public function __construct(Product $productModel)
    {
        $this->productModel = $productModel;
    }

    public function all(): ?array
    {
        return $this->productModel->all()->toArray();
    }

    public function find(int $id): ?Model
    {
        return $this->productModel->find($id);
    }

    public function create(array $data): ?Model
    {
        return $this->productModel->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $product = $this->productModel->find($id);
        return $product ? $product->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $product = $this->productModel->find($id);
        return $product ? $product->delete() : false;
    }
}
