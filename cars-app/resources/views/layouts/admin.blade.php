<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Администрация') | AutoCatalog</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    <div class="min-h-screen flex flex-col md:flex-row">

        <aside class="w-full md:w-64 bg-white border-r border-gray-200 flex flex-col">

            <div class="px-6 py-5 border-b border-gray-200">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-gray-900">
                    Auto<span class="text-blue-600">Catalog</span>
                </a>

                <p class="text-xs text-gray-500 mt-1">
                    Административен панел
                </p>
            </div>

            <nav class="flex-1 p-4 space-y-2">

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }}"
                >
                    <span>Табло</span>
                </a>

                <a
                    href="{{ route('admin.cars.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.cars.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }}"
                >
                    <span>Автомобили</span>
                </a>

                <a
                    href="{{ route('admin.manufacturers.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.manufacturers.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }}"
                >
                    <span>Производители</span>
                </a>

                <a
                    href="{{ route('admin.car-models.index') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium {{ request()->routeIs('admin.car-models.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-blue-600' }}"
                >
                    <span>Модели</span>
                </a>

                <div class="border-t border-gray-200 my-4"></div>

                <a
                    href="{{ route('home') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-blue-600"
                >
                    <span>Към сайта</span>
                </a>

            </nav>

            <div class="p-4 border-t border-gray-200">

                <div class="mb-3">
                    <p class="text-sm font-medium text-gray-900">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-gray-500">
                        {{ auth()->user()->email }}
                    </p>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="w-full text-left px-4 py-2 rounded-lg text-sm text-red-600 hover:bg-red-50 transition"
                    >
                        Изход от профила
                    </button>
                </form>

            </div>

        </aside>

        <div class="flex-1 min-w-0">

            <header class="bg-white border-b border-gray-200 px-6 py-5">
                <div class="max-w-7xl mx-auto">
                    <h1 class="text-xl font-semibold text-gray-900">
                        @yield('page-heading', 'Администрация')
                    </h1>
                </div>
            </header>

            <main class="max-w-7xl mx-auto px-6 py-8">

                @yield('content')

            </main>

        </div>

    </div>

</body>
</html>
