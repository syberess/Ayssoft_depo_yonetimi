<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Model;
use App\Models\Branch;

interface BranchRepositoryInterface
{
    public function all(): ?array;
    public function find(int $id): ?Model;
    public function create(array $data): ?Model;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function getRelatives(Branch $branch): array;
}
