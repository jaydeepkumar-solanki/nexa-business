<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | Nexa Business</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

    <div class="min-h-screen md:flex">

        <!-- Desktop Sidebar -->
        <aside class="hidden w-64 shrink-0 bg-gray-900 text-white md:flex md:flex-col">

            <div class="border-b border-gray-700 px-6 py-6">
                <h1 class="text-2xl font-bold">Nexa Business</h1>
                <p class="mt-1 text-xs text-gray-400">
                    Business Management Platform
                </p>
            </div>

            <nav class="flex-1 space-y-2 px-4 py-6">

                <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Main Menu
                </p>

                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                    class="block rounded-lg px-4 py-3 text-sm font-medium transition
                    {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                    Dashboard
                </a>

                <!-- Business Modules -->
                <div class="rounded-lg px-4 py-3 text-sm text-gray-500">
                    Products <span class="float-right text-xs">Coming soon</span>
                </div>

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.customers.index') }}"
                        class="block rounded-lg px-4 py-3 text-sm font-medium transition
                        {{ request()->routeIs('admin.customers.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Customers
                    </a>
                @endif

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.orders.index') }}"
                        class="block rounded-lg px-4 py-3 text-sm font-medium transition
                        {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Orders
                    </a>
                @endif

                <div class="rounded-lg px-4 py-3 text-sm text-gray-500">
                    Reports <span class="float-right text-xs">Coming soon</span>
                </div>

                <!-- Admin Only Menu -->
                @if (auth()->user()->role === 'admin')
                    <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Administration
                    </p>

                    <a href="{{ route('admin.index') }}"
                        class="block rounded-lg px-4 py-3 text-sm font-medium transition
                        {{ request()->routeIs('admin.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        Admin Panel
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                        class="block rounded-lg px-4 py-3 text-sm font-medium transition
                        {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        User Management
                    </a>
                @endif

            </nav>

            <!-- Logged-in User -->
            <div class="border-t border-gray-700 p-4">
                <p class="text-xs text-gray-400">
                    Logged in as
                </p>

                <p class="mt-1 truncate text-sm font-semibold">
                    {{ auth()->user()->name }}
                </p>

                <p class="truncate text-xs text-gray-400">
                    {{ auth()->user()->email }}
                </p>

                <p class="mt-2 text-xs font-semibold uppercase tracking-wider text-indigo-300">
                    {{ auth()->user()->role }}
                </p>
            </div>

        </aside>

        <!-- Main Application Area -->
        <div class="min-w-0 flex-1">

            <!-- Header -->
            <header class="border-b border-gray-200 bg-white">

                <div class="flex items-center justify-between px-4 py-4 sm:px-6 lg:px-8">

                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            @yield('page-heading', 'Dashboard')
                        </h2>

                        <p class="text-sm text-gray-500">
                            Welcome back, {{ auth()->user()->name }}
                        </p>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition-colors duration-200 hover:bg-red-700">
                            Logout
                        </button>
                    </form>

                </div>

                <!-- Mobile Navigation -->
                <nav class="flex gap-2 overflow-x-auto border-t border-gray-100 px-4 py-3 md:hidden">

                    <a href="{{ route('dashboard') }}"
                        class="shrink-0 rounded-lg px-3 py-2 text-sm font-medium
                        {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                        Dashboard
                    </a>

                    <span class="shrink-0 rounded-lg bg-gray-100 px-3 py-2 text-sm text-gray-400">
                        Products
                    </span>

                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.customers.index') }}"
                            class="shrink-0 rounded-lg px-3 py-2 text-sm font-medium
                            {{ request()->routeIs('admin.customers.*') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                            Customers
                        </a>
                    @endif

                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.orders.index') }}"
                            class="shrink-0 rounded-lg px-3 py-2 text-sm font-medium
                            {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                            Orders
                        </a>
                    @endif

                    <span class="shrink-0 rounded-lg bg-gray-100 px-3 py-2 text-sm text-gray-400">
                        Reports
                    </span>

                    <!-- Mobile Admin Only Menu -->
                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.index') }}"
                            class="shrink-0 rounded-lg px-3 py-2 text-sm font-medium
                            {{ request()->routeIs('admin.*') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                            Admin Panel
                        </a>

                        <a href="{{ route('admin.users.index') }}"
                            class="shrink-0 rounded-lg px-3 py-2 text-sm font-medium
                            {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-700' }}">
                            User Management
                        </a>
                    @endif

                </nav>

            </header>

            <!-- Page Content -->
            <main class="px-4 py-8 sm:px-6 lg:px-8">

                @yield('content')

            </main>

        </div>

    </div>

</body>

</html>
