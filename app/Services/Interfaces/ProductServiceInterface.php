<?php

namespace App\Services\Interfaces;

use Illuminate\Database\Eloquent\Model;

interface ProductServiceInterface
{
    public function getAllProducts(): ?array;
    public function getProductById(int $id): ?Model;
    public function createProduct(array $data): ?Model;
    public function updateProduct(int $id, array $data): bool;
    public function deleteProduct(int $id): bool;
}
