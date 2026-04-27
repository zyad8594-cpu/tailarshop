<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\GarmentType;

class GarmentTypeSeeder extends Seeder
{
    public function run(): void
    {
        GarmentType::insert([
            ['type_name' => 'بنطلون رجالي', 'base_price' => 150.00, 'estimated_days' => 3],
            ['type_name' => 'قميص رجالي', 'base_price' => 120.00, 'estimated_days' => 2],
            ['type_name' => 'جاكيت رجالي', 'base_price' => 350.00, 'estimated_days' => 7],
            ['type_name' => 'فستان سهرة', 'base_price' => 400.00, 'estimated_days' => 10],
            ['type_name' => 'بدلة كاملة', 'base_price' => 700.00, 'estimated_days' => 14],
        ]);
    }
}
