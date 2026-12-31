@extends('layouts.admin')

@section('title', $carModel->name)
@section('page-heading', 'Информация за модел')

@section('content')

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h2 class="text-2xl font-bold text-gray-900">
                {{ $carModel->manufacturer->name }} {{ $carModel->name }}
            </h2>

            <p class="text-gray-500 mt-1">
                Информация за автомобилния модел.
            </p>
        </div>

        <div class="flex gap-3">
            <a
                href="{{ route('admin.car-models.edit', $carModel) }}"
                class="px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700"
            >
                Редактирай
            </a>

            <a
                href="{{ route('admin.car-models.index') }}"
                class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50"
            >
                Назад
            </a>
        </div>

    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <p class="text-sm text-gray-500">Производител</p>

            <a
                href="{{ route('admin.manufacturers.show', $carModel->manufacturer) }}"
                class="inline-block text-2xl font-bold text-blue-600 hover:text-blue-700 mt-2"
            >
                {{ $carModel->manufacturer->name }}
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <p class="text-sm text-gray-500">Регистрирани автомобили</p>

            <p class="text-3xl font-bold text-gray-900 mt-2">
                {{ $carModel->cars->count() }}
            </p>
        </div>

    </div>

    <section class="bg-white border border-gray-200 rounded-xl overflow-hidden">

        <div class="px-6 py-5 border-b border-gray-200 flex items-center justify-between">

            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    Автомобили
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Всички автомобили от този модел.
                </p>
            </div>

            <a
                href="{{ route('admin.cars.create', [
                    'manufacturer_id' => $carModel->manufacturer_id,
                    'car_model_id' => $carModel->id
                ]) }}"
                class="text-sm text-blue-600 hover:text-blue-700 font-medium"
            >
                Добави автомобил
            </a>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Година</th>
                        <th class="px-6 py-4 font-semibold">Пробег</th>
                        <th class="px-6 py-4 font-semibold">Двигател</th>
                        <th class="px-6 py-4 font-semibold text-right">Действия</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($carModel->cars as $car)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 font-medium text-gray-900">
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
                            <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                Няма добавени автомобили за този модел.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

@endsection
