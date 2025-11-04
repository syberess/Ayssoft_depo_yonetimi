<?php

namespace App\Services;

use App\Services\Interfaces\StockTransferServiceInterface;
use App\Repositories\Interfaces\StockTransferRepositoryInterface;
use App\Repositories\Interfaces\StockRepositoryInterface;
use App\Repositories\Interfaces\BranchRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class StockTransferService implements StockTransferServiceInterface
{
    protected StockTransferRepositoryInterface $stockTransferRepository;
    protected StockRepositoryInterface $stockRepository;
    protected BranchRepositoryInterface $branchRepository;

    public function __construct(
        StockTransferRepositoryInterface $stockTransferRepository,
        StockRepositoryInterface $stockRepository,
        BranchRepositoryInterface $branchRepository
    ) {
        $this->stockTransferRepository = $stockTransferRepository;
        $this->stockRepository = $stockRepository;
        $this->branchRepository = $branchRepository;
    }

    /** Tüm transfer kayıtlarını getirir */
    public function getAllTransfers(): ?array
    {
        return $this->stockTransferRepository->all();
    }

    /** Belirli şubeye ait bekleyen transferleri getirir */
    public function getPendingTransfers(int $branchId): ?array
    {
        return $this->stockTransferRepository->getPendingTransfersForBranch($branchId);
    }

    /**
     * İlçe bir ürün ister → Üst depoda varsa pending transfer oluşturulur.
     * Merkez onaylamadan hiçbir stok hareketi gerçekleşmez.
     */
    public function createTransfer(array $data): ?Model
    {
        $fromBranch = $this->branchRepository->find($data['from_branch_id']);
        $toBranch   = $this->branchRepository->find($data['to_branch_id']);

        if (!$fromBranch || !$toBranch) {
            throw new \Exception('Depo bilgileri hatalı.');
        }

        // Ürün kaynağında yeterli stok var mı?
        $stock = $this->stockRepository->findByProductAndBranch(
            $data['product_id'],
            $data['from_branch_id']
        );

        if (!$stock || $stock->quantity < $data['quantity']) {
            throw new \Exception('Gönderen şubede yeterli stok bulunamadı.');
        }

        // Talep oluştur → Merkez onayı bekleyecek
        return $this->stockTransferRepository->create([
            ...$data,
            'status' => 'pending',
        ]);
    }

    /**
     * Transfer onayı sadece merkez tarafından yapılabilir.
     * Onay verildiğinde stok hareketi gerçekten gerçekleşir.
     */
    public function approveTransfer(int $transferId): bool
    {
        $transfer = $this->stockTransferRepository->find($transferId);

        if (!$transfer) {
            throw new \Exception('Transfer kaydı bulunamadı.');
        }

        if ($transfer->status !== 'pending') {
            throw new \Exception('Bu transfer zaten işlenmiş.');
        }

        // ✅ Gerçek kullanıcı merkez mi?
        $authBranch = auth('api')->user();
        if (!$authBranch || $authBranch->type !== 'central') {
            throw new \Exception('Transfer onaylama yetkisi sadece merkez depoya aittir.');
        }

        return DB::transaction(function () use ($transfer) {
            $fromStock = $this->stockRepository->findByProductAndBranch(
                $transfer->product_id,
                $transfer->from_branch_id
            );

            if (!$fromStock || $fromStock->quantity < $transfer->quantity) {
                throw new \Exception('Gönderen şubede yeterli stok kalmamış.');
            }

            // Gönderen şubeden düş
            $fromStock->quantity -= $transfer->quantity;
            $this->stockRepository->save($fromStock);

            // Alan şubeye ekle
            $toStock = $this->stockRepository->findByProductAndBranch(
                $transfer->product_id,
                $transfer->to_branch_id
            );

            if ($toStock) {
                $toStock->quantity += $transfer->quantity;
                $this->stockRepository->save($toStock);
            } else {
                $this->stockRepository->create([
                    'branch_id' => $transfer->to_branch_id,
                    'product_id' => $transfer->product_id,
                    'quantity' => $transfer->quantity,
                ]);
            }

            // Transferi tamamla
            $this->stockTransferRepository->update($transfer->id, [
                'status' => 'approved',
            ]);

            return true;
        });
    }


    /** Merkez onaylamazsa transfer reddedilir */
    public function rejectTransfer(int $transferId): bool
    {
        $transfer = $this->stockTransferRepository->find($transferId);

        if (!$transfer) {
            throw new \Exception('Transfer kaydı bulunamadı.');
        }

        if ($transfer->status !== 'pending') {
            throw new \Exception('Bu transfer zaten işlenmiş.');
        }

        // ✅ Gerçek kullanıcı merkez mi?
        $authBranch = auth('api')->user();
        if (!$authBranch || $authBranch->type !== 'central') {
            throw new \Exception('Transfer reddetme yetkisi sadece merkez depoya aittir.');
        }

        // 🔁 Reddetme işlemi
        return $this->stockTransferRepository->update($transferId, [
            'status' => 'rejected',
        ]);
    }

}
