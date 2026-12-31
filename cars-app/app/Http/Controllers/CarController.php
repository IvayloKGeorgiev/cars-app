<?php

namespace App\Http\Controllers;

use App\Models\Car;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with(['manufacturer', 'carModel', 'images'])
            ->latest()
            ->paginate(12);

        return view('cars.index', compact('cars'));
    }

    public function show(Car $car)
    {
        $car->load(['manufacturer', 'carModel', 'images']);

        return view('cars.show', compact('car'));
    }
}
