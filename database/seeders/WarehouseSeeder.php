<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    { 
        Warehouse::create([
            'name' => 'Ernakulam',
            'latitude' => '10.493213',
            'longitude' => '77.026901'
        ]);
    }
}
