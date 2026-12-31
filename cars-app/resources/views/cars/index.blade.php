<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Автомобили | AutoCatalog</title>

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

        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-900">
                Каталог автомобили
            </h1>

            <p class="text-gray-500 mt-2">
                Разгледай автомобилите и използвай филтрите, за да намериш това, което търсиш.
            </p>
        </div>

        <section class="bg-white border border-gray-200 rounded-xl p-6 mb-10">

            <h2 class="text-lg font-semibold text-gray-900 mb-5">
                Търсене и филтриране
            </h2>

            <form action="{{ route('cars.index') }}" method="GET">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-2">
                            Година на производство
                        </label>

                        <input
                            type="number"
                            name="year"
                            id="year"
                            value="{{ request('year') }}"
                            min="1886"
                            max="{{ date('Y') }}"
                            placeholder="Например: 2015"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="manufacturer_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Производител
                        </label>

                        <select
                            name="manufacturer_id"
                            id="manufacturer_id"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">Всички производители</option>

                            @foreach ($manufacturers as $manufacturer)
                                <option
                                    value="{{ $manufacturer->id }}"
                                    @selected(request('manufacturer_id') == $manufacturer->id)
                                >
                                    {{ $manufacturer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="car_model_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Модел
                        </label>

                        <select
                            name="car_model_id"
                            id="car_model_id"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">Всички модели</option>

                            @foreach ($carModels as $carModel)
                                <option
                                    value="{{ $carModel->id }}"
                                    @selected(request('car_model_id') == $carModel->id)
                                >
                                    {{ $carModel->manufacturer->name }} {{ $carModel->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>

                <div class="flex flex-wrap gap-3 mt-6">

                    <button
                        type="submit"
                        class="px-6 py-2.5 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition"
                    >
                        Търси
                    </button>

                    <a
                        href="{{ route('cars.index') }}"
                        class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition"
                    >
                        Изчисти филтрите
                    </a>

                </div>

            </form>

        </section>

        <section>

            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">
                    Резултати
                </h2>

                <span class="text-sm text-gray-500">
                    Общо: {{ $cars->total() }} автомобила
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse ($cars as $car)

                    <article class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition">

                        @if ($car->images->isNotEmpty())
                            <img
                                src="{{ asset('storage/' . $car->images->first()->image_path) }}"
                                alt="{{ $car->manufacturer->name }} {{ $car->carModel->name }}"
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
                                {{ $car->manufacturer->name }} {{ $car->carModel->name }}
                            </h3>

                            <div class="mt-4 space-y-3 text-sm">

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Година:</span>
                                    <span class="font-medium text-gray-800">
                                        {{ $car->year }}
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Пробег:</span>
                                    <span class="font-medium text-gray-800">
                                        {{ number_format($car->mileage, 0, ',', ' ') }} км
                                    </span>
                                </div>

                                @if ($car->engine)
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Двигател:</span>
                                        <span class="font-medium text-gray-800">
                                            {{ $car->engine }}
                                        </span>
                                    </div>
                                @endif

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
                            Няма намерени автомобили
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Опитай с други критерии за търсене.
                        </p>

                        <a
                            href="{{ route('cars.index') }}"
                            class="inline-block mt-5 text-blue-600 hover:text-blue-700 font-medium"
                        >
                            Покажи всички автомобили
                        </a>

                    </div>

                @endforelse

            </div>

            <div class="mt-8">
                {{ $cars->links() }}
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
