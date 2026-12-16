<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Nexa Business</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-100">

    <header class="bg-white shadow-sm">
        <div class="mx-auto max-w-7xl px-6 py-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-900">
                Nexa Business
            </h1>

            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-600">
                    Welcome, {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-10">

        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">
                Dashboard
            </h2>

            <p class="mt-2 text-gray-600">
                Welcome to your Nexa Business management platform.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">
                    Total Products
                </h3>

                <p class="mt-3 text-3xl font-bold text-gray-900">0</p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">
                    Total Customers
                </h3>

                <p class="mt-3 text-3xl font-bold text-gray-900">0</p>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm">
                <h3 class="text-sm font-medium text-gray-500">
                    Total Orders
                </h3>

                <p class="mt-3 text-3xl font-bold text-gray-900">0</p>
            </div>

        </div>

        <div class="mt-8 rounded-xl bg-white p-8 shadow-sm">
            <h3 class="text-xl font-semibold text-gray-900">
                Account Information
            </h3>

            <div class="mt-5 space-y-3 text-gray-600">
                <p>
                    <strong>Name:</strong>
                    {{ auth()->user()->name }}
                </p>

                <p>
                    <strong>Email:</strong>
                    {{ auth()->user()->email }}
                </p>
            </div>
        </div>

    </main>

</body>

</html>
