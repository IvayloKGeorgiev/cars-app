<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarModel;
use App\Models\Manufacturer;

class DashboardController extends Controller
{
    public function index()
    {
        $carsCount = Car::count();
        $manufacturersCount = Manufacturer::count();
        $carModelsCount = CarModel::count();

        $latestCars = Car::with(['manufacturer', 'carModel'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'carsCount',
            'manufacturersCount',
            'carModelsCount',
            'latestCars'
        ));
    }
}
