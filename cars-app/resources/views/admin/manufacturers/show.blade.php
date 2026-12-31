@extends('layouts.admin')

@section('title', $manufacturer->name)
@section('page-heading', 'Информация за производител')

@section('content')

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                {{ $manufacturer->name }}
            </h2>

            <p class="text-gray-500 mt-1">
                Основан през {{ $manufacturer->founded_in }} г.
            </p>
        </div>

        <div class="flex gap-3">
            <a
                href="{{ route('admin.manufacturers.edit', $manufacturer) }}"
                class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700"
            >
                Редактирай
            </a>

            <a
                href="{{ route('admin.manufacturers.index') }}"
                class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50"
            >
                Назад
            </a>
        </div>

    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <p class="text-sm text-gray-500">Година на основаване</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">
                {{ $manufacturer->founded_in }}
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <p class="text-sm text-gray-500">Общо модели</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">
                {{ $manufacturer->carModels->count() }}
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <p class="text-sm text-gray-500">Общо автомобили</p>
            <p class="text-3xl font-bold text-gray-900 mt-2">
                {{ $manufacturer->cars->count() }}
            </p>
        </div>

    </div>

    <section class="bg-white border border-gray-200 rounded-xl overflow-hidden mb-10">

        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Модели</h3>
                <p class="text-sm text-gray-500 mt-1">
                    Модели, свързани с този производител.
                </p>
            </div>

            <a
                href="{{ route('admin.car-models.create', ['manufacturer_id' => $manufacturer->id]) }}"
                class="text-sm text-blue-600 hover:text-blue-700 font-medium"
            >
                Добави модел
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Модел</th>
                        <th class="px-6 py-4 font-semibold">Автомобили</th>
                        <th class="px-6 py-4 font-semibold text-right">Действия</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($manufacturer->carModels as $carModel)
                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $carModel->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $carModel->cars->count() }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a
                                    href="{{ route('admin.car-models.show', $carModel) }}"
                                    class="text-blue-600 hover:text-blue-800 font-medium"
                                >
                                    Преглед
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                                Няма добавени модели за този производител.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </section>

    <section class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Автомобили</h3>
            <p class="text-sm text-gray-500 mt-1">
                Всички автомобили на {{ $manufacturer->name }}.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Модел</th>
                        <th class="px-6 py-4 font-semibold">Година</th>
                        <th class="px-6 py-4 font-semibold">Пробег</th>
                        <th class="px-6 py-4 font-semibold">Двигател</th>
                        <th class="px-6 py-4 font-semibold text-right">Действия</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($manufacturer->cars as $car)
                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $car->carModel->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $car->year }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ number_format($car->mileage, 0, ',', ' ') }} км
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $car->engine ?: '—' }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a
                                    href="{{ route('admin.cars.show', $car) }}"
                                    class="text-blue-600 hover:text-blue-800 font-medium"
                                >
                                    Преглед
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                Няма добавени автомобили за този производител.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>

    </section>

@endsection
