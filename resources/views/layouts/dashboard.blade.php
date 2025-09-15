<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Gastro Plus') }}</title>
    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">
    <div class="flex flex-1 min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col">
            <div class="h-16 flex items-center justify-center border-b border-gray-200">
                <span class="text-xl font-thin tracking-tight">{{ config('app.name', 'Gastro Plus') }}</span>
            </div>
            <nav class="flex-1 px-4 py-6">
                <ul class="space-y-2">
                    <li><a href="{{ route('dashboard') }}"
                            class="block px-3 py-2 rounded hover:bg-gray-100 text-blue-700 font-medium">Dashboard</a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-3 py-2 rounded hover:bg-red-50 text-red-600 font-medium">Logout</button>
                        </form>
                    </li>
                </ul>
            </nav>
        </aside>
        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <header class="h-16 flex items-center px-6 border-b border-gray-200 bg-white shadow-sm">
                <h1 class="text-xl font-semibold">@yield('header', 'Dashboard')</h1>

                <div class="ml-auto flex items-center gap-2">

                    <button class="px-4 py-2 rounded shadow text-stretch focus:outline-none">
                        {{ Auth::user()->name }}
                    </button>

                    <form method="POST" action="{{ route('logout') }}" class="inline cursor-pointer">
                        @csrf
                        <button class="px-3 py-1 rounded  bg-red-50 text-stretch focus:outline-none">

                            <svg viewBox="0 0 256 256" class="size-5 fill-red-500">
                                <path
                                    d="M120 216a8 8 0 0 1-8 8H48a8 8 0 0 1-8-8V40a8 8 0 0 1 8-8h64a8 8 0 0 1 0 16H56v160h56a8 8 0 0 1 8 8Zm109.66-93.66-40-40a8 8 0 0 0-11.32 11.32L204.69 120H112a8 8 0 0 0 0 16h92.69l-26.35 26.34a8 8 0 0 0 11.32 11.32l40-40a8 8 0 0 0 0-11.32Z" />
                            </svg>
                        </button>
                    </form>

                </div>
            </header>
            <main class="flex-1 p-8 bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
