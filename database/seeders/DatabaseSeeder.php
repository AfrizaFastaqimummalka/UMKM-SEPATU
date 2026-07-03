<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Admin / Kasir default
        User::firstOrCreate(
            ['email' => 'admin@shoemaster.com'],
            [
                'name'     => 'Admin ShoeMaster',
                'password' => Hash::make('password'),
            ]
        );

        // Jalankan seeders bisnis
        $this->call([
            CategorySeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class,
        ]);
    }
}
