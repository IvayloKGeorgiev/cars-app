<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Manufacturer;

class ManufacturerSeeder extends Seeder
{
    public function run(): void
    {
        Manufacturer::insert([
            [
                'name' => 'BMW',
                'founded_in' => 1916,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Mercedes-Benz',
                'founded_in' => 1926,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Audi',
                'founded_in' => 1909,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Toyota',
                'founded_in' => 1937,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
