@extends('layouts.admin')

@section('title', 'Редактиране на производител')
@section('page-heading', 'Редактиране на производител')

@section('content')

    <div class="max-w-2xl">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">
                {{ $manufacturer->name }}
            </h2>

            <p class="text-gray-500 mt-1">
                Промени информацията за производителя.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6">

            <form action="{{ route('admin.manufacturers.update', $manufacturer) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Име на производителя
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="name"
                        value="{{ old('name', $manufacturer->name) }}"
                        maxlength="100"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    >

                    @error('name')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label for="founded_in" class="block text-sm font-medium text-gray-700 mb-2">
                        Година на основаване
                    </label>

                    <input
                        type="number"
                        name="founded_in"
                        id="founded_in"
                        value="{{ old('founded_in', $manufacturer->founded_in) }}"
                        min="1800"
                        max="{{ date('Y') }}"
                        required
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    >

                    @error('founded_in')
                        <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-3">
                    <button
                        type="submit"
                        class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700"
                    >
                        Запази промените
                    </button>

                    <a
                        href="{{ route('admin.manufacturers.index') }}"
                        class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50"
                    >
                        Отказ
                    </a>
                </div>

            </form>

        </div>

    </div>

@endsection
