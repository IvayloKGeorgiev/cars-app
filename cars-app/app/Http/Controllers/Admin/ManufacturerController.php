<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manufacturer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ManufacturerController extends Controller
{
    public function index()
    {
        $manufacturers = Manufacturer::withCount([
            'cars',
            'carModels'
        ])
            ->orderBy('name')
            ->paginate(10);

        return view('admin.manufacturers.index', compact('manufacturers'));
    }

    public function create()
    {
        return view('admin.manufacturers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:manufacturers,name'],
            'founded_in' => ['required', 'integer', 'min:1800', 'max:' . date('Y')],
        ]);

        Manufacturer::create($validated);

        return redirect()
            ->route('admin.manufacturers.index')
            ->with('success', 'Производителят беше добавен успешно.');
    }

    public function show(Manufacturer $manufacturer)
    {
        $manufacturer->load([
            'carModels.cars',
            'cars.carModel'
        ]);

        return view('admin.manufacturers.show', compact('manufacturer'));
    }

    public function edit(Manufacturer $manufacturer)
    {
        return view('admin.manufacturers.edit', compact('manufacturer'));
    }

    public function update(Request $request, Manufacturer $manufacturer)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('manufacturers', 'name')->ignore($manufacturer->id),
            ],
            'founded_in' => ['required', 'integer', 'min:1800', 'max:' . date('Y')],
        ]);

        $manufacturer->update($validated);

        return redirect()
            ->route('admin.manufacturers.index')
            ->with('success', 'Производителят беше обновен успешно.');
    }

    public function destroy(Manufacturer $manufacturer)
    {
        if ($manufacturer->cars()->exists() || $manufacturer->carModels()->exists()) {
            return redirect()
                ->route('admin.manufacturers.index')
                ->with('error', 'Производителят не може да бъде изтрит, защото има свързани модели или автомобили.');
        }

        $manufacturer->delete();

        return redirect()
            ->route('admin.manufacturers.index')
            ->with('success', 'Производителят беше изтрит успешно.');
    }
}
