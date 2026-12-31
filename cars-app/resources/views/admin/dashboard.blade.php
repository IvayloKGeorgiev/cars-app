@extends('layouts.admin')

@section('content')
<div class="space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Табло</h1>
        <p class="mt-1 text-sm text-gray-500">Общ преглед на системата AutoCatalog.</p>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Автомобили</p>
                <span class="rounded-lg bg-blue-50 p-3 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 17h14l1-5-2-5H6l-2 5 1 5zM7 17v2m10-2v2M5 12h14M7 7l1-3h8l1 3" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold text-gray-900">{{ $carsCount }}</p>
            <a href="{{ route('admin.cars.index') }}" class="mt-4 inline-block text-sm font-medium text-blue-600 hover:text-blue-800">
                Управление на автомобилите →
            </a>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Производители</p>
                <span class="rounded-lg bg-green-50 p-3 text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M9 9h.01M15 9h.01" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold text-gray-900">{{ $manufacturersCount }}</p>
            <a href="{{ route('admin.manufacturers.index') }}" class="mt-4 inline-block text-sm font-medium text-blue-600 hover:text-blue-800">
                Управление на производителите →
            </a>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-200">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-gray-500">Модели</p>
                <span class="rounded-lg bg-purple-50 p-3 text-purple-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5h16M4 12h16M4 19h16M7 5v14M17 5v14" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold text-gray-900">{{ $carModelsCount }}</p>
            <a href="{{ route('admin.car-models.index') }}" class="mt-4 inline-block text-sm font-medium text-blue-600 hover:text-blue-800">
                Управление на моделите →
            </a>
        </div>

    </div>

    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">

        <div class="flex flex-col gap-3 border-b border-gray-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Последно добавени автомобили</h2>
                <p class="mt-1 text-sm text-gray-500">Последните пет записа в каталога.</p>
            </div>

            <a href="{{ route('admin.cars.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">
                Всички автомобили →
            </a>
        </div>

        @if($latestCars->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-sm text-gray-500">Все още няма добавени автомобили.</p>
                <a href="{{ route('admin.cars.create') }}" class="mt-3 inline-block text-sm font-medium text-blue-600 hover:text-blue-800">
                    Добави първия автомобил
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Автомобил</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Производител</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Година</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Пробег</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Действия</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200 bg-white">
                        @foreach($latestCars as $car)
                            <tr class="hover:bg-gray-50">
                                <td class="whitespace-nowrap px-6 py-4">
                                    <div class="font-medium text-gray-900">
                                        {{ $car->manufacturer->name ?? '—' }} {{ $car->carModel->name ?? '—' }}
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ $car->manufacturer->name ?? '—' }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ $car->year }}
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                    {{ number_format($car->mileage, 0, ',', ' ') }} км
                                </td>

                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm">
                                    <a href="{{ route('admin.cars.edit', $car) }}" class="font-medium text-blue-600 hover:text-blue-800">
                                        Редактирай
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

    </div>

</div>
@endsection
