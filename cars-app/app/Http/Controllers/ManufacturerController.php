<?php

namespace App\Http\Controllers;

use App\Models\Manufacturer;

class ManufacturerController extends Controller
{
    public function index()
    {
        $manufacturers = Manufacturer::withCount([
            'cars',
            'carModels'
        ])
            ->orderBy('name')
            ->paginate(12);

        return view('manufacturers.index', compact('manufacturers'));
    }

    public function show(Manufacturer $manufacturer)
    {
        $manufacturer->load([
            'carModels',
            'cars.carModel',
            'cars.images'
        ]);

        return view('manufacturers.show', compact('manufacturer'));
    }
}
