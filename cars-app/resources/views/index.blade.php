<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AutoCatalog | Каталог автомобили</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    <header class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <a href="{{ route('home') }}"
               class="text-2xl font-bold text-gray-900">
                Auto<span class="text-blue-600">Catalog</span>
            </a>

            <nav class="flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-blue-600">
                    Начало
                </a>

                <a href="{{ route('cars.index') }}"
                   class="text-gray-600 hover:text-blue-600">
                    Автомобили
                </a>

                <a href="{{ route('manufacturers.index') }}"
                   class="text-gray-600 hover:text-blue-600">
                    Производители
                </a>

                @guest
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                        Вход
                    </a>

                    <a href="{{ route('register') }}"
                       class="text-gray-600 hover:text-blue-600">
                        Регистрация
                    </a>
                @else
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">
                            Администрация
                        </a>
                    @endif

                    <span class="text-gray-700">
                        {{ auth()->user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="text-red-600 hover:text-red-700">
                            Изход
                        </button>
                    </form>
                @endguest
            </nav>

        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-16">

        <section class="text-center max-w-3xl mx-auto mb-16">

            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-5">
                Открий своя следващ автомобил
            </h1>

            <p class="text-lg text-gray-500 mb-8">
                Разгледай каталог от автомобили, производители и модели.
                Намери необходимата информация бързо и лесно.
            </p>

            <a href="{{ route('cars.index') }}"
               class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition">
                Разгледай автомобилите
            </a>

        </section>

        <section>

            <div class="flex items-center justify-between mb-8">

                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        Последно добавени автомобили
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Най-новите записи в каталога
                    </p>
                </div>

                <a href="{{ route('cars.index') }}"
                   class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                    Всички автомобили →
                </a>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse ($cars as $car)

                    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition">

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
                                {{ $car->manufacturer->name }}
                                {{ $car->carModel->name }}
                            </h3>

                            <div class="mt-4 space-y-2 text-sm text-gray-500">

                                <div class="flex justify-between">
                                    <span>Година:</span>
                                    <span class="font-medium text-gray-800">
                                        {{ $car->year }}
                                    </span>
                                </div>

                                <div class="flex justify-between">
                                    <span>Пробег:</span>
                                    <span class="font-medium text-gray-800">
                                        {{ number_format($car->mileage, 0, ',', ' ') }} км
                                    </span>
                                </div>

                                @if ($car->engine)
                                    <div class="flex justify-between">
                                        <span>Двигател:</span>
                                        <span class="font-medium text-gray-800">
                                            {{ $car->engine }}
                                        </span>
                                    </div>
                                @endif

                            </div>

                            <a href="{{ route('cars.show', $car) }}"
                               class="block text-center mt-5 py-2.5 rounded-lg border border-blue-600 text-blue-600 font-medium hover:bg-blue-600 hover:text-white transition">
                                Повече информация
                            </a>

                        </div>

                    </div>

                @empty

                    <div class="col-span-full bg-white border border-gray-200 rounded-xl p-10 text-center">

                        <h3 class="text-lg font-semibold text-gray-800">
                            Все още няма добавени автомобили
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Когато бъдат добавени автомобили, те ще се показват тук.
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
