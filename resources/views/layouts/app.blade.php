<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Lucky Draw Application')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800 font-sans">
    <div id="app" class="flex flex-col min-h-screen">
        <header class="bg-white shadow-md">
            <nav class="container mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <a href="{{ url('/') }}" class="text-2xl font-bold text-gray-800">
                        Lucky Draw
                    </a>
                    <div class="flex items-center space-x-6">
                        <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-blue-600 transition duration-300 {{ request()->routeIs('dashboard') ? 'font-bold text-blue-600' : '' }}">Dashboard</a>
                        <a href="{{ route('participants.index') }}" class="text-gray-600 hover:text-blue-600 transition duration-300 {{ request()->routeIs('participants.*') ? 'font-bold text-blue-600' : '' }}">Participants</a>
                        <a href="{{ route('prizes.index') }}" class="text-gray-600 hover:text-blue-600 transition duration-300 {{ request()->routeIs('prizes.*') ? 'font-bold text-blue-600' : '' }}">Prizes</a>
                    </div>
                </div>
            </nav>
        </header>

        <main class="flex-grow container mx-auto px-6 py-8">
            @yield('content')
        </main>

        <footer class="bg-white mt-8 py-4">
            <div class="container mx-auto px-6 text-center text-gray-500">
                &copy; {{ date('Y') }} Lucky Draw Application. All rights reserved.
            </div>
        </footer>
    </div>
    @stack('scripts')
</body>

</html>
