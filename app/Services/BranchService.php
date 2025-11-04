<?php

namespace App\Services;

use App\Services\Interfaces\BranchServiceInterface;
use App\Repositories\Interfaces\BranchRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class BranchService implements BranchServiceInterface
{
    protected BranchRepositoryInterface $branchRepository;

    public function __construct(BranchRepositoryInterface $branchRepository)
    {
        $this->branchRepository = $branchRepository;
    }

    public function getAllBranches(): ?array
    {
        return $this->branchRepository->all();
    }

    public function getBranchById(int $id): ?Model
    {
        return $this->branchRepository->find($id);
    }

    public function createBranch(array $data): ?Model
    {
        return $this->branchRepository->create($data);
    }

    public function updateBranch(int $id, array $data): bool
    {
        return $this->branchRepository->update($id, $data);
    }

    public function deleteBranch(int $id): bool
    {
        return $this->branchRepository->delete($id);
    }

    public function getRelatives(int $branchId): array
    {
        $branch = $this->getBranchById($branchId);
        return $branch ? $this->branchRepository->getRelatives($branch) : [];
    }
}
