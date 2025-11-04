<?php

namespace App\Http\Controllers;

use App\Services\Interfaces\BranchServiceInterface;
use App\Http\Requests\BranchRequest;

class BranchController extends Controller
{
    protected BranchServiceInterface $branchService;

    public function __construct(BranchServiceInterface $branchService)
    {
        $this->branchService = $branchService;
    }

    public function index()
    {
        return response()->json($this->branchService->getAllBranches());
    }

    public function show(int $id)
    {
        $branch = $this->branchService->getBranchById($id);
        return $branch
            ? response()->json($branch)
            : response()->json(['error' => 'Şube bulunamadı'], 404);
    }

    public function store(BranchRequest $request)
    {
        $branch = $this->branchService->createBranch($request->validated());
        return response()->json($branch, 201);
    }

    public function update(BranchRequest $request, int $id)
    {
        $updated = $this->branchService->updateBranch($id, $request->validated());
        return $updated
            ? response()->json(['message' => 'Şube güncellendi'])
            : response()->json(['error' => 'Şube bulunamadı'], 404);
    }

    public function destroy(int $id)
    {
        $deleted = $this->branchService->deleteBranch($id);
        return $deleted
            ? response()->json(['message' => 'Şube silindi'])
            : response()->json(['error' => 'Şube bulunamadı'], 404);
    }
}
