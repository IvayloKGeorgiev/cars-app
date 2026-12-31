<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $manufacturer->name }} | AutoCatalog</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-900">
                Auto<span class="text-blue-600">Catalog</span>
            </a>

            <nav class="flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-blue-600">
                    Начало
                </a>

                <a href="{{ route('cars.index') }}" class="text-gray-600 hover:text-blue-600">
                    Автомобили
                </a>

                <a href="{{ route('manufacturers.index') }}" class="text-blue-600">
                    Производители
                </a>
            </nav>

        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <div class="mb-8">

            <a href="{{ route('manufacturers.index') }}"
               class="text-sm text-blue-600 hover:text-blue-700">
                ← Обратно към производителите
            </a>

            <h1 class="text-3xl font-bold text-gray-900 mt-4">
                {{ $manufacturer->name }}
            </h1>

            <p class="text-gray-500 mt-2">
                Основан през {{ $manufacturer->founded_in }} година
            </p>

        </div>

        <section class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-12">

            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <p class="text-sm text-gray-500">
                    Общо модели
                </p>

                <p class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $manufacturer->carModels->count() }}
                </p>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <p class="text-sm text-gray-500">
                    Общо автомобили
                </p>

                <p class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $manufacturer->cars->count() }}
                </p>
            </div>

        </section>

        <section class="mb-12">

            <h2 class="text-2xl font-bold text-gray-900 mb-6">
                Модели на производителя
            </h2>

            <div class="flex flex-wrap gap-3">

                @forelse ($manufacturer->carModels as $carModel)

                    <a
                        href="{{ route('cars.index', ['manufacturer_id' => $manufacturer->id, 'car_model_id' => $carModel->id]) }}"
                        class="px-4 py-2 bg-white border border-gray-200 rounded-lg text-gray-700 hover:border-blue-500 hover:text-blue-600 transition"
                    >
                        {{ $carModel->name }}
                    </a>

                @empty

                    <p class="text-gray-500">
                        Няма добавени модели за този производител.
                    </p>

                @endforelse

            </div>

        </section>

        <section>

            <div class="flex items-center justify-between mb-6">

                <h2 class="text-2xl font-bold text-gray-900">
                    Автомобили
                </h2>

                <a
                    href="{{ route('cars.index', ['manufacturer_id' => $manufacturer->id]) }}"
                    class="text-sm text-blue-600 hover:text-blue-700 font-medium"
                >
                    Всички автомобили на производителя →
                </a>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse ($manufacturer->cars as $car)

                    <article class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition">

                        @if ($car->images->isNotEmpty())

                            <img
                                src="{{ asset('storage/' . $car->images->first()->image_path) }}"
                                alt="{{ $manufacturer->name }} {{ $car->carModel->name }}"
                                class="w-full h-52 object-cover"
                            >

                        @else

                            <div class="w-full h-52 bg-gray-100 flex items-center justify-center">
                                <span class="text-gray-400 text-sm">
                                    Няма налична снимка
                                </span>
                            </div>

                        @endif

                        <div class="p-5">

                            <h3 class="text-xl font-semibold text-gray-900">
                                {{ $manufacturer->name }} {{ $car->carModel->name }}
                            </h3>

                            <div class="mt-4 space-y-2 text-sm">

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Година:</span>
                                    <span class="font-medium text-gray-900">
                                        {{ $car->year }}
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Пробег:</span>
                                    <span class="font-medium text-gray-900">
                                        {{ number_format($car->mileage, 0, ',', ' ') }} км
                                    </span>
                                </div>

                            </div>

                            <a
                                href="{{ route('cars.show', $car) }}"
                                class="block text-center mt-6 py-2.5 rounded-lg border border-blue-600 text-blue-600 font-medium hover:bg-blue-600 hover:text-white transition"
                            >
                                Повече информация
                            </a>

                        </div>

                    </article>

                @empty

                    <div class="col-span-full bg-white border border-gray-200 rounded-xl p-10 text-center">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Няма добавени автомобили
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Все още няма регистрирани автомобили от този производител.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

    </main>

    <footer class="border-t border-gray-200 bg-white mt-16">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center text-sm text-gray-500">
            © {{ date('Y') }} AutoCatalog. Всички права запазени.
        </div>
    </footer>

</body>
</html>
