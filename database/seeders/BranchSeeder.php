<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 Merkez depo
        $central = Branch::create([
            'name' => 'Merkez',
            'type' => 'central',
            'location' => 'Ankara',
            'password' => '123456',
        ]);

        // 🔹 İl deposu
        $city = Branch::create([
            'name' => 'Konya İl',
            'type' => 'city',
            'parent_id' => $central->id,
            'location' => 'Konya',
            'password' => '123456',
        ]);

        // 🔹 İlçe deposu
        Branch::create([
            'name' => 'Selçuklu İlçe',
            'type' => 'district',
            'parent_id' => $city->id,
            'location' => 'Selçuklu',
            'password' => '123456',
        ]);
    }
}
