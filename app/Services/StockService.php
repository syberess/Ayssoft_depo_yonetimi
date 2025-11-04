<?php

namespace App\Services;

use App\Services\Interfaces\StockServiceInterface;
use App\Repositories\Interfaces\StockRepositoryInterface;
use App\Repositories\Interfaces\BranchRepositoryInterface;
use App\Repositories\Interfaces\StockTransferRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class StockService implements StockServiceInterface
{
    protected StockRepositoryInterface $stockRepository;
    protected BranchRepositoryInterface $branchRepository;
    protected StockTransferRepositoryInterface $stockTransferRepository;

    public function __construct(
        StockRepositoryInterface $stockRepository,
        BranchRepositoryInterface $branchRepository,
        StockTransferRepositoryInterface $stockTransferRepository
    ) {
        $this->stockRepository = $stockRepository;
        $this->branchRepository = $branchRepository;
        $this->stockTransferRepository = $stockTransferRepository;
    }

    public function getAllStocks(): ?array
    {
        return $this->stockRepository->all();
    }

    public function getStockByProductId(int $productId): ?Model
    {
        return $this->stockRepository->findByProductId($productId);
    }

    public function createStock(array $data): ?Model
    {
        return $this->stockRepository->create($data);
    }

    public function updateStock(int $stockId, array $data): bool
    {
        return $this->stockRepository->update($stockId, $data);
    }

    public function deleteStock(int $stockId): bool
    {
        return $this->stockRepository->delete($stockId);
    }

    public function getStockById(int $stockId): ?Model
    {
        return $this->stockRepository->find($stockId);
    }

    /**
     * İlçede ürün yoksa bir üst depoya (il'e), orada da yoksa merkeze kadar çıkar.
     * Eğer stok bulunursa transfer talebi oluşturur (pending).
     * Merkez onay verirse StockTransferService transferi işler.
     */
    public function attemptPurchaseSmartly(int $productId, int $requestedBranchId, int $quantity = 1): array
    {
        $requestedBranch = $this->branchRepository->find($requestedBranchId);

        if (!$requestedBranch) {
            return [
                'success' => false,
                'message' => 'Talep eden depo bulunamadı.',
            ];
        }

        // Merkez kendi kendine talep oluşturamaz
        if ($requestedBranch->type === 'central') {
            return [
                'success' => false,
                'message' => 'Merkez depo ürün talep edemez.',
            ];
        }

        $visited = [];
        $current = $requestedBranch;

        // Zinciri parent’lar üzerinden yukarı doğru yürü
        while ($current) {
            if (in_array($current->id, $visited)) {
                break;
            }
            $visited[] = $current->id;

            // Depoda ürün var mı?
            $stock = $this->stockRepository->findByProductAndBranch($productId, $current->id);

            if ($stock && $stock->quantity >= $quantity) {
                // Eğer bulunduğu depo ilçenin kendisi değilse, talep oluştur
                if ($current->id !== $requestedBranchId) {
                    $transfer = $this->stockTransferRepository->create([
                        'from_branch_id' => $current->id,
                        'to_branch_id'   => $requestedBranchId,
                        'product_id'     => $productId,
                        'quantity'       => $quantity,
                        'status'         => 'pending', // merkez onayı bekliyor
                    ]);

                    return [
                        'success' => true,
                        'message' => 'Ürün üst depoda bulundu, transfer talebi merkez onayına gönderildi.',
                        'transfer' => $transfer,
                    ];
                }

                // Eğer ürün zaten ilçede varsa doğrudan düş
                $stock->quantity -= $quantity;
                $this->stockRepository->save($stock);

                return [
                    'success' => true,
                    'message' => 'Ürün yerel depodan başarıyla düşüldü.',
                    'purchased_from' => $current->id,
                    'was_local' => true,
                ];
            }

            // üst depoya geç
            $current = $current->parent;
        }

        return [
            'success' => false,
            'message' => 'Hiçbir üst depoda yeterli stok bulunamadı, işlem başarısız.',
        ];
    }
}
