
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ManufacturerController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/cars', [CarController::class, 'index'])
    ->name('cars.index');

Route::get('/cars/{car}', [CarController::class, 'show'])
    ->name('cars.show');

Route::get('/manufacturers', [ManufacturerController::class, 'index'])
    ->name('manufacturers.index');

Route::get('/manufacturers/{manufacturer}', [ManufacturerController::class, 'show'])
    ->name('manufacturers.show');
