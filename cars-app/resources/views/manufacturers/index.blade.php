<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Производители | AutoCatalog</title>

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

        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-900">
                Производители
            </h1>

            <p class="text-gray-500 mt-2">
                Разгледай автомобилните производители и техните модели.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse ($manufacturers as $manufacturer)

                <article class="bg-white border border-gray-200 rounded-xl p-6 hover:shadow-md transition">

                    <h2 class="text-xl font-semibold text-gray-900">
                        {{ $manufacturer->name }}
                    </h2>

                    <p class="text-sm text-gray-500 mt-2">
                        Основан: {{ $manufacturer->founded_in }} г.
                    </p>

                    <div class="grid grid-cols-2 gap-4 mt-6">

                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-500">
                                Модели
                            </p>

                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                {{ $manufacturer->car_models_count }}
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-sm text-gray-500">
                                Автомобили
                            </p>

                            <p class="text-2xl font-bold text-gray-900 mt-1">
                                {{ $manufacturer->cars_count }}
                            </p>
                        </div>

                    </div>

                    <a
                        href="{{ route('manufacturers.show', $manufacturer) }}"
                        class="block text-center mt-6 py-2.5 rounded-lg border border-blue-600 text-blue-600 font-medium hover:bg-blue-600 hover:text-white transition"
                    >
                        Повече информация
                    </a>

                </article>

            @empty

                <div class="col-span-full bg-white border border-gray-200 rounded-xl p-10 text-center">

                    <h3 class="text-lg font-semibold text-gray-800">
                        Няма добавени производители
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Все още няма налични производители в каталога.
                    </p>

                </div>

            @endforelse

        </div>

        <div class="mt-8">
            {{ $manufacturers->links() }}
        </div>

    </main>

    <footer class="border-t border-gray-200 bg-white mt-16">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center text-sm text-gray-500">
            © {{ date('Y') }} AutoCatalog. Всички права запазени.
        </div>
    </footer>

</body>
</html>
