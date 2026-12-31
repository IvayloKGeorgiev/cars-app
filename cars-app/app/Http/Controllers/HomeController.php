<?php

namespace App\Http\Controllers;

use App\Models\Car;

class HomeController extends Controller
{
    public function index()
    {
        $cars = Car::with(['manufacturer', 'carModel', 'images'])
            ->latest()
            ->take(6)
            ->get();

        return view('index', compact('cars'));
    }
}
