@extends('layouts.admin')

@section('title', 'Преглед на автомобил')
@section('page-heading', 'Преглед на автомобил')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">
                {{ $car->manufacturer->name }} {{ $car->carModel->name }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">Информация за автомобила.</p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.cars.index') }}"
               class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Назад
            </a>

            <a href="{{ route('admin.cars.edit', $car) }}"
               class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Редактирай
            </a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-6 lg:col-span-2">
            <h3 class="mb-5 text-lg font-semibold text-gray-800">Основна информация</h3>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500">Производител</p>
                    <a href="{{ route('admin.manufacturers.show', $car->manufacturer) }}"
                       class="mt-1 block font-medium text-blue-600 hover:text-blue-800">
                        {{ $car->manufacturer->name }}
                    </a>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Модел</p>
                    <a href="{{ route('admin.car-models.show', $car->carModel) }}"
                       class="mt-1 block font-medium text-blue-600 hover:text-blue-800">
                        {{ $car->carModel->name }}
                    </a>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Година на производство</p>
                    <p class="mt-1 font-medium text-gray-800">{{ $car->year }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Пробег</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ number_format($car->mileage, 0, ',', ' ') }} км
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Двигател</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $car->engine ?: 'Не е посочен' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Добавен на</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $car->created_at->format('d.m.Y H:i') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <h3 class="mb-5 text-lg font-semibold text-gray-800">Обобщение</h3>

            <div class="space-y-4">
                <div>
                    <p class="text-sm text-gray-500">Възраст на автомобила</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-800">
                        {{ max(0, date('Y') - $car->year) }} г.
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Брой снимки</p>
                    <p class="mt-1 text-2xl font-semibold text-gray-800">
                        {{ $car->images->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-6">
        <h3 class="mb-5 text-lg font-semibold text-gray-800">Снимки на автомобила</h3>

        @if($car->images->isNotEmpty())
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach($car->images as $image)
                    <div class="overflow-hidden rounded-lg border border-gray-200">
                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="{{ $car->manufacturer->name }} {{ $car->carModel->name }}"
                             class="h-40 w-full object-cover">
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-500">Няма добавени снимки за този автомобил.</p>
        @endif
    </div>

    <div class="flex justify-end">
        <form action="{{ route('admin.cars.destroy', $car) }}"
              method="POST"
              onsubmit="return confirm('Сигурни ли сте, че искате да изтриете този автомобил?')">
            @csrf
            @method('DELETE')

            <button type="submit"
                    class="rounded-lg border border-red-200 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                Изтрий автомобила
            </button>
        </form>
    </div>
</div>
@endsection