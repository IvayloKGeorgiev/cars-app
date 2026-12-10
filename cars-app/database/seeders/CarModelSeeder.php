<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CarModel;

class CarModelSeeder extends Seeder
{
    public function run(): void
    {
        CarModel::insert([
            [
                'manufacturer_id' => 1,
                'name' => '3 Series',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'manufacturer_id' => 1,
                'name' => '5 Series',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'manufacturer_id' => 2,
                'name' => 'C-Class',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'manufacturer_id' => 2,
                'name' => 'E-Class',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'manufacturer_id' => 3,
                'name' => 'A4',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'manufacturer_id' => 4,
                'name' => 'Corolla',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
