<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $car->manufacturer->name }} {{ $car->carModel->name }} | AutoCatalog</title>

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

                <a href="{{ route('cars.index') }}" class="text-blue-600">
                    Автомобили
                </a>

                <a href="{{ route('manufacturers.index') }}" class="text-gray-600 hover:text-blue-600">
                    Производители
                </a>
            </nav>

        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <div class="mb-8">
            <a href="{{ route('cars.index') }}"
               class="text-sm text-blue-600 hover:text-blue-700">
                ← Обратно към каталога
            </a>

            <h1 class="text-3xl font-bold text-gray-900 mt-4">
                {{ $car->manufacturer->name }} {{ $car->carModel->name }}
            </h1>

            <p class="text-gray-500 mt-2">
                Информация за автомобила
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

            <section>

                @if ($car->images->isNotEmpty())

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        @foreach ($car->images as $image)
                            <img
                                src="{{ asset('storage/' . $image->image_path) }}"
                                alt="{{ $car->manufacturer->name }} {{ $car->carModel->name }}"
                                class="w-full h-64 object-cover rounded-xl border border-gray-200"
                            >
                        @endforeach

                    </div>

                @else

                    <div class="w-full h-80 bg-gray-100 rounded-xl border border-gray-200 flex items-center justify-center">
                        <span class="text-gray-400">
                            Няма налични снимки
                        </span>
                    </div>

                @endif

            </section>

            <section class="bg-white rounded-xl border border-gray-200 p-6 h-fit">

                <h2 class="text-xl font-semibold text-gray-900 mb-6">
                    Характеристики
                </h2>

                <div class="divide-y divide-gray-100">

                    <div class="flex justify-between py-4">
                        <span class="text-gray-500">Производител</span>
                        <a
                            href="{{ route('manufacturers.show', $car->manufacturer) }}"
                            class="font-medium text-blue-600 hover:text-blue-700"
                        >
                            {{ $car->manufacturer->name }}
                        </a>
                    </div>

                    <div class="flex justify-between py-4">
                        <span class="text-gray-500">Модел</span>
                        <span class="font-medium text-gray-900">
                            {{ $car->carModel->name }}
                        </span>
                    </div>

                    <div class="flex justify-between py-4">
                        <span class="text-gray-500">Година на производство</span>
                        <span class="font-medium text-gray-900">
                            {{ $car->year }}
                        </span>
                    </div>

                    <div class="flex justify-between py-4">
                        <span class="text-gray-500">Пробег</span>
                        <span class="font-medium text-gray-900">
                            {{ number_format($car->mileage, 0, ',', ' ') }} км
                        </span>
                    </div>

                    @if ($car->engine)
                        <div class="flex justify-between py-4">
                            <span class="text-gray-500">Двигател</span>
                            <span class="font-medium text-gray-900">
                                {{ $car->engine }}
                            </span>
                        </div>
                    @endif

                </div>

            </section>

        </div>

    </main>

    <footer class="border-t border-gray-200 bg-white mt-16">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center text-sm text-gray-500">
            © {{ date('Y') }} AutoCatalog. Всички права запазени.
        </div>
    </footer>

</body>
</html>
