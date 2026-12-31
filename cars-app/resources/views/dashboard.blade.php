@extends('layouts.admin')

@section('title', 'Табло')
@section('page-heading', 'Административно табло')

@section('content')

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-900">
            Добре дошъл, {{ auth()->user()->name }}!
        </h2>

        <p class="text-gray-500 mt-2">
            Оттук можеш да управляваш информацията в автомобилния каталог.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <p class="text-sm text-gray-500">
                Общо автомобили
            </p>

            <p class="text-3xl font-bold text-gray-900 mt-3">
                {{ $carsCount }}
            </p>

            <a href="{{ route('admin.cars.index') }}"
               class="inline-block mt-4 text-sm text-blue-600 hover:text-blue-700 font-medium">
                Управление на автомобили →
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <p class="text-sm text-gray-500">
                Общо производители
            </p>

            <p class="text-3xl font-bold text-gray-900 mt-3">
                {{ $manufacturersCount }}
            </p>

            <a href="{{ route('admin.manufacturers.index') }}"
               class="inline-block mt-4 text-sm text-blue-600 hover:text-blue-700 font-medium">
                Управление на производители →
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <p class="text-sm text-gray-500">
                Общо модели
            </p>

            <p class="text-3xl font-bold text-gray-900 mt-3">
                {{ $carModelsCount }}
            </p>

            <a href="{{ route('admin.car-models.index') }}"
               class="inline-block mt-4 text-sm text-blue-600 hover:text-blue-700 font-medium">
                Управление на модели →
            </a>
        </div>

    </div>

    <section class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Последно добавени автомобили
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Последните пет записа в каталога.
                </p>
            </div>

            <a href="{{ route('admin.cars.index') }}"
               class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                Всички автомобили →
            </a>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Производител</th>
                        <th class="px-6 py-4 font-semibold">Модел</th>
                        <th class="px-6 py-4 font-semibold">Година</th>
                        <th class="px-6 py-4 font-semibold">Пробег</th>
                        <th class="px-6 py-4 font-semibold text-right">Действие</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($latestCars as $car)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $car->manufacturer->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $car->carModel->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $car->year }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ number_format($car->mileage, 0, ',', ' ') }} км
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.cars.show', $car) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    Преглед
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                Все още няма добавени автомобили.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

@endsection
