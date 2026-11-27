
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - MyFlipbook</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex flex-col">

        <div class="px-6 py-5 border-b">
            <a href="{{ route('dashboard') }}"
               class="text-2xl font-bold text-indigo-600">
                MyFlipbook
            </a>
            <p class="text-xs text-gray-400 mt-1">
                Digital Publishing Platform
            </p>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2">

            <p class="text-xs font-semibold text-gray-400 uppercase mb-3 px-3">
                Menu
            </p>

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg
               {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                <span>▦</span>
                Dashboard
            </a>

            <a href="#"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-gray-600 hover:bg-gray-50">
                <span>▤</span>
                My Books
            </a>

            <a href="#"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-gray-600 hover:bg-gray-50">
                <span>▧</span>
                Categories
            </a>

            <a href="#"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-gray-600 hover:bg-gray-50">
                <span>↗</span>
                Shared Books
            </a>

            <a href="#"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-gray-600 hover:bg-gray-50">
                <span>▥</span>
                Analytics
            </a>

            <p class="text-xs font-semibold text-gray-400 uppercase pt-6 mb-3 px-3">
                Account
            </p>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-3 py-3 rounded-lg text-gray-600 hover:bg-gray-50">
                <span>⚙</span>
                Settings
            </a>

        </nav>

        <!-- User -->
        <div class="border-t p-4">

            <div class="flex items-center gap-3 mb-4">

                <div class="w-10 h-10 rounded-full bg-indigo-100
                    flex items-center justify-center text-indigo-600 font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <p class="font-semibold text-sm truncate">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-gray-400 truncate">
                        {{ auth()->user()->email }}
                    </p>
                </div>

            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="w-full text-left px-3 py-2 text-sm
                    text-red-500 hover:bg-red-50 rounded-lg">
                    Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 min-w-0">

        <!-- Topbar -->
        <header class="bg-white border-b px-6 py-4
            flex justify-between items-center">

            <div>
                <h1 class="font-semibold text-lg">
                    @yield('page-title', 'Dashboard')
                </h1>

                <p class="text-xs text-gray-400">
                    Welcome back to MyFlipbook
                </p>
            </div>

            <div class="text-sm text-gray-500">
                {{ now()->format('d M Y') }}
            </div>

        </header>

        <!-- Content -->
        <div class="p-6">
            @yield('content')
        </div>

    </main>

</div>

</body>
</html>
