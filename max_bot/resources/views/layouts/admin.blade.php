<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Admin Portal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen">
        @auth('admin')
            <!-- Navigation -->
            <nav class="bg-red-600 shadow-lg">
                <div class="max-w-7xl mx-auto px-4">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <h1 class="text-xl font-bold text-white">Admin Portal</h1>
                            </div>
                            <div class="hidden md:ml-6 md:flex md:space-x-8">
                                <a href="{{ route('admin.dashboard') }}" class="text-red-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-red-700' : '' }}">Dashboard</a>
                                <a href="{{ route('admin.houses.index') }}" class="text-red-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.houses.*') ? 'bg-red-700' : '' }}">Houses</a>
                                <a href="{{ route('admin.agents.index') }}" class="text-red-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.agents.*') ? 'bg-red-700' : '' }}">Agents</a>
                                <a href="{{ route('admin.locations') }}" class="text-red-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.locations') ? 'bg-red-700' : '' }}">Locations</a>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <span class="text-red-100">{{ auth('admin')->user()->name }}</span>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="bg-red-800 hover:bg-red-900 text-white font-bold py-2 px-4 rounded">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
        @endauth

        <!-- Page Content -->
        <main class="py-6">
            @if (session('success'))
                <div class="max-w-7xl mx-auto px-4 mb-6">
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="max-w-7xl mx-auto px-4 mb-6">
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>