<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    
    public function run(): void
{
    $suppliers = [
        [
            'supplier_code' => 'SUP-VEND-01',
            'supplier_name' => 'Fresh Bakes Bakery',
            'contact_email' => 'sales@freshbakes.com',
            'contact_number' => '09171112222'
        ],
        [
            'supplier_code' => 'SUP-VEND-02',
            'supplier_name' => 'AquaPure Solutions',
            'contact_email' => 'delivery@aquapure.com',
            'contact_number' => '09183334444'
        ],
        [
            'supplier_code' => 'SUP-VEND-03',
            'supplier_name' => 'Catering Masters Inc.',
            'contact_email' => 'info@cateringmasters.ph',
            'contact_number' => '09225556666'
        ],
    ];

    foreach ($suppliers as $supplier) {
        \App\Models\Supplier::create($supplier);
    }
}
}