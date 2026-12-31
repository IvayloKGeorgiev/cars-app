@extends('layouts.admin')

@section('title', 'Производители')
@section('page-heading', 'Управление на производители')

@section('content')

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Производители</h2>
            <p class="text-gray-500 mt-1">Управление на автомобилните производители.</p>
        </div>

        <a href="{{ route('admin.manufacturers.create') }}"
           class="inline-flex justify-center px-5 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700">
            Добави производител
        </a>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Производител</th>
                        <th class="px-6 py-4 font-semibold">Основан</th>
                        <th class="px-6 py-4 font-semibold">Модели</th>
                        <th class="px-6 py-4 font-semibold">Автомобили</th>
                        <th class="px-6 py-4 font-semibold text-right">Действия</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($manufacturers as $manufacturer)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $manufacturer->name }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $manufacturer->founded_in }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $manufacturer->car_models_count }}
                            </td>

                            <td class="px-6 py-4 text-gray-600">
                                {{ $manufacturer->cars_count }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.manufacturers.show', $manufacturer) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium">
                                        Преглед
                                    </a>

                                    <a href="{{ route('admin.manufacturers.edit', $manufacturer) }}"
                                       class="text-amber-600 hover:text-amber-800 font-medium">
                                        Редактирай
                                    </a>

                                    <form action="{{ route('admin.manufacturers.destroy', $manufacturer) }}"
                                          method="POST"
                                          onsubmit="return confirm('Сигурни ли сте, че искате да изтриете този производител?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-medium">
                                            Изтрий
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                Няма добавени производители.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $manufacturers->links() }}
    </div>

@endsection
