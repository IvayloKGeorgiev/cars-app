<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarModel;
use App\Models\Manufacturer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::with(['manufacturer', 'carModel', 'images'])
            ->latest()
            ->paginate(10);

        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        $manufacturers = Manufacturer::orderBy('name')->get();

        $carModels = CarModel::with('manufacturer')
            ->orderBy('name')
            ->get();

        return view('admin.cars.create', compact(
            'manufacturers',
            'carModels'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'manufacturer_id' => ['required', 'exists:manufacturers,id'],
            'car_model_id' => [
                'required',
                Rule::exists('car_models', 'id')
                    ->where('manufacturer_id', $request->manufacturer_id),
            ],
            'year' => ['required', 'integer', 'min:1886', 'max:' . date('Y')],
            'mileage' => ['required', 'integer', 'min:0'],
            'engine' => ['nullable', 'string', 'max:50'],
        ]);

        Car::create($validated);

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Автомобилът беше добавен успешно.');
    }

    public function show(Car $car)
    {
        $car->load(['manufacturer', 'carModel', 'images']);

        return view('admin.cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        $manufacturers = Manufacturer::orderBy('name')->get();

        $carModels = CarModel::with('manufacturer')
            ->orderBy('name')
            ->get();

        return view('admin.cars.edit', compact(
            'car',
            'manufacturers',
            'carModels'
        ));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'manufacturer_id' => ['required', 'exists:manufacturers,id'],
            'car_model_id' => [
                'required',
                Rule::exists('car_models', 'id')
                    ->where('manufacturer_id', $request->manufacturer_id),
            ],
            'year' => ['required', 'integer', 'min:1886', 'max:' . date('Y')],
            'mileage' => ['required', 'integer', 'min:0'],
            'engine' => ['nullable', 'string', 'max:50'],
        ]);

        $car->update($validated);

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Автомобилът беше обновен успешно.');
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Автомобилът беше изтрит успешно.');
    }
}
