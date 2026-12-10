<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Car;
use App\Models\Manufacturer;

class CarSeeder extends Seeder
{
    public function run(): void
    {
        $bmw = Manufacturer::where('name', 'BMW')->firstOrFail();
        $mercedes = Manufacturer::where('name', 'Mercedes-Benz')->firstOrFail();
        $toyota = Manufacturer::where('name', 'Toyota')->firstOrFail();

        $bmw3 = $bmw->carModels()->where('name', '3 Series')->firstOrFail();
        $bmw5 = $bmw->carModels()->where('name', '5 Series')->firstOrFail();
        $cClass = $mercedes->carModels()->where('name', 'C-Class')->firstOrFail();
        $corolla = $toyota->carModels()->where('name', 'Corolla')->firstOrFail();

        Car::create([
            'manufacturer_id' => $bmw->id,
            'car_model_id' => $bmw3->id,
            'year' => 2020,
            'mileage' => 85000,
            'engine' => '2.0 Diesel'
        ]);

        Car::create([
            'manufacturer_id' => $bmw->id,
            'car_model_id' => $bmw5->id,
            'year' => 2019,
            'mileage' => 110000,
            'engine' => '3.0 Diesel'
        ]);

        Car::create([
            'manufacturer_id' => $mercedes->id,
            'car_model_id' => $cClass->id,
            'year' => 2021,
            'mileage' => 65000,
            'engine' => '2.0 Petrol'
        ]);

        Car::create([
            'manufacturer_id' => $toyota->id,
            'car_model_id' => $corolla->id,
            'year' => 2022,
            'mileage' => 30000,
            'engine' => '1.8 Hybrid'
        ]);
    }
}
