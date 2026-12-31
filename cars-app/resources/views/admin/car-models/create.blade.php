@extends('layouts.admin')

@section('title', 'Добавяне на модел')
@section('page-heading', 'Добавяне на модел')

@section('content')

    <div class="max-w-2xl">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Нов модел</h2>
            <p class="text-gray-500 mt-1">Въведи името на модела и избери неговия производител.</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">

            <form action="{{ route('admin.car-models.store') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label for="manufacturer_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Производител
                    </label>

                    <select
                        name="manufacturer_id"
                        id="manufacturer_id"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    >
                        <option value="">Избери производител</option>

                        @foreach ($manufacturers as $manufacturer)
                            <option
                                value="{{ $manufacturer->id }}"
                                @selected(old('manufacturer_id', request('manufacturer_id')) == $manufacturer->id)
                            >
                                {{ $manufacturer->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('manufacturer_id')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Име на модела
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name') }}"
                        maxlength="100"
                        required
                        placeholder="Например: 3 Series"
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    >

                    @error('name')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="submit"
                        class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700"
                    >
                        Запази модела
                    </button>

                    <a
                        href="{{ route('admin.car-models.index') }}"
                        class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50"
                    >
                        Отказ
                    </a>
                </div>

            </form>

        </div>

    </div>

@endsection
