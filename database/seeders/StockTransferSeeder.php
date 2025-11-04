<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StockTransfer;

class StockTransferSeeder extends Seeder
{
    public function run(): void
    {
        StockTransfer::create([
            'from_branch_id' => 1,
            'to_branch_id' => 2,
            'product_id' => 3,
            'quantity' => 5,
            'status' => 'approved',
        ]);

        StockTransfer::create([
            'from_branch_id' => 2,
            'to_branch_id' => 3,
            'product_id' => 2,
            'quantity' => 3,
            'status' => 'pending',
        ]);
    }
}
