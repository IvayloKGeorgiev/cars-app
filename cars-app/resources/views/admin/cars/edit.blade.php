@extends('layouts.admin')

@section('title', 'Редактиране на автомобил')
@section('page-heading', 'Редактиране на автомобил')

@section('content')
<div class="max-w-3xl">
    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-gray-800">Редактиране на автомобил</h2>
            <p class="mt-1 text-sm text-gray-500">
                {{ $car->manufacturer->name }} {{ $car->carModel->name }}
            </p>
        </div>

        <form action="{{ route('admin.cars.update', $car) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="manufacturer_id" class="mb-2 block text-sm font-medium text-gray-700">
                    Производител
                </label>

                <select name="manufacturer_id" id="manufacturer_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    <option value="">Изберете производител</option>

                    @foreach($manufacturers as $manufacturer)
                        <option value="{{ $manufacturer->id }}"
                            {{ old('manufacturer_id', $car->manufacturer_id) == $manufacturer->id ? 'selected' : '' }}>
                            {{ $manufacturer->name }}
                        </option>
                    @endforeach
                </select>

                @error('manufacturer_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="car_model_id" class="mb-2 block text-sm font-medium text-gray-700">
                    Модел
                </label>

                <select name="car_model_id" id="car_model_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                    <option value="">Изберете модел</option>

                    @foreach($carModels as $carModel)
                        <option value="{{ $carModel->id }}"
                            {{ old('car_model_id', $car->car_model_id) == $carModel->id ? 'selected' : '' }}>
                            {{ $carModel->manufacturer->name }} — {{ $carModel->name }}
                        </option>
                    @endforeach
                </select>

                @error('car_model_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="year" class="mb-2 block text-sm font-medium text-gray-700">
                        Година на производство
                    </label>

                    <input type="number" name="year" id="year"
                           value="{{ old('year', $car->year) }}"
                           min="1886" max="{{ date('Y') }}"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    @error('year')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="mileage" class="mb-2 block text-sm font-medium text-gray-700">
                        Пробег (км)
                    </label>

                    <input type="number" name="mileage" id="mileage"
                           value="{{ old('mileage', $car->mileage) }}"
                           min="0"
                           class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    @error('mileage')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="engine" class="mb-2 block text-sm font-medium text-gray-700">
                    Двигател
                </label>

                <input type="text" name="engine" id="engine"
                       value="{{ old('engine', $car->engine) }}"
                       placeholder="Например: 2.0 TDI, 1.8 бензин"
                       class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                @error('engine')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5">
                <a href="{{ route('admin.cars.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Отказ
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                    Запази промените
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
