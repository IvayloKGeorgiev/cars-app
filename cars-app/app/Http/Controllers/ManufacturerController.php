<?php

namespace App\Http\Controllers;

use App\Models\Manufacturer;

class ManufacturerController extends Controller
{
    public function index()
    {
        $manufacturers = Manufacturer::with('carModels')->get();

        return view('manufacturers.index', compact('manufacturers'));
    }

    public function show(Manufacturer $manufacturer)
    {
        $manufacturer->load(['carModels', 'cars']);

        return view('manufacturers.show', compact('manufacturer'));
    }
}
