<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                'name' => 'printer',
                'base_price' => 15000
            ],
            [
                'name' => 'laptop',
                'base_price' => 40000
            ],
            [
                'name' => 'ups',
                'base_price' => 6000
            ]
        ]);
    }
}
