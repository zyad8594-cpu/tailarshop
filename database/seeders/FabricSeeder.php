<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fabric;

class FabricSeeder extends Seeder
{
    public function run(): void
    {
        Fabric::insert([
            [
                'fabric_name' => 'قماش صوفي', 
                'color' => 'رمادي', 
                'price_per_meter' => 80.00, 
                'stock_quantity' => 50.5, 
                'supplier' => 'مؤسسة النسيج', 
                'reorder_level' => 10.0
            ],
            [
                'fabric_name' => 'قطن فاخر', 
                'color' => 'أبيض', 
                'price_per_meter' => 40.00, 
                'stock_quantity' => 120.0, 
                'supplier' => 'شركة القطن', 
                'reorder_level' => 20.0
            ],
            [
                'fabric_name' => 'حرير طبيعي', 
                'color' => 'أسود', 
                'price_per_meter' => 200.00, 
                'stock_quantity' => 30.0, 
                'supplier' => 'مستوردات الحرير', 
                'reorder_level' => 5.0
            ],
            [
                'fabric_name' => 'كتان', 
                'color' => 'بيج', 
                'price_per_meter' => 60.00, 
                'stock_quantity' => 75.0, 
                'supplier' => 'الكتان العربي', 
                'reorder_level' => 15.0
            ],
        ]);
    }
}
