<?php

namespace App\Services;

use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\Interfaces\BranchRepositoryInterface;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class ProductService
{
    protected ProductRepositoryInterface $productRepository;
    protected BranchRepositoryInterface $branchRepository;

    public function __construct(
        ProductRepositoryInterface $productRepository,
        BranchRepositoryInterface $branchRepository
    ) {
        $this->productRepository = $productRepository;
        $this->branchRepository = $branchRepository;
    }

    public function getAllProducts(): ?array
    {
        return $this->productRepository->all();
    }

    public function getProductById(int $id): ?Model
    {
        return $this->productRepository->find($id);
    }

    /**
     * Sadece merkez depo ürün oluşturabilir
     */
    public function createProduct(array $data, int $branchId): ?Model
    {
        $branch = $this->branchRepository->find($branchId);

        if (!$branch || $branch->type !== 'central') {
            throw new \Exception('Yalnızca merkez depo yeni ürün ekleyebilir.');
        }

        return $this->productRepository->create($data);
    }

    public function updateProduct(int $id, array $data, int $branchId): bool
    {
        $branch = $this->branchRepository->find($branchId);

        if (!$branch || $branch->type !== 'central') {
            throw new \Exception('Yalnızca merkez depo ürün güncelleyebilir.');
        }

        return $this->productRepository->update($id, $data);
    }

    public function deleteProduct(int $id, int $branchId): bool
    {
        $branch = $this->branchRepository->find($branchId);

        if (!$branch || $branch->type !== 'central') {
            throw new \Exception('Yalnızca merkez depo ürün silebilir.');
        }

        return $this->productRepository->delete($id);
    }
}
