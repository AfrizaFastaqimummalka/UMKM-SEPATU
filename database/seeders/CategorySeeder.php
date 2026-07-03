<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Sneakers',    'description' => 'Sepatu olahraga kasual'],
            ['name' => 'Formal',      'description' => 'Sepatu kantor dan acara resmi'],
            ['name' => 'Sandal',      'description' => 'Sandal dan alas kaki terbuka'],
            ['name' => 'Boots',       'description' => 'Sepatu boots casual dan formal'],
            ['name' => 'Sepatu Anak', 'description' => 'Koleksi sepatu untuk anak-anak'],
            ['name' => 'Running',     'description' => 'Sepatu khusus lari dan olahraga'],
            ['name' => 'Loafers',     'description' => 'Sepatu slip-on kasual'],
        ];

        foreach ($categories as $cat) {
            Category::create(array_merge($cat, ['slug' => Str::slug($cat['name'])]));
        }
    }
}
