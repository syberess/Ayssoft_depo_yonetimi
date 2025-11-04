<?php

namespace App\Repositories;

use App\Repositories\Interfaces\BranchRepositoryInterface;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Model;

class BranchRepository implements BranchRepositoryInterface
{
    protected Branch $branchModel;

    public function __construct(Branch $branchModel)
    {
        $this->branchModel = $branchModel;
    }

    public function all(): ?array
    {
        return $this->branchModel->all()->toArray();
    }

    public function find(int $id): ?Model
    {
        return $this->branchModel->find($id);
    }

    public function create(array $data): ?Model
    {
        return $this->branchModel->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $branch = $this->branchModel->find($id);
        return $branch ? $branch->update($data) : false;
    }

    public function delete(int $id): bool
    {
        $branch = $this->branchModel->find($id);
        return $branch ? $branch->delete() : false;
    }

    public function getRelatives(Branch $branch): array
    {
        $relatives = [];

        if ($branch->parent) {
            $relatives[] = $branch->parent;
        }

        foreach ($branch->children as $child) {
            $relatives[] = $child;
        }

        return $relatives;
    }
}
