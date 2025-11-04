<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stock;

class StockSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 Merkez stoğu (yüksek stok)
        Stock::create(['branch_id' => 1, 'product_id' => 1, 'quantity' => 100]);
        Stock::create(['branch_id' => 1, 'product_id' => 2, 'quantity' => 200]);
        Stock::create(['branch_id' => 1, 'product_id' => 3, 'quantity' => 150]);

        // 🔹 İl stoğu (daha az)
        Stock::create(['branch_id' => 2, 'product_id' => 1, 'quantity' => 10]);
        Stock::create(['branch_id' => 2, 'product_id' => 2, 'quantity' => 5]);
        Stock::create(['branch_id' => 2, 'product_id' => 3, 'quantity' => 0]);

        // 🔹 İlçe stoğu (bazıları sıfır)
        Stock::create(['branch_id' => 3, 'product_id' => 1, 'quantity' => 0]);
        Stock::create(['branch_id' => 3, 'product_id' => 2, 'quantity' => 0]);
        Stock::create(['branch_id' => 3, 'product_id' => 3, 'quantity' => 0]);
    }
}
