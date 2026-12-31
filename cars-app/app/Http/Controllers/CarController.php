<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarModel;
use App\Models\Manufacturer;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::with(['manufacturer', 'carModel', 'images']);

        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        if ($request->filled('manufacturer_id')) {
            $query->where('manufacturer_id', $request->manufacturer_id);
        }

        if ($request->filled('car_model_id')) {
            $query->where('car_model_id', $request->car_model_id);
        }

        $cars = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $manufacturers = Manufacturer::orderBy('name')->get();

        $carModels = CarModel::with('manufacturer')
            ->orderBy('name')
            ->get();

        return view('cars.index', compact(
            'cars',
            'manufacturers',
            'carModels'
        ));
    }

    public function show(Car $car)
    {
        $car->load(['manufacturer', 'carModel', 'images']);

        return view('cars.show', compact('car'));
    }
}
