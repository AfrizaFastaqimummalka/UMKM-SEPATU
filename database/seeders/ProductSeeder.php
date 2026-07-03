<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $sneakers  = Category::where('name', 'Sneakers')->first();
        $formal    = Category::where('name', 'Formal')->first();
        $sandal    = Category::where('name', 'Sandal')->first();
        $running   = Category::where('name', 'Running')->first();
        $anak      = Category::where('name', 'Sepatu Anak')->first();

        $nike      = Supplier::where('name', 'PT Nike Indonesia')->first();
        $adidas    = Supplier::where('name', 'Adidas Distributor Jaya')->first();
        $vans      = Supplier::where('name', 'Vans & Converse Nusantara')->first();
        $lokal     = Supplier::where('name', 'Sepatu Lokal Mandiri')->first();

        $products = [
            ['category_id' => $sneakers?->id, 'supplier_id' => $nike?->id,   'name' => 'Nike Air Max 270', 'sku' => 'NK-AM270-001', 'brand' => 'Nike',    'size' => '40', 'color' => 'Hitam/Putih', 'buy_price' => 750000, 'sell_price' => 1200000, 'stock' => 15],
            ['category_id' => $sneakers?->id, 'supplier_id' => $nike?->id,   'name' => 'Nike Air Force 1',  'sku' => 'NK-AF1-002',  'brand' => 'Nike',    'size' => '42', 'color' => 'Putih',      'buy_price' => 650000, 'sell_price' => 1050000, 'stock' => 8],
            ['category_id' => $sneakers?->id, 'supplier_id' => $adidas?->id, 'name' => 'Adidas Superstar',  'sku' => 'AD-SS-001',   'brand' => 'Adidas',  'size' => '41', 'color' => 'Putih/Hitam','buy_price' => 700000, 'sell_price' => 1100000, 'stock' => 12],
            ['category_id' => $running?->id,  'supplier_id' => $adidas?->id, 'name' => 'Adidas Ultraboost', 'sku' => 'AD-UB-002',   'brand' => 'Adidas',  'size' => '43', 'color' => 'Biru',       'buy_price' => 1200000,'sell_price' => 1850000, 'stock' => 6],
            ['category_id' => $sneakers?->id, 'supplier_id' => $vans?->id,   'name' => 'Vans Old Skool',    'sku' => 'VN-OS-001',   'brand' => 'Vans',    'size' => '40', 'color' => 'Navy',       'buy_price' => 450000, 'sell_price' => 750000,  'stock' => 20],
            ['category_id' => $sneakers?->id, 'supplier_id' => $vans?->id,   'name' => 'Converse Chuck 70', 'sku' => 'CV-C70-001',  'brand' => 'Converse','size' => '39', 'color' => 'Hitam',      'buy_price' => 400000, 'sell_price' => 680000,  'stock' => 18],
            ['category_id' => $formal?->id,   'supplier_id' => $lokal?->id,  'name' => 'Pantofel Klasik',   'sku' => 'LK-PT-001',   'brand' => 'Lokal',   'size' => '42', 'color' => 'Hitam',      'buy_price' => 200000, 'sell_price' => 350000,  'stock' => 25],
            ['category_id' => $sandal?->id,   'supplier_id' => $lokal?->id,  'name' => 'Sandal Pria Premium','sku' => 'LK-SP-001',  'brand' => 'Lokal',   'size' => '40', 'color' => 'Coklat',     'buy_price' => 80000,  'sell_price' => 150000,  'stock' => 30],
            ['category_id' => $anak?->id,     'supplier_id' => $nike?->id,   'name' => 'Nike Kids Flex',    'sku' => 'NK-KF-001',   'brand' => 'Nike',    'size' => '32', 'color' => 'Merah',      'buy_price' => 300000, 'sell_price' => 500000,  'stock' => 10],
            ['category_id' => $running?->id,  'supplier_id' => $nike?->id,   'name' => 'Nike Zoom Pegasus', 'sku' => 'NK-ZP-001',   'brand' => 'Nike',    'size' => '41', 'color' => 'Oranye',     'buy_price' => 900000, 'sell_price' => 1450000, 'stock' => 4],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
