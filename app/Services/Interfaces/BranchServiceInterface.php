<?php

namespace App\Services\Interfaces;

use Illuminate\Database\Eloquent\Model;

interface BranchServiceInterface
{
    public function getAllBranches(): ?array;
    public function getBranchById(int $id): ?Model;
    public function createBranch(array $data): ?Model;
    public function updateBranch(int $id, array $data): bool;
    public function deleteBranch(int $id): bool;
    public function getRelatives(int $branchId): array;
}
