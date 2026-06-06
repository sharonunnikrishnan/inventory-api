<?php

namespace Database\Seeders;

use App\Models\Stock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class StockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Stock::insert([
            [
                'product_id' => 1,
                'warehouse_id' => 2,
                'quantity' => 10,
                'expires_at' => now()->addDays(5)
            ],
            [
                'product_id' => 2,
                'warehouse_id' => 2,
                'quantity' => 5,
                'expires_at' => now()->addDays(30)
            ]
        ]);
    }
}
