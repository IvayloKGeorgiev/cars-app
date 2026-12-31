@extends('layouts.admin')

@section('title', 'Автомобили')
@section('page-heading', 'Автомобили')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-semibold text-gray-800">Всички автомобили</h2>
            <p class="mt-1 text-sm text-gray-500">Управление на автомобилите в каталога.</p>
        </div>

        <a href="{{ route('admin.cars.create') }}"
           class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Добави автомобил
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-lg bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-lg bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-6 py-4 font-medium">Производител</th>
                        <th class="px-6 py-4 font-medium">Модел</th>
                        <th class="px-6 py-4 font-medium">Година</th>
                        <th class="px-6 py-4 font-medium">Пробег</th>
                        <th class="px-6 py-4 font-medium">Двигател</th>
                        <th class="px-6 py-4 text-right font-medium">Действия</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse($cars as $car)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $car->manufacturer->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $car->carModel->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $car->year }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ number_format($car->mileage, 0, ',', ' ') }} км
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $car->engine ?: '—' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('admin.cars.show', $car) }}"
                                       class="font-medium text-blue-600 hover:text-blue-800">
                                        Преглед
                                    </a>

                                    <a href="{{ route('admin.cars.edit', $car) }}"
                                       class="font-medium text-amber-600 hover:text-amber-800">
                                        Редакция
                                    </a>

                                    <form action="{{ route('admin.cars.destroy', $car) }}"
                                          method="POST"
                                          onsubmit="return confirm('Сигурни ли сте, че искате да изтриете този автомобил?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="font-medium text-red-600 hover:text-red-800">
                                            Изтрий
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-gray-500">
                                Все още няма добавени автомобили.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($cars->hasPages())
            <div class="border-t border-gray-100 px-6 py-4">
                {{ $cars->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
