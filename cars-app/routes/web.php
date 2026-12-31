
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ManufacturerController;
use App\Http\Controllers\Admin\CarController as AdminCarController;
use App\Http\Controllers\Admin\ManufacturerController as AdminManufacturerController;
use App\Http\Controllers\Admin\CarModelController as AdminCarModelController;
use App\Http\Controllers\Admin\DashboardController;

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

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('cars', AdminCarController::class);

    Route::resource('manufacturers', AdminManufacturerController::class);

    Route::resource('car-models', AdminCarModelController::class);

});

require __DIR__.'/auth.php';
