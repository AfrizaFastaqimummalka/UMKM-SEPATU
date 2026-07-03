<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'name'           => 'PT Nike Indonesia',
                'phone'          => '021-55501234',
                'email'          => 'order@nike.co.id',
                'address'        => 'Jl. Protokol No. 10, Jakarta Selatan',
                'contact_person' => 'Budi Santoso',
            ],
            [
                'name'           => 'Adidas Distributor Jaya',
                'phone'          => '021-77802345',
                'email'          => 'sales@adidas-jaya.co.id',
                'address'        => 'Kawasan Industri MM2100, Bekasi',
                'contact_person' => 'Siti Rahayu',
            ],
            [
                'name'           => 'Vans & Converse Nusantara',
                'phone'          => '022-43109876',
                'email'          => 'info@vansconverse.id',
                'address'        => 'Jl. Braga No. 45, Bandung',
                'contact_person' => 'Ahmad Fauzi',
            ],
            [
                'name'           => 'Sepatu Lokal Mandiri',
                'phone'          => '0274-556789',
                'email'          => 'produksi@sepatulokal.com',
                'address'        => 'Kotagede, Yogyakarta',
                'contact_person' => 'Dewi Astuti',
            ],
        ];

        foreach ($suppliers as $sup) {
            Supplier::create($sup);
        }
    }
}
