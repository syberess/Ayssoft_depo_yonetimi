<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Laptop',
            'sku' => 'PRD-001',
            'description' => 'Yüksek performanslı iş laptopu',
            'price' => 25000,
        ]);

        Product::create([
            'name' => 'Mouse',
            'sku' => 'PRD-002',
            'description' => 'Kablosuz mouse',
            'price' => 500,
        ]);

        Product::create([
            'name' => 'Klavye',
            'sku' => 'PRD-003',
            'description' => 'Mekanik RGB klavye',
            'price' => 1200,
        ]);
    }
}
